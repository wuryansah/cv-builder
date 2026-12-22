<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/database.php';
require_once 'includes/csrf.php';
require_once 'includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$userId = $auth->currentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $title = sanitize($_POST['title'] ?? 'Untitled Resume');
        $template = sanitize($_POST['template'] ?? 'modern');
        $id = $db->insert(
            "INSERT INTO resumes (user_id, title, template, section_order) VALUES (?, ?, ?, ?)",
            [$userId, $title, $template, json_encode(getDefaultSectionOrder())]
        );
        $db->insert("INSERT INTO personal_info (resume_id) VALUES (?)", [$id]);
        header("Location: editor.php?id=" . $id);
        exit;
    }

    elseif ($action === 'duplicate') {
        $resumeId = (int)$_POST['resume_id'];
        $original = getResumeData($db, $resumeId);
        if ($original && $original['user_id'] == $userId) {
            $db->insert(
                "INSERT INTO resumes (user_id, title, template, primary_color, accent_color, font_family, font_size, margins, spacing, header_style, section_order, show_sections) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$userId, $original['title'] . ' (Copy)', $original['template'], $original['primary_color'], $original['accent_color'], $original['font_family'], $original['font_size'], $original['margins'], $original['spacing'], $original['header_style'], $original['section_order'], $original['show_sections']]
            );
            $newId = $db->getConnection()->lastInsertId();
            foreach (['personal_info', 'experiences', 'education', 'skills', 'languages', 'certifications', 'projects', 'resume_references', 'awards', 'interests', 'social_media'] as $table) {
                $rows = $db->fetchAll("SELECT * FROM $table WHERE resume_id = ?", [$resumeId]);
                foreach ($rows as $row) {
                    unset($row['id']);
                    $row['resume_id'] = $newId;
                    $cols = implode(',', array_keys($row));
                    $vals = implode(',', array_fill(0, count($row), '?'));
                    $db->insert("INSERT INTO $table ($cols) VALUES ($vals)", array_values($row));
                }
            }
            $_SESSION['toast'] = ['type' => 'success', 'message' => 'Resume duplicated successfully!'];
        }
    }

    elseif ($action === 'delete') {
        $resumeId = (int)$_POST['resume_id'];
        $resume = $db->fetch("SELECT id, user_id FROM resumes WHERE id = ? AND user_id = ?", [$resumeId, $userId]);
        if ($resume) {
            $db->update("UPDATE resumes SET is_deleted = 1 WHERE id = ?", [$resumeId]);
            $_SESSION['toast'] = ['type' => 'success', 'message' => 'Resume moved to trash.'];
        }
    }

    elseif ($action === 'rename') {
        $resumeId = (int)$_POST['resume_id'];
        $title = sanitize($_POST['title'] ?? 'Untitled Resume');
        $db->update("UPDATE resumes SET title = ? WHERE id = ? AND user_id = ?", [$title, $resumeId, $userId]);
        $_SESSION['toast'] = ['type' => 'success', 'message' => 'Resume renamed!'];
    }
}

$resumes = $db->fetchAll(
    "SELECT r.*, COUNT(d.id) as download_count 
     FROM resumes r 
     LEFT JOIN downloads d ON r.id = d.resume_id 
     WHERE r.user_id = ? AND r.is_deleted = 0 
     GROUP BY r.id 
     ORDER BY r.updated_at DESC",
    [$userId]
);

$stats = $db->fetch(
    "SELECT COUNT(*) as total, 
            (SELECT COUNT(*) FROM resumes WHERE user_id = ? AND is_deleted = 0 AND updated_at > DATE_SUB(NOW(), INTERVAL 7 DAY)) as recent,
            (SELECT COUNT(*) FROM downloads WHERE user_id = ?) as downloads
     FROM resumes WHERE user_id = ? AND is_deleted = 0",
    [$userId, $userId, $userId]
);

