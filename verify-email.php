<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

$db = Database::getInstance();
$token = $_GET['token'] ?? '';
$message = '';

if ($token) {
    $user = $db->fetch("SELECT id FROM users WHERE verification_token = ?", [$token]);
    if ($user) {
        $db->update("UPDATE users SET email_verified_at = NOW(), verification_token = NULL WHERE id = ?", [$user['id']]);
        $message = 'Email verified successfully! You can now log in.';
    } else {
        $message = 'Invalid or expired verification token.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5 text-center">
                        <i class="bi bi-envelope-check display-3 <?= strpos($message, 'successfully') !== false ? 'text-success' : 'text-warning' ?> mb-3"></i>
                        <h4 class="fw-bold mb-3">Email Verification</h4>
                        <p><?= htmlspecialchars($message) ?></p>
                        <a href="login.php" class="btn btn-primary mt-3">Go to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
