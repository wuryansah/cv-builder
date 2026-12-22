<?php
require_once __DIR__ . '/database.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function login($email, $password) {
        $user = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        return $user;
    }

    public function register($name, $email, $password) {
        $existing = $this->db->fetch("SELECT id FROM users WHERE email = ?", [$email]);
        if ($existing) {
            return false;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $token = bin2hex(random_bytes(32));

        $this->db->insert(
            "INSERT INTO users (name, email, password, verification_token) VALUES (?, ?, ?, ?)",
            [$name, $email, $hashedPassword, $token]
        );

        return true;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    public function requireAdmin() {
        if (!$this->isAdmin()) {
            header('Location: ../dashboard.php');
            exit;
        }
    }

    public function currentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public function currentUser() {
        if (!$this->isLoggedIn()) return null;
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$this->currentUserId()]);
    }

    public function logout() {
        session_destroy();
        header('Location: login.php');
        exit;
    }

    public function generateResetToken($email) {
        $user = $this->db->fetch("SELECT id FROM users WHERE email = ?", [$email]);
        if (!$user) return false;

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->db->update(
            "UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE id = ?",
            [$token, $expires, $user['id']]
        );

        return $token;
    }

    public function verifyResetToken($token) {
        $user = $this->db->fetch(
            "SELECT id FROM users WHERE reset_token = ? AND reset_token_expires > NOW()",
            [$token]
        );
        return $user ? $user['id'] : false;
    }

    public function resetPassword($userId, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $this->db->update(
            "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?",
            [$hashed, $userId]
        );
    }
}

$auth = new Auth();