$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php"><i class="bi bi-file-earmark-text me-2"></i><?= SITE_NAME ?></a>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="text-white text-decoration-none dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 me-2"></i>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-gear me-2"></i>Profile</a></li>
                        <?php if ($auth->isAdmin()): ?>
                        <li><a class="dropdown-item" href="admin/index.php"><i class="bi bi-shield me-2"></i>Admin</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="container">
            <?php if ($toast): ?>
            <div class="alert alert-<?= $toast['type'] ?> alert-dismissible fade show"><?= htmlspecialchars($toast['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">My Resumes</h2>
                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="bi bi-plus-lg me-2"></i>Create New Resume
                </button>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Resumes</h5>
                            <h2 class="fw-bold mb-0"><?= $stats['total'] ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Recent (7 days)</h5>
                            <h2 class="fw-bold mb-0"><?= $stats['recent'] ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">Downloads</h5>
                            <h2 class="fw-bold mb-0"><?= $stats['downloads'] ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (empty($resumes)): ?>
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-plus display-1 text-muted"></i>
                <h3 class="mt-3 text-muted">No resumes yet</h3>
                <p class="text-muted">Create your first professional resume to get started.</p>
                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createModal">Create Resume</button>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($resumes as $resume): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card resume-card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title fw-bold mb-1">
                                        <a href="editor.php?id=<?= $resume['id'] ?>" class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($resume['title']) ?>
                                        </a>
                                    </h5>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i><?= timeAgo($resume['updated_at']) ?>
                                        <span class="ms-2 badge bg-light text-dark"><?= ucfirst($resume['template']) ?></span>
                                    </small>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <a href="editor.php?id=<?= $resume['id'] ?>" class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="preview.php?id=<?= $resume['id'] ?>" class="btn btn-sm btn-outline-secondary flex-fill">
                                    <i class="bi bi-eye"></i> Preview
                                </a>
                                <a href="download.php?id=<?= $resume['id'] ?>" class="btn btn-sm btn-outline-success flex-fill">
                                    <i class="bi bi-download"></i> PDF
                                </a>
                            </div>
                            <div class="d-flex gap-2 mt-2">
                                <button class="btn btn-sm btn-outline-info flex-fill" onclick="duplicateResume(<?= $resume['id'] ?>)">
                                    <i class="bi bi-files"></i> Duplicate
                                </button>
                                <button class="btn btn-sm btn-outline-warning flex-fill" onclick="renameResume(<?= $resume['id'] ?>, '<?= htmlspecialchars(addslashes($resume['title'])) ?>')">
                                    <i class="bi bi-pencil-square"></i> Rename
                                </button>
                                <button class="btn btn-sm btn-outline-danger flex-fill" onclick="deleteResume(<?= $resume['id'] ?>)">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0 text-muted small">
                            <i class="bi bi-download me-1"></i><?= $resume['download_count'] ?> downloads
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <?= CSRF::hiddenField() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Create New Resume</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Resume Title</label>
                            <input type="text" name="title" class="form-control form-control-lg" placeholder="e.g. Software Engineer Resume" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Template</label>
                            <select name="template" class="form-select form-select-lg">
                                <?php foreach (getTemplateList() as $key => $label): ?>
                                <option value="<?= $key ?>"><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Resume</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="duplicateForm" method="POST" style="display:none">
        <input type="hidden" name="action" value="duplicate">
        <?= CSRF::hiddenField() ?>
        <input type="hidden" name="resume_id" id="duplicateId">
    </form>

    <form id="deleteForm" method="POST" style="display:none">
        <input type="hidden" name="action" value="delete">
        <?= CSRF::hiddenField() ?>
        <input type="hidden" name="resume_id" id="deleteId">
    </form>

    <div class="modal fade" id="renameModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" value="rename">
                    <input type="hidden" name="resume_id" id="renameId">
                    <?= CSRF::hiddenField() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Rename Resume</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="title" id="renameTitle" class="form-control form-control-lg" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function duplicateResume(id) {
        document.getElementById('duplicateId').value = id;
        document.getElementById('duplicateForm').submit();
    }
    function deleteResume(id) {
        if (confirm('Are you sure you want to delete this resume?')) {
            document.getElementById('deleteId').value = id;
            document.getElementById('deleteForm').submit();
        }
    }
    function renameResume(id, title) {
        document.getElementById('renameId').value = id;
        document.getElementById('renameTitle').value = title;
        new bootstrap.Modal(document.getElementById('renameModal')).show();
    }
    </script>
</body>
</html>
