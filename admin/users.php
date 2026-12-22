<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
require_once '../includes/csrf.php';
require_once '../includes/functions.php';

$auth->requireAdmin();
$db = Database::getInstance();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::validateRequest();
    $action = $_POST['action'] ?? '';

    if ($action === 'delete' && isset($_POST['user_id'])) {
        $db->delete("DELETE FROM users WHERE id = ? AND role != 'admin'", [(int)$_POST['user_id']]);
        $message = 'User deleted.';
    } elseif ($action === 'toggle_admin' && isset($_POST['user_id'])) {
        $user = $db->fetch("SELECT role FROM users WHERE id = ?", [(int)$_POST['user_id']]);
        if ($user) {
            $newRole = $user['role'] === 'admin' ? 'user' : 'admin';
            $db->update("UPDATE users SET role = ? WHERE id = ?", [$newRole, (int)$_POST['user_id']]);
            $message = 'User role updated.';
        }
    }
}

$users = $db->fetchAll("SELECT id, name, email, role, email_verified_at, created_at, 
    (SELECT COUNT(*) FROM resumes WHERE user_id = users.id AND is_deleted = 0) as resume_count,
    (SELECT COUNT(*) FROM downloads WHERE user_id = users.id) as download_count
    FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shield me-2"></i>Admin Panel</a>
            <div><a href="../dashboard.php" class="btn btn-sm btn-outline-light">Dashboard</a></div>
        </div>
    </nav>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Manage Users</h4>
            <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
        <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Resumes</th><th>Downloads</th><th>Verified</th><th>Joined</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['name']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><span class="badge bg-<?= $u['role']==='admin'?'danger':'primary' ?>"><?= ucfirst($u['role']) ?></span></td>
                                <td><?= $u['resume_count'] ?></td>
                                <td><?= $u['download_count'] ?></td>
                                <td><?= $u['email_verified_at'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-muted"></i>' ?></td>
                                <td><small class="text-muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></small></td>
                                <td>
                                    <form method="POST" style="display:inline">
                                        <?= CSRF::hiddenField() ?>
                                        <input type="hidden" name="action" value="toggle_admin">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Toggle Admin"><?= $u['role']==='admin' ? '<i class="bi bi-person-down"></i>' : '<i class="bi bi-person-up"></i>' ?></button>
                                    </form>
                                    <?php if ($u['role'] !== 'admin'): ?>
                                    <form method="POST" style="display:inline" onsubmit="return confirm('Delete this user and all their data?')">
                                        <?= CSRF::hiddenField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
