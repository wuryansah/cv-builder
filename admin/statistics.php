<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$auth->requireAdmin();
$db = Database::getInstance();

// Monthly downloads for last 6 months
$monthlyDownloads = $db->fetchAll("SELECT DATE_FORMAT(downloaded_at, '%Y-%m') as month, COUNT(*) as count FROM downloads WHERE downloaded_at > DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(downloaded_at, '%Y-%m') ORDER BY month");

// Top users by resume count
$topUsers = $db->fetchAll("SELECT u.id, u.name, u.email, COUNT(r.id) as resume_count, COUNT(d.id) as download_count FROM users u LEFT JOIN resumes r ON u.id = r.user_id AND r.is_deleted = 0 LEFT JOIN downloads d ON u.id = d.user_id GROUP BY u.id ORDER BY resume_count DESC LIMIT 10");

// Template distribution data
$templateDist = $db->fetchAll("SELECT template, COUNT(*) as count FROM resumes WHERE is_deleted=0 GROUP BY template ORDER BY count DESC");

// Daily activity (last 14 days)
$dailyActivity = $db->fetchAll("SELECT DATE(created_at) as date, COUNT(*) as count FROM resumes WHERE created_at > DATE_SUB(NOW(), INTERVAL 14 DAY) AND is_deleted=0 GROUP BY DATE(created_at) ORDER BY date");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics - Admin - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shield me-2"></i>Admin Panel</a>
            <div><a href="index.php" class="btn btn-sm btn-outline-light">Dashboard</a></div>
        </div>
    </nav>
    <div class="container-fluid py-4">
        <h4 class="fw-bold mb-4">Statistics</h4>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white"><h6 class="fw-bold mb-0">Template Distribution</h6></div>
                    <div class="card-body">
                        <canvas id="templateChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white"><h6 class="fw-bold mb-0">Monthly Downloads</h6></div>
                    <div class="card-body">
                        <canvas id="downloadChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white"><h6 class="fw-bold mb-0">Top Users</h6></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead><tr><th>User</th><th>Email</th><th>Resumes</th><th>Downloads</th></tr></thead>
                                <tbody>
                                    <?php foreach ($topUsers as $u): ?>
                                    <tr><td><?= htmlspecialchars($u['name']) ?></td><td><?= htmlspecialchars($u['email']) ?></td><td><?= $u['resume_count'] ?></td><td><?= $u['download_count'] ?></td></tr>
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
    <script>
    // Template chart
    new Chart(document.getElementById('templateChart'), {
        type: 'doughnut',
        data: {
            labels: [<?php foreach ($templateDist as $t): ?>'<?= ucfirst($t['template']) ?>',<?php endforeach; ?>],
            datasets: [{ data: [<?php foreach ($templateDist as $t): ?><?= $t['count'] ?>,<?php endforeach; ?>], backgroundColor: ['#2563eb','#7c3aed','#dc2626','#059669','#d97706','#0891b2','#db2777','#4f46e5','#ca8a04','#16a34a'] }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    // Download chart
    new Chart(document.getElementById('downloadChart'), {
        type: 'bar',
        data: {
            labels: [<?php foreach ($monthlyDownloads as $m): ?>'<?= $m['month'] ?>',<?php endforeach; ?>],
            datasets: [{ label: 'Downloads', data: [<?php foreach ($monthlyDownloads as $m): ?><?= $m['count'] ?>,<?php endforeach; ?>], backgroundColor: '#2563eb' }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
    </script>
</body>
</html>
