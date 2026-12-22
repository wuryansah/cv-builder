<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/database.php';
require_once 'includes/csrf.php';
require_once 'includes/functions.php';

$auth->requireLogin();
$db = Database::getInstance();
$user = $auth->currentUser();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!CSRF::verifyToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'profile') {
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');

            if (empty($name) || empty($email)) {
                $error = 'Name and email are required.';
            } elseif (!validateEmail($email)) {
                $error = 'Invalid email address.';
            } else {
                $existing = $db->fetch("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $user['id']]);
                if ($existing) {
                    $error = 'Email already in use.';
                } else {
                    $db->update("UPDATE users SET name = ?, email = ? WHERE id = ?", [$name, $email, $user['id']]);
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    $success = 'Profile updated successfully.';
                    $user = $auth->currentUser();
                }
            }
        } elseif ($action === 'password') {
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (!password_verify($current, $user['password'])) {
                $error = 'Current password is incorrect.';
            } elseif (strlen($new) < 8) {
                $error = 'New password must be at least 8 characters.';
            } elseif ($new !== $confirm) {
                $error = 'Passwords do not match.';
            } else {
                $db->update("UPDATE users SET password = ? WHERE id = ?", [password_hash($new, PASSWORD_DEFAULT), $user['id']]);
                $success = 'Password updated successfully.';
            }
        } elseif ($action === 'avatar') {
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (in_array($_FILES['avatar']['type'], $allowed) && $_FILES['avatar']['size'] <= MAX_FILE_SIZE) {
                    $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                    $filename = 'avatar_' . $user['id'] . '_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['avatar']['tmp_name'], UPLOAD_DIR . $filename);
                    if ($user['avatar']) {
                        $oldFile = UPLOAD_DIR . basename($user['avatar']);
                        if (file_exists($oldFile)) unlink($oldFile);
                    }
                    $db->update("UPDATE users SET avatar = ? WHERE id = ?", ['assets/uploads/' . $filename, $user['id']]);
                    $success = 'Avatar updated.';
                    $user = $auth->currentUser();
                } else {
                    $error = 'Invalid file. Max 5MB, JPG/PNG/WEBP only.';
                }
            }
        } elseif ($action === 'remove_avatar') {
            if ($user['avatar']) {
                $oldFile = UPLOAD_DIR . basename($user['avatar']);
                if (file_exists($oldFile)) unlink($oldFile);
                $db->update("UPDATE users SET avatar = NULL WHERE id = ?", [$user['id']]);
                $success = 'Avatar removed.';
                $user = $auth->currentUser();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php"><i class="bi bi-arrow-left me-2"></i>Dashboard</a>
            <span class="text-white">My Profile</span>
        </div>
    </nav>

    <div class="container py-4">
        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <?php if ($user['avatar']): ?>
                                <img src="<?= htmlspecialchars($user['avatar']) ?>" class="rounded-circle" width="120" height="120" style="object-fit:cover">
                            <?php else: ?>
                                <i class="bi bi-person-circle display-3 text-muted"></i>
                            <?php endif; ?>
                        </div>
                        <h5 class="fw-bold"><?= htmlspecialchars($user['name']) ?></h5>
                        <p class="text-muted small"><?= htmlspecialchars($user['email']) ?></p>
                        <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>"><?= ucfirst($user['role']) ?></span>
                        <hr>
                        <form method="POST" enctype="multipart/form-data">
                            <?= CSRF::hiddenField() ?>
                            <input type="hidden" name="action" value="avatar">
                            <div class="mb-3"><input type="file" name="avatar" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp"></div>
                            <button type="submit" class="btn btn-sm btn-outline-primary w-100">Upload Photo</button>
                        </form>
                        <?php if ($user['avatar']): ?>
                        <form method="POST" class="mt-2">
                            <?= CSRF::hiddenField() ?>
                            <input type="hidden" name="action" value="remove_avatar">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Remove Photo</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Edit Profile</h5>
                        <form method="POST">
                            <?= CSRF::hiddenField() ?>
                            <input type="hidden" name="action" value="profile">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Change Password</h5>
                        <form method="POST">
                            <?= CSRF::hiddenField() ?>
                            <input type="hidden" name="action" value="password">
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" minlength="8" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-warning">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
