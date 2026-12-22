<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
require_once '../includes/csrf.php';
require_once '../includes/functions.php';

$auth->requireAdmin();
$db = Database::getInstance();
$message = '';
$error = '';

// Get template usage stats
$templates = getTemplateList();
$templateStats = $db->fetchAll("SELECT template, COUNT(*) as count, COUNT(DISTINCT user_id) as users FROM resumes WHERE is_deleted=0 GROUP BY template ORDER BY count DESC");
$templateStatsMap = [];
foreach ($templateStats as $ts) {
    $templateStatsMap[$ts['template']] = $ts;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template Management - Admin - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shield me-2"></i>Admin Panel</a>
            <div><a href="index.php" class="btn btn-sm btn-outline-light">Dashboard</a></div>
        </div>
    </nav>
    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4">Template Management</h4>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Template</th><th>Key</th><th>Used By</th><th>Total Resumes</th><th>Preview</th></tr></thead>
                        <tbody>
                            <?php foreach ($templates as $key => $label): 
                                $stat = $templateStatsMap[$key] ?? ['count' => 0, 'users' => 0];
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($label) ?></strong></td>
                                <td><code><?= htmlspecialchars($key) ?></code></td>
                                <td><?= $stat['users'] ?> users</td>
                                <td><?= $stat['count'] ?> resumes</td>
                                <td><span class="badge bg-success">Active</span></td>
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
