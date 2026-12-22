<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
require_once '../includes/csrf.php';
require_once '../includes/functions.php';

$auth->requireAdmin();

$db = Database::getInstance();

$stats = $db->fetch("SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM users WHERE role='admin') as admins,
    (SELECT COUNT(*) FROM resumes WHERE is_deleted=0) as total_resumes,
    (SELECT COUNT(*) FROM downloads) as total_downloads,
    (SELECT COUNT(*) FROM users WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)) as new_users_week,
    (SELECT COUNT(*) FROM resumes WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY) AND is_deleted=0) as new_resumes_week
");

$recentUsers = $db->fetchAll("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5");
$recentResumes = $db->fetchAll("SELECT r.id, r.title, r.template, u.name as user_name, r.updated_at FROM resumes r JOIN users u ON r.user_id = u.id WHERE r.is_deleted = 0 ORDER BY r.updated_at DESC LIMIT 5");
$templateUsage = $db->fetchAll("SELECT template, COUNT(*) as count FROM resumes WHERE is_deleted=0 GROUP BY template ORDER BY count DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shield me-2"></i>Admin Panel</a>
            <div class="d-flex align-items-center gap-2">
                <a href="../dashboard.php" class="btn btn-sm btn-outline-light"><i class="bi bi-grid me-1"></i>Dashboard</a>
                <a href="../logout.php" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body"><h6>Total Users</h6><h2 class="fw-bold mb-0"><?= $stats['total_users'] ?></h2><small><?= $stats['new_users_week'] ?> new this week</small></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body"><h6>Total Resumes</h6><h2 class="fw-bold mb-0"><?= $stats['total_resumes'] ?></h2><small><?= $stats['new_resumes_week'] ?> new this week</small></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body"><h6>Downloads</h6><h2 class="fw-bold mb-0"><?= $stats['total_downloads'] ?></h2></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-warning text-white">
                    <div class="card-body"><h6>Admins</h6><h2 class="fw-bold mb-0"><?= $stats['admins'] ?></h2></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="fw-bold mb-0">Recent Resumes</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Title</th><th>User</th><th>Template</th><th>Updated</th></tr></thead>
                                <tbody>
                                    <?php foreach ($recentResumes as $r): ?>
                                    <tr><td><a href="../preview.php?id=<?= $r['id'] ?>" target="_blank"><?= htmlspecialchars($r['title']) ?></a></td><td><?= htmlspecialchars($r['user_name']) ?></td><td><span class="badge bg-light text-dark"><?= ucfirst($r['template']) ?></span></td><td><small class="text-muted"><?= timeAgo($r['updated_at']) ?></small></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="fw-bold mb-0">Template Usage</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($templateUsage as $t): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?= ucfirst($t['template']) ?></span>
                            <span class="badge bg-primary rounded-pill"><?= $t['count'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Recent Users</h5>
                        <a href="users.php" class="btn btn-sm btn-primary">Manage Users</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
                                <tbody>
                                    <?php foreach ($recentUsers as $u): ?>
                                    <tr><td><?= htmlspecialchars($u['name']) ?></td><td><?= htmlspecialchars($u['email']) ?></td><td><span class="badge bg-<?= $u['role']==='admin'?'danger':'primary' ?>"><?= ucfirst($u['role']) ?></span></td><td><small class="text-muted"><?= timeAgo($u['created_at']) ?></small></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
