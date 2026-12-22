<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/database.php';
require_once 'includes/csrf.php';
require_once 'includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$userId = $auth->currentUserId();
$resumeId = (int)($_GET['id'] ?? 0);

$resume = $db->fetch("SELECT * FROM resumes WHERE id = ? AND user_id = ? AND is_deleted = 0", [$resumeId, $userId]);
if (!$resume) {
    header('Location: dashboard.php');
    exit;
}

$resumeData = getResumeData($db, $resumeId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::validateRequest();
    $action = $_POST['editor_action'] ?? '';

    if ($action === 'save_settings') {
        $db->update("UPDATE resumes SET template=?, primary_color=?, accent_color=?, font_family=?, font_size=?, margins=?, spacing=?, header_style=? WHERE id=?",
            [sanitize($_POST['template']), sanitize($_POST['primary_color']), sanitize($_POST['accent_color']),
             sanitize($_POST['font_family']), sanitize($_POST['font_size']), sanitize($_POST['margins']),
             sanitize($_POST['spacing']), sanitize($_POST['header_style']), $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_title') {
        $db->update("UPDATE resumes SET title=? WHERE id=?", [sanitize($_POST['title']), $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_personal') {
        $existing = $db->fetch("SELECT id FROM personal_info WHERE resume_id=?", [$resumeId]);
        $data = [
            sanitize($_POST['full_name'] ?? ''),
            ($_POST['date_of_birth'] ?? '') ?: null,
            sanitize($_POST['job_title'] ?? ''),
            sanitize($_POST['address'] ?? ''),
            sanitize($_POST['email'] ?? ''),
            sanitize($_POST['phone'] ?? ''),
            sanitize($_POST['website'] ?? ''),
            sanitize($_POST['linkedin'] ?? ''),
            sanitize($_POST['github'] ?? ''),
            sanitize($_POST['portfolio'] ?? ''),
            sanitize($_POST['summary'] ?? '')
        ];
        if ($existing) {
            $db->update("UPDATE personal_info SET full_name=?, date_of_birth=?, job_title=?, address=?, email=?, phone=?, website=?, linkedin=?, github=?, portfolio=?, summary=? WHERE resume_id=?",
                array_merge($data, [$resumeId]));
        } else {
            $db->insert("INSERT INTO personal_info (resume_id, full_name, date_of_birth, job_title, address, email, phone, website, linkedin, github, portfolio, summary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                array_merge([$resumeId], $data));
        }
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_experience') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['company'] ?? ''), sanitize($_POST['position'] ?? ''),
                 ($_POST['start_date'] ?? '') ?: null, ($_POST['end_date'] ?? '') ?: null,
                 ($_POST['is_current'] ?? '0') === '1' ? 1 : 0, sanitize($_POST['description'] ?? ''), (int)($_POST['sort_order'] ?? 0)];
         if ($id > 0) {
             $db->update("UPDATE experiences SET resume_id=?, company=?, position=?, start_date=?, end_date=?, is_current=?, description=?, sort_order=? WHERE id=? AND resume_id=?",
                 array_merge($data, [$id, $resumeId]));
         } else {
             $id = $db->insert("INSERT INTO experiences (resume_id, company, position, start_date, end_date, is_current, description, sort_order) VALUES (?,?,?,?,?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_experience') {
        $db->delete("DELETE FROM experiences WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_education') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['institution'] ?? ''), sanitize($_POST['degree'] ?? ''),
                 sanitize($_POST['field_of_study'] ?? ''), ($_POST['start_date'] ?? '') ?: null,
                 ($_POST['end_date'] ?? '') ?: null, sanitize($_POST['description'] ?? ''), (int)($_POST['sort_order'] ?? 0)];
         if ($id > 0) {
             $db->update("UPDATE education SET resume_id=?, institution=?, degree=?, field_of_study=?, start_date=?, end_date=?, description=?, sort_order=? WHERE id=? AND resume_id=?",
                 array_merge($data, [$id, $resumeId]));
         } else {
             $id = $db->insert("INSERT INTO education (resume_id, institution, degree, field_of_study, start_date, end_date, description, sort_order) VALUES (?,?,?,?,?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_education') {
        $db->delete("DELETE FROM education WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_skill') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['name'] ?? ''), (int)($_POST['level'] ?? 0),
                 sanitize($_POST['category'] ?? 'technical'), (int)($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $db->update("UPDATE skills SET resume_id=?, name=?, level=?, category=?, sort_order=? WHERE id=? AND resume_id=?",
                array_merge($data, [$id, $resumeId]));
        } else {
            $id = $db->insert("INSERT INTO skills (resume_id, name, level, category, sort_order) VALUES (?,?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_skill') {
        $db->delete("DELETE FROM skills WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_language') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['name'] ?? ''), sanitize($_POST['proficiency'] ?? 'intermediate'), (int)($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $db->update("UPDATE languages SET resume_id=?, name=?, proficiency=?, sort_order=? WHERE id=? AND resume_id=?",
                array_merge($data, [$id, $resumeId]));
        } else {
            $id = $db->insert("INSERT INTO languages (resume_id, name, proficiency, sort_order) VALUES (?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_language') {
        $db->delete("DELETE FROM languages WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_certification') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['name'] ?? ''), sanitize($_POST['issuer'] ?? ''),
                 $_POST['date'] ?? null, sanitize($_POST['description'] ?? ''), (int)($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $db->update("UPDATE certifications SET resume_id=?, name=?, issuer=?, date=?, description=?, sort_order=? WHERE id=? AND resume_id=?",
                array_merge($data, [$id, $resumeId]));
        } else {
            $id = $db->insert("INSERT INTO certifications (resume_id, name, issuer, date, description, sort_order) VALUES (?,?,?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_certification') {
        $db->delete("DELETE FROM certifications WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_project') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['name'] ?? ''), sanitize($_POST['description'] ?? ''),
                 sanitize($_POST['url'] ?? ''), ($_POST['start_date'] ?? '') ?: null, ($_POST['end_date'] ?? '') ?: null,
                 sanitize($_POST['technologies'] ?? ''), (int)($_POST['sort_order'] ?? 0)];
         if ($id > 0) {
             $db->update("UPDATE projects SET resume_id=?, name=?, description=?, url=?, start_date=?, end_date=?, technologies=?, sort_order=? WHERE id=? AND resume_id=?",
                 array_merge($data, [$id, $resumeId]));
         } else {
             $id = $db->insert("INSERT INTO projects (resume_id, name, description, url, start_date, end_date, technologies, sort_order) VALUES (?,?,?,?,?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_project') {
        $db->delete("DELETE FROM projects WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_reference') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['name'] ?? ''), sanitize($_POST['company'] ?? ''),
                 sanitize($_POST['position'] ?? ''), sanitize($_POST['email'] ?? ''),
                 sanitize($_POST['phone'] ?? ''), (int)($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $db->update("UPDATE resume_references SET resume_id=?, name=?, company=?, position=?, email=?, phone=?, sort_order=? WHERE id=? AND resume_id=?",
                array_merge($data, [$id, $resumeId]));
        } else {
            $id = $db->insert("INSERT INTO resume_references (resume_id, name, company, position, email, phone, sort_order) VALUES (?,?,?,?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_reference') {
        $db->delete("DELETE FROM resume_references WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_award') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['name'] ?? ''), sanitize($_POST['issuer'] ?? ''),
                 $_POST['date'] ?? null, sanitize($_POST['description'] ?? ''), (int)($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $db->update("UPDATE awards SET resume_id=?, name=?, issuer=?, date=?, description=?, sort_order=? WHERE id=? AND resume_id=?",
                array_merge($data, [$id, $resumeId]));
        } else {
            $id = $db->insert("INSERT INTO awards (resume_id, name, issuer, date, description, sort_order) VALUES (?,?,?,?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_award') {
        $db->delete("DELETE FROM awards WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_interest') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [$resumeId, sanitize($_POST['name'] ?? ''), (int)($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $db->update("UPDATE interests SET resume_id=?, name=?, sort_order=? WHERE id=? AND resume_id=?",
                array_merge($data, [$id, $resumeId]));
        } else {
            $id = $db->insert("INSERT INTO interests (resume_id, name, sort_order) VALUES (?,?,?)", $data);
        }
        jsonResponse(['success' => true, 'id' => $id]);
    }

    elseif ($action === 'delete_interest') {
        $db->delete("DELETE FROM interests WHERE id=? AND resume_id=?", [(int)$_POST['id'], $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_section_order') {
        $order = $_POST['section_order'] ?? '[]';
        $sections = json_decode($order, true);
        $db->update("UPDATE resumes SET section_order=? WHERE id=?", [json_encode($sections), $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'toggle_section') {
        $section = sanitize($_POST['section'] ?? '');
        $hidden = $_POST['hidden'] === 'true';
        $existing = $resume['show_sections'] ? json_decode($resume['show_sections'], true) : [];
        if ($hidden) {
            $existing[] = $section;
        } else {
            $existing = array_filter($existing, fn($s) => $s !== $section);
        }
        $db->update("UPDATE resumes SET show_sections=? WHERE id=?", [json_encode(array_values($existing)), $resumeId]);
        jsonResponse(['success' => true]);
    }

    elseif ($action === 'save_photo') {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($_FILES['photo']['type'], $allowed)) {
                jsonResponse(['error' => 'Invalid file type. Allowed: JPG, PNG, WEBP'], 400);
            }
            if ($_FILES['photo']['size'] > MAX_FILE_SIZE) {
                jsonResponse(['error' => 'File too large. Max 5MB.'], 400);
            }
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = 'photo_' . $resumeId . '_' . time() . '.' . $ext;
            $dest = UPLOAD_DIR . $filename;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                $existing = $db->fetch("SELECT id, photo FROM personal_info WHERE resume_id=?", [$resumeId]);
                if ($existing && $existing['photo']) {
                    $oldFile = UPLOAD_DIR . basename($existing['photo']);
                    if (file_exists($oldFile)) unlink($oldFile);
                }
                $photoUrl = 'assets/uploads/' . $filename;
                if ($existing) {
                    $db->update("UPDATE personal_info SET photo=? WHERE resume_id=?", [$photoUrl, $resumeId]);
                } else {
                    $db->insert("INSERT INTO personal_info (resume_id, photo) VALUES (?,?)", [$resumeId, $photoUrl]);
                }
                jsonResponse(['success' => true, 'url' => SITE_URL . $photoUrl]);
            }
        }
        jsonResponse(['error' => 'Upload failed'], 400);
    }

    elseif ($action === 'remove_photo') {
        $existing = $db->fetch("SELECT id, photo FROM personal_info WHERE resume_id=?", [$resumeId]);
        if ($existing && $existing['photo']) {
            $oldFile = UPLOAD_DIR . basename($existing['photo']);
            if (file_exists($oldFile)) unlink($oldFile);
            $db->update("UPDATE personal_info SET photo=NULL WHERE resume_id=?", [$resumeId]);
        }
        jsonResponse(['success' => true]);
    }

    jsonResponse(['error' => 'Unknown action'], 400);
}

$templates = getTemplateList();
$fonts = ['Inter', 'Arial', 'Helvetica', 'Georgia', 'Times New Roman', 'Roboto', 'Open Sans', 'Lato', 'Montserrat', 'Poppins', 'Playfair Display', 'Merriweather'];
$sectionLabels = [
    'personal' => 'Personal Information',
    'summary' => 'Professional Summary',
    'experience' => 'Work Experience',
    'education' => 'Education',
    'skills' => 'Skills',
    'certifications' => 'Certifications',
    'projects' => 'Projects',
    'languages' => 'Languages',
    'awards' => 'Awards',
    'references' => 'References',
    'interests' => 'Interests'
];
$hiddenSections = $resumeData['show_sections'] ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor - <?= htmlspecialchars($resume['title']) ?> - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/editor.css" rel="stylesheet">
</head>
<body class="editor-page">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="dashboard.php"><i class="bi bi-arrow-left me-2"></i>Dashboard</a>
            <div class="d-flex align-items-center gap-2">
                <span id="editorTitle" class="text-white fw-bold"><?= htmlspecialchars($resume['title']) ?></span>
                <button class="btn btn-sm btn-outline-light" onclick="editTitle()" title="Rename"><i class="bi bi-pencil"></i></button>
            </div>
            <div class="d-flex gap-2">
                <a href="preview.php?id=<?= $resumeId ?>" target="_blank" class="btn btn-outline-light btn-sm"><i class="bi bi-eye me-1"></i>Preview</a>
                <a href="download.php?id=<?= $resumeId ?>" class="btn btn-success btn-sm"><i class="bi bi-download me-1"></i>PDF</a>
            </div>
        </div>
    </nav>

    <div class="editor-layout">
        <div class="editor-sidebar">
            <div class="p-3">
                <ul class="nav nav-pills flex-column" id="editorTabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" href="#personal" data-bs-toggle="pill"><i class="bi bi-person me-2"></i>Personal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#summary" data-bs-toggle="pill"><i class="bi bi-text-paragraph me-2"></i>Summary</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience" data-bs-toggle="pill"><i class="bi bi-briefcase me-2"></i>Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="#education" data-bs-toggle="pill"><i class="bi bi-mortarboard me-2"></i>Education</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills" data-bs-toggle="pill"><i class="bi bi-stars me-2"></i>Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#languages" data-bs-toggle="pill"><i class="bi bi-translate me-2"></i>Languages</a></li>
                    <li class="nav-item"><a class="nav-link" href="#certifications" data-bs-toggle="pill"><i class="bi bi-patch-check me-2"></i>Certifications</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects" data-bs-toggle="pill"><i class="bi bi-folder me-2"></i>Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#awards" data-bs-toggle="pill"><i class="bi bi-trophy me-2"></i>Awards</a></li>
                    <li class="nav-item"><a class="nav-link" href="#references" data-bs-toggle="pill"><i class="bi bi-people me-2"></i>References</a></li>
                    <li class="nav-item"><a class="nav-link" href="#interests" data-bs-toggle="pill"><i class="bi bi-heart me-2"></i>Interests</a></li>
                    <li class="nav-item"><a class="nav-link" href="#settings" data-bs-toggle="pill"><i class="bi bi-gear me-2"></i>Settings</a></li>
                </ul>
            </div>
        </div>

        <div class="editor-content">
            <div class="tab-content p-4">
                <div class="tab-pane fade show active" id="personal">
                    <h4 class="mb-4">Personal Information</h4>
                    <form id="personalForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['full_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['date_of_birth'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Job Title</label>
                                <input type="text" name="job_title" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['job_title'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['phone'] ?? '') ?>">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['address'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Website</label>
                                <input type="url" name="website" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['website'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" name="linkedin" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['linkedin'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">GitHub</label>
                                <input type="url" name="github" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['github'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Portfolio</label>
                                <input type="url" name="portfolio" class="form-control" value="<?= htmlspecialchars($resumeData['personal_info']['portfolio'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Photo</label>
                                <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp" id="photoInput">
                                <?php if (!empty($resumeData['personal_info']['photo'])): ?>
                                <div class="mt-2">
                                    <img src="<?= htmlspecialchars($resumeData['personal_info']['photo']) ?>" class="photo-preview" id="photoPreview">
                                    <button type="button" class="btn btn-sm btn-danger mt-1" onclick="removePhoto()"><i class="bi bi-trash"></i></button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="savePersonal()"><i class="bi bi-check me-2"></i>Save</button>
                    </form>
                </div>

                <div class="tab-pane fade" id="summary">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Professional Summary</h4>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="aiImprove('summary')">
                            <i class="bi bi-robot me-1"></i>Improve with AI
                        </button>
                    </div>
                    <form id="summaryForm">
                        <div class="mb-3">
                            <textarea name="summary" class="form-control" rows="8" placeholder="Write a brief professional summary about yourself..."><?= htmlspecialchars($resumeData['personal_info']['summary'] ?? '') ?></textarea>
                            <small class="text-muted">2-4 sentences recommended</small>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="savePersonal()"><i class="bi bi-check me-2"></i>Save</button>
                    </form>
                </div>

                <div class="tab-pane fade" id="experience">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Work Experience</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addExperience()"><i class="bi bi-plus me-1"></i>Add Experience</button>
                    </div>
                    <div id="experienceList">
                        <?php foreach ($resumeData['experiences'] as $exp): ?>
                        <div class="card mb-3 exp-card" data-id="<?= $exp['id'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="fw-bold"><?= htmlspecialchars($exp['position']) ?> at <?= htmlspecialchars($exp['company']) ?></h6>
                                    <div>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteExperience(<?= $exp['id'] ?>)"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm exp-company" value="<?= htmlspecialchars($exp['company']) ?>" placeholder="Company"></div>
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm exp-position" value="<?= htmlspecialchars($exp['position']) ?>" placeholder="Position"></div>
                                    <div class="col-md-3"><input type="date" class="form-control form-control-sm exp-start" value="<?= $exp['start_date'] ?>"></div>
                                    <div class="col-md-3"><input type="date" class="form-control form-control-sm exp-end" value="<?= $exp['end_date'] ?>"></div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input exp-current" id="exp_current_<?= $exp['id'] ?>" <?= $exp['is_current'] ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="exp_current_<?= $exp['id'] ?>">Current</label>
                                        </div>
                                    </div>
                                    <div class="col-12"><textarea class="form-control form-control-sm exp-desc" rows="3" placeholder="Description"><?= htmlspecialchars($exp['description'] ?? '') ?></textarea></div>
                                </div>
                                <button class="btn btn-sm btn-success mt-2" onclick="saveExperience(<?= $exp['id'] ?>, this)"><i class="bi bi-check"></i> Save</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="education">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Education</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addEducation()"><i class="bi bi-plus me-1"></i>Add Education</button>
                    </div>
                    <div id="educationList">
                        <?php foreach ($resumeData['education'] as $edu): ?>
                        <div class="card mb-3 edu-card" data-id="<?= $edu['id'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="fw-bold"><?= htmlspecialchars($edu['degree']) ?> at <?= htmlspecialchars($edu['institution']) ?></h6>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteEducation(<?= $edu['id'] ?>)"><i class="bi bi-trash"></i></button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm edu-institution" value="<?= htmlspecialchars($edu['institution']) ?>" placeholder="Institution"></div>
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm edu-degree" value="<?= htmlspecialchars($edu['degree']) ?>" placeholder="Degree"></div>
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm edu-field" value="<?= htmlspecialchars($edu['field_of_study'] ?? '') ?>" placeholder="Field of Study"></div>
                                    <div class="col-md-3"><input type="date" class="form-control form-control-sm edu-start" value="<?= $edu['start_date'] ?>"></div>
                                    <div class="col-md-3"><input type="date" class="form-control form-control-sm edu-end" value="<?= $edu['end_date'] ?>"></div>
                                    <div class="col-12"><textarea class="form-control form-control-sm edu-desc" rows="2" placeholder="Description"><?= htmlspecialchars($edu['description'] ?? '') ?></textarea></div>
                                </div>
                                <button class="btn btn-sm btn-success mt-2" onclick="saveEducation(<?= $edu['id'] ?>, this)"><i class="bi bi-check"></i> Save</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="skills">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Skills</h4>
                        <div>
                            <button type="button" class="btn btn-outline-info btn-sm me-2" onclick="aiSuggestSkills()"><i class="bi bi-robot me-1"></i>Suggest Skills</button>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addSkill()"><i class="bi bi-plus me-1"></i>Add Skill</button>
                        </div>
                    </div>
                    <ul class="nav nav-tabs mb-3" id="skillTabs">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#techSkills">Technical</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#softSkills">Soft Skills</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="techSkills">
                            <div class="row" id="techSkillList">
                                <?php foreach ($resumeData['skills'] as $sk): if ($sk['category'] !== 'technical') continue; ?>
                                <div class="col-md-6 mb-3 skill-item" data-id="<?= $sk['id'] ?>">
                                    <div class="d-flex gap-2 align-items-center">
                                        <input type="text" class="form-control form-control-sm skill-name" value="<?= htmlspecialchars($sk['name']) ?>">
                                        <input type="range" class="form-range w-25 skill-level" min="0" max="100" value="<?= $sk['level'] ?>">
                                        <span class="skill-val badge bg-primary"><?= $sk['level'] ?>%</span>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSkill(<?= $sk['id'] ?>)"><i class="bi bi-x"></i></button>
                                        <button class="btn btn-sm btn-success" onclick="saveSkill(<?= $sk['id'] ?>, 'technical', this)"><i class="bi bi-check"></i></button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="softSkills">
                            <div class="row" id="softSkillList">
                                <?php foreach ($resumeData['skills'] as $sk): if ($sk['category'] !== 'soft') continue; ?>
                                <div class="col-md-6 mb-3 skill-item" data-id="<?= $sk['id'] ?>">
                                    <div class="d-flex gap-2 align-items-center">
                                        <input type="text" class="form-control form-control-sm skill-name" value="<?= htmlspecialchars($sk['name']) ?>">
                                        <input type="range" class="form-range w-25 skill-level" min="0" max="100" value="<?= $sk['level'] ?>">
                                        <span class="skill-val badge bg-success"><?= $sk['level'] ?>%</span>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSkill(<?= $sk['id'] ?>)"><i class="bi bi-x"></i></button>
                                        <button class="btn btn-sm btn-success" onclick="saveSkill(<?= $sk['id'] ?>, 'soft', this)"><i class="bi bi-check"></i></button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="languages">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Languages</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addLanguage()"><i class="bi bi-plus me-1"></i>Add Language</button>
                    </div>
                    <div id="languageList">
                        <?php foreach ($resumeData['languages'] as $lang): ?>
                        <div class="row mb-3 lang-item" data-id="<?= $lang['id'] ?>">
                            <div class="col-md-4"><input type="text" class="form-control lang-name" value="<?= htmlspecialchars($lang['name']) ?>" placeholder="Language"></div>
                            <div class="col-md-4">
                                <select class="form-select lang-proficiency">
                                    <option value="beginner" <?= $lang['proficiency']==='beginner'?'selected':'' ?>>Beginner</option>
                                    <option value="intermediate" <?= $lang['proficiency']==='intermediate'?'selected':'' ?>>Intermediate</option>
                                    <option value="advanced" <?= $lang['proficiency']==='advanced'?'selected':'' ?>>Advanced</option>
                                    <option value="native" <?= $lang['proficiency']==='native'?'selected':'' ?>>Native</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex gap-2">
                                <button class="btn btn-sm btn-success" onclick="saveLanguage(<?= $lang['id'] ?>)"><i class="bi bi-check"></i></button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteLanguage(<?= $lang['id'] ?>)"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="certifications">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Certifications</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addCertification()"><i class="bi bi-plus me-1"></i>Add Certification</button>
                    </div>
                    <div id="certificationList">
                        <?php foreach ($resumeData['certifications'] as $cert): ?>
                        <div class="card mb-3 cert-card" data-id="<?= $cert['id'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6><?= htmlspecialchars($cert['name']) ?></h6>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteCertification(<?= $cert['id'] ?>)"><i class="bi bi-trash"></i></button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm cert-name" value="<?= htmlspecialchars($cert['name']) ?>" placeholder="Name"></div>
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm cert-issuer" value="<?= htmlspecialchars($cert['issuer'] ?? '') ?>" placeholder="Issuer"></div>
                                    <div class="col-md-4"><input type="date" class="form-control form-control-sm cert-date" value="<?= $cert['date'] ?>"></div>
                                    <div class="col-12"><textarea class="form-control form-control-sm cert-desc" rows="2" placeholder="Description"><?= htmlspecialchars($cert['description'] ?? '') ?></textarea></div>
                                </div>
                                <button class="btn btn-sm btn-success mt-2" onclick="saveCertification(<?= $cert['id'] ?>, this)"><i class="bi bi-check"></i> Save</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="projects">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Projects</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addProject()"><i class="bi bi-plus me-1"></i>Add Project</button>
                    </div>
                    <div id="projectList">
                        <?php foreach ($resumeData['projects'] as $proj): ?>
                        <div class="card mb-3 proj-card" data-id="<?= $proj['id'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6><?= htmlspecialchars($proj['name']) ?></h6>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteProject(<?= $proj['id'] ?>)"><i class="bi bi-trash"></i></button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm proj-name" value="<?= htmlspecialchars($proj['name']) ?>" placeholder="Project Name"></div>
                                    <div class="col-md-6"><input type="url" class="form-control form-control-sm proj-url" value="<?= htmlspecialchars($proj['url'] ?? '') ?>" placeholder="URL"></div>
                                    <div class="col-md-3"><input type="date" class="form-control form-control-sm proj-start" value="<?= $proj['start_date'] ?>"></div>
                                    <div class="col-md-3"><input type="date" class="form-control form-control-sm proj-end" value="<?= $proj['end_date'] ?>"></div>
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm proj-tech" value="<?= htmlspecialchars($proj['technologies'] ?? '') ?>" placeholder="Technologies (comma separated)"></div>
                                    <div class="col-12"><textarea class="form-control form-control-sm proj-desc" rows="3" placeholder="Description"><?= htmlspecialchars($proj['description'] ?? '') ?></textarea></div>
                                </div>
                                <button class="btn btn-sm btn-success mt-2" onclick="saveProject(<?= $proj['id'] ?>, this)"><i class="bi bi-check"></i> Save</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="awards">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Awards</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addAward()"><i class="bi bi-plus me-1"></i>Add Award</button>
                    </div>
                    <div id="awardList">
                        <?php foreach ($resumeData['awards'] as $aw): ?>
                        <div class="card mb-3 award-card" data-id="<?= $aw['id'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6><?= htmlspecialchars($aw['name']) ?></h6>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteAward(<?= $aw['id'] ?>)"><i class="bi bi-trash"></i></button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm award-name" value="<?= htmlspecialchars($aw['name']) ?>" placeholder="Award Name"></div>
                                    <div class="col-md-4"><input type="text" class="form-control form-control-sm award-issuer" value="<?= htmlspecialchars($aw['issuer'] ?? '') ?>" placeholder="Issuer"></div>
                                    <div class="col-md-2"><input type="date" class="form-control form-control-sm award-date" value="<?= $aw['date'] ?>"></div>
                                    <div class="col-12"><textarea class="form-control form-control-sm award-desc" rows="2" placeholder="Description"><?= htmlspecialchars($aw['description'] ?? '') ?></textarea></div>
                                </div>
                                <button class="btn btn-sm btn-success mt-2" onclick="saveAward(<?= $aw['id'] ?>, this)"><i class="bi bi-check"></i> Save</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="references">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">References</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addReference()"><i class="bi bi-plus me-1"></i>Add Reference</button>
                    </div>
                    <div id="referenceList">
                        <?php foreach ($resumeData['references'] as $ref): ?>
                        <div class="card mb-3 ref-card" data-id="<?= $ref['id'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6><?= htmlspecialchars($ref['name']) ?></h6>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteReference(<?= $ref['id'] ?>)"><i class="bi bi-trash"></i></button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm ref-name" value="<?= htmlspecialchars($ref['name']) ?>" placeholder="Name"></div>
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm ref-company" value="<?= htmlspecialchars($ref['company'] ?? '') ?>" placeholder="Company"></div>
                                    <div class="col-md-4"><input type="text" class="form-control form-control-sm ref-position" value="<?= htmlspecialchars($ref['position'] ?? '') ?>" placeholder="Position"></div>
                                    <div class="col-md-4"><input type="email" class="form-control form-control-sm ref-email" value="<?= htmlspecialchars($ref['email'] ?? '') ?>" placeholder="Email"></div>
                                    <div class="col-md-4"><input type="text" class="form-control form-control-sm ref-phone" value="<?= htmlspecialchars($ref['phone'] ?? '') ?>" placeholder="Phone"></div>
                                </div>
                                <button class="btn btn-sm btn-success mt-2" onclick="saveReference(<?= $ref['id'] ?>, this)"><i class="bi bi-check"></i> Save</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="interests">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Interests & Hobbies</h4>
                        <button type="button" class="btn btn-primary btn-sm" onclick="addInterest()"><i class="bi bi-plus me-1"></i>Add Interest</button>
                    </div>
                    <div id="interestList" class="d-flex flex-wrap gap-2">
                        <?php foreach ($resumeData['interests'] as $int): ?>
                        <span class="badge bg-light text-dark p-2 interest-item" data-id="<?= $int['id'] ?>">
                            <?= htmlspecialchars($int['name']) ?>
                            <input type="text" class="form-control form-control-sm d-inline-block w-auto interest-name ms-1" value="<?= htmlspecialchars($int['name']) ?>" style="max-width:120px">
                            <button class="btn btn-sm btn-success py-0 px-1" onclick="saveInterest(<?= $int['id'] ?>, this)"><i class="bi bi-check"></i></button>
                            <button class="btn btn-sm btn-outline-danger py-0 px-1" onclick="deleteInterest(<?= $int['id'] ?>)"><i class="bi bi-x"></i></button>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tab-pane fade" id="settings">
                    <h4 class="mb-4">Template Settings</h4>
                    <form id="settingsForm">
                        <?= CSRF::hiddenField() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Template</label>
                                <select name="template" class="form-select">
                                    <?php foreach ($templates as $key => $label): ?>
                                    <option value="<?= $key ?>" <?= $resume['template']===$key?'selected':'' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Font Family</label>
                                <select name="font_family" class="form-select">
                                    <?php foreach ($fonts as $font): ?>
                                    <option value="<?= $font ?>" <?= $resume['font_family']===$font?'selected':'' ?>><?= $font ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Primary Color</label>
                                <input type="color" name="primary_color" class="form-control form-control-color" value="<?= $resume['primary_color'] ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Accent Color</label>
                                <input type="color" name="accent_color" class="form-control form-control-color" value="<?= $resume['accent_color'] ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Font Size</label>
                                <select name="font_size" class="form-select">
                                    <?php foreach (['10pt','11pt','12pt','13pt','14pt'] as $fs): ?>
                                    <option value="<?= $fs ?>" <?= $resume['font_size']===$fs?'selected':'' ?>><?= $fs ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Margins</label>
                                <select name="margins" class="form-select">
                                    <?php foreach (['10mm'=>'Small','15mm'=>'Medium','20mm'=>'Large','25mm'=>'Extra Large'] as $val=>$label): ?>
                                    <option value="<?= $val ?>" <?= $resume['margins']===$val?'selected':'' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Line Spacing</label>
                                <select name="spacing" class="form-select">
                                    <?php foreach (['1.0','1.15','1.25','1.5','1.75','2.0'] as $sp): ?>
                                    <option value="<?= $sp ?>" <?= $resume['spacing']===$sp?'selected':'' ?>><?= $sp ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Header Style</label>
                                <select name="header_style" class="form-select">
                                    <option value="classic" <?= $resume['header_style']==='classic'?'selected':'' ?>>Classic</option>
                                    <option value="centered" <?= $resume['header_style']==='centered'?'selected':'' ?>>Centered</option>
                                    <option value="modern" <?= $resume['header_style']==='modern'?'selected':'' ?>>Modern</option>
                                    <option value="minimal" <?= $resume['header_style']==='minimal'?'selected':'' ?>>Minimal</option>
                                </select>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="saveSettings()"><i class="bi bi-check me-2"></i>Save Settings</button>
                    </form>

                    <hr>
                    <h5 class="mb-3">Section Order (Drag & Drop)</h5>
                    <ul id="sectionOrderList" class="list-group mb-3">
                        <?php 
                        $order = $resumeData['section_order'] ?? getDefaultSectionOrder();
                        foreach ($order as $sec): 
                            if (!isset($sectionLabels[$sec])) continue;
                            $isHidden = in_array($sec, $hiddenSections);
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center section-sort-item" data-section="<?= $sec ?>">
                            <span><i class="bi bi-grip-vertical me-2 text-muted"></i><?= $sectionLabels[$sec] ?></span>
                            <div class="form-check form-switch">
                                <input class="form-check-input section-toggle" type="checkbox" <?= !$isHidden ? 'checked' : '' ?> data-section="<?= $sec ?>">
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="saveSectionOrder()"><i class="bi bi-save me-1"></i>Save Order</button>
                </div>
            </div>
        </div>

        <div class="editor-preview">
            <div class="preview-toolbar d-flex justify-content-between align-items-center p-2 bg-light border-bottom">
                <span class="small text-muted">Live Preview</span>
                <div class="d-flex gap-2">
                    <select id="zoomControl" class="form-select form-select-sm" style="width:auto">
                        <option value="0.5">50%</option>
                        <option value="0.75">75%</option>
                        <option value="1" selected>100%</option>
                        <option value="1.25">125%</option>
                        <option value="1.5">150%</option>
                    </select>
                </div>
            </div>
            <div class="preview-container" id="previewContainer">
                <div class="preview-scale" id="previewScale">
                    <div id="resumePreview">
                        <?php 
                        $templateFile = __DIR__ . '/templates/' . $resume['template'] . '.php';
                        if (file_exists($templateFile)) {
                            include $templateFile;
                        } else {
                            include __DIR__ . '/templates/modern.php';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <script>
    const RESUME_ID = <?= $resumeId ?>;
    const CSRF_TOKEN = '<?= CSRF::getToken() ?>';

    function api(action, data, callback) {
        data = data || {};
        data.editor_action = action;
        data.csrf_token = CSRF_TOKEN;
        const formData = new FormData();
        Object.keys(data).forEach(k => formData.append(k, data[k]));
        
        fetch('editor.php?id=<?= $resumeId ?>', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(d => {
            if (d.error) { alert(d.error); return; }
            if (callback) callback(d);
            showToast('Saved successfully');
            refreshPreview();
        })
        .catch(e => alert('Error: ' + e.message));
    }

    function showToast(msg) {
        let t = document.createElement('div');
        t.className = 'toast-notification';
        t.textContent = msg;
        document.body.appendChild(t);
        setTimeout(() => t.remove(), 2000);
    }

    function editTitle() {
        const el = document.getElementById('editorTitle');
        const current = el.textContent;
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control form-control-sm d-inline-block';
        input.style.width = 'auto';
        input.value = current;
        el.replaceWith(input);
        input.focus();
        input.addEventListener('blur', () => {
            api('save_title', { title: input.value }, () => {
                const span = document.createElement('span');
                span.id = 'editorTitle';
                span.className = 'text-white fw-bold';
                span.textContent = input.value;
                input.replaceWith(span);
            });
        });
        input.addEventListener('keydown', (e) => { if (e.key === 'Enter') input.blur(); });
    }

    function savePersonal() {
        const f = document.getElementById('personalForm');
        const s = document.getElementById('summaryForm');
        const data = {
            full_name: f.querySelector('[name=full_name]').value,
            date_of_birth: f.querySelector('[name=date_of_birth]').value,
            job_title: f.querySelector('[name=job_title]').value,
            email: f.querySelector('[name=email]').value,
            phone: f.querySelector('[name=phone]').value,
            address: f.querySelector('[name=address]').value,
            website: f.querySelector('[name=website]').value,
            linkedin: f.querySelector('[name=linkedin]').value,
            github: f.querySelector('[name=github]').value,
            portfolio: f.querySelector('[name=portfolio]').value,
            summary: s.querySelector('[name=summary]').value
        };
        api('save_personal', data);
    }

    // Photo upload
    document.getElementById('photoInput')?.addEventListener('change', function() {
        const fd = new FormData();
        fd.append('editor_action', 'save_photo');
        fd.append('csrf_token', CSRF_TOKEN);
        fd.append('photo', this.files[0]);
        fetch('editor.php?id=<?= $resumeId ?>', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(d => {
            if (d.url) {
                let p = document.getElementById('photoPreview');
                if (!p) {
                    p = document.createElement('img');
                    p.className = 'photo-preview';
                    p.id = 'photoPreview';
                    document.querySelector('#personal .mt-2')?.remove();
                    this.parentElement.appendChild(p);
                }
                p.src = d.url;
                showToast('Photo uploaded');
                refreshPreview();
            }
        });
    });

    function removePhoto() {
        api('remove_photo', {}, () => {
            document.getElementById('photoPreview')?.remove();
            refreshPreview();
        });
    }

    // Experience
    function addExperience() {
        const list = document.getElementById('experienceList');
        const div = document.createElement('div');
        div.className = 'card mb-3 exp-card';
        div.dataset.id = '0';
        div.innerHTML = `<div class="card-body">
            <div class="d-flex justify-content-between"><h6>New Experience</h6><button class="btn btn-sm btn-outline-danger" onclick="this.closest('.exp-card').remove()"><i class="bi bi-trash"></i></button></div>
            <div class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control form-control-sm exp-company" placeholder="Company"></div>
                <div class="col-md-6"><input type="text" class="form-control form-control-sm exp-position" placeholder="Position"></div>
                <div class="col-md-3"><input type="date" class="form-control form-control-sm exp-start"></div>
                <div class="col-md-3"><input type="date" class="form-control form-control-sm exp-end"></div>
                <div class="col-md-3"><div class="form-check"><input type="checkbox" class="form-check-input exp-current"><label class="form-check-label">Current</label></div></div>
                <div class="col-12"><textarea class="form-control form-control-sm exp-desc" rows="3" placeholder="Description"></textarea></div>
            </div>
            <button class="btn btn-sm btn-success mt-2" onclick="saveExperience(0, this)"><i class="bi bi-check"></i> Save</button>
        </div>`;
        list.appendChild(div);
    }

    function saveExperience(id, btn) {
        const card = id ? document.querySelector(`.exp-card[data-id="${id}"]`) : btn.closest('.exp-card');
        const data = {
            id: id,
            company: card.querySelector('.exp-company').value,
            position: card.querySelector('.exp-position').value,
            start_date: card.querySelector('.exp-start').value,
            end_date: card.querySelector('.exp-end').value,
            is_current: card.querySelector('.exp-current')?.checked ? '1' : '0',
            description: card.querySelector('.exp-desc').value,
            sort_order: 0
        };
        api('save_experience', data, (d) => { if (d.id && id === 0) card.dataset.id = d.id; });
    }

    function deleteExperience(id) {
        if (!confirm('Delete this experience?')) return;
        api('delete_experience', { id }, () => document.querySelector(`.exp-card[data-id="${id}"]`)?.remove());
    }

    // Education
    function addEducation() {
        const list = document.getElementById('educationList');
        const div = document.createElement('div');
        div.className = 'card mb-3 edu-card';
        div.dataset.id = '0';
        div.innerHTML = `<div class="card-body">
            <div class="d-flex justify-content-between"><h6>New Education</h6><button class="btn btn-sm btn-outline-danger" onclick="this.closest('.edu-card').remove()"><i class="bi bi-trash"></i></button></div>
            <div class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control form-control-sm edu-institution" placeholder="Institution"></div>
                <div class="col-md-6"><input type="text" class="form-control form-control-sm edu-degree" placeholder="Degree"></div>
                <div class="col-md-6"><input type="text" class="form-control form-control-sm edu-field" placeholder="Field of Study"></div>
                <div class="col-md-3"><input type="date" class="form-control form-control-sm edu-start"></div>
                <div class="col-md-3"><input type="date" class="form-control form-control-sm edu-end"></div>
                <div class="col-12"><textarea class="form-control form-control-sm edu-desc" rows="2" placeholder="Description"></textarea></div>
            </div>
            <button class="btn btn-sm btn-success mt-2" onclick="saveEducation(0, this)"><i class="bi bi-check"></i> Save</button>
        </div>`;
        list.appendChild(div);
    }

    function saveEducation(id, btn) {
        const card = id ? document.querySelector(`.edu-card[data-id="${id}"]`) : btn.closest('.edu-card');
        api('save_education', {
            id, institution: card.querySelector('.edu-institution').value,
            degree: card.querySelector('.edu-degree').value,
            field_of_study: card.querySelector('.edu-field').value,
            start_date: card.querySelector('.edu-start').value,
            end_date: card.querySelector('.edu-end').value,
            description: card.querySelector('.edu-desc').value,
            sort_order: 0
        }, (d) => { if (d.id && id === 0) card.dataset.id = d.id; });
    }

    function deleteEducation(id) {
        if (!confirm('Delete this education?')) return;
        api('delete_education', { id }, () => document.querySelector(`.edu-card[data-id="${id}"]`)?.remove());
    }

    // Skills
    function addSkill() {
        const activeTab = document.querySelector('#skillTabs .active');
        const isTech = activeTab?.getAttribute('href') === '#techSkills';
        const list = document.getElementById(isTech ? 'techSkillList' : 'softSkillList');
        const div = document.createElement('div');
        div.className = 'col-md-6 mb-3 skill-item';
        div.dataset.id = '0';
        div.innerHTML = `<div class="d-flex gap-2 align-items-center">
            <input type="text" class="form-control form-control-sm skill-name" placeholder="Skill">
            <input type="range" class="form-range w-25 skill-level" min="0" max="100" value="50">
            <span class="skill-val badge ${isTech?'bg-primary':'bg-success'}">50%</span>
            <button class="btn btn-sm btn-success" onclick="saveSkill(0, '${isTech?'technical':'soft'}', this)"><i class="bi bi-check"></i></button>
        </div>`;
        list.appendChild(div);
        div.querySelector('.skill-level').addEventListener('input', function() {
            this.nextElementSibling.textContent = this.value + '%';
        });
    }

    function saveSkill(id, category, btn) {
        const item = id ? document.querySelector(`.skill-item[data-id="${id}"]`) : btn.closest('.skill-item');
        api('save_skill', {
            id, name: item.querySelector('.skill-name').value,
            level: item.querySelector('.skill-level').value,
            category, sort_order: 0
        }, (d) => { if (d.id && id === 0) item.dataset.id = d.id; });
    }

    function deleteSkill(id) {
        if (!confirm('Delete this skill?')) return;
        api('delete_skill', { id }, () => document.querySelector(`.skill-item[data-id="${id}"]`)?.remove());
    }

    // Languages
    function addLanguage() {
        const list = document.getElementById('languageList');
        const div = document.createElement('div');
        div.className = 'row mb-3 lang-item';
        div.dataset.id = '0';
        div.innerHTML = `<div class="col-md-4"><input type="text" class="form-control lang-name" placeholder="Language"></div>
        <div class="col-md-4"><select class="form-select lang-proficiency">
            <option value="beginner">Beginner</option><option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option><option value="native">Native</option>
        </select></div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-sm btn-success" onclick="saveLanguage(0, this)"><i class="bi bi-check"></i></button>
            <button class="btn btn-sm btn-outline-danger" onclick="this.closest('.lang-item').remove()"><i class="bi bi-trash"></i></button>
        </div>`;
        list.appendChild(div);
    }

    function saveLanguage(id, btn) {
        const item = id ? document.querySelector(`.lang-item[data-id="${id}"]`) : btn.closest('.lang-item');
        api('save_language', {
            id, name: item.querySelector('.lang-name').value,
            proficiency: item.querySelector('.lang-proficiency').value, sort_order: 0
        }, (d) => { if (d.id && id === 0) item.dataset.id = d.id; });
    }

    function deleteLanguage(id) {
        if (!confirm('Delete this language?')) return;
        api('delete_language', { id }, () => document.querySelector(`.lang-item[data-id="${id}"]`)?.remove());
    }

    // Certifications
    function addCertification() {
        const list = document.getElementById('certificationList');
        const div = document.createElement('div');
        div.className = 'card mb-3 cert-card'; div.dataset.id = '0';
        div.innerHTML = `<div class="card-body">
            <div class="d-flex justify-content-between"><h6>New Certification</h6><button class="btn btn-sm btn-outline-danger" onclick="this.closest('.cert-card').remove()"><i class="bi bi-trash"></i></button></div>
            <div class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control form-control-sm cert-name" placeholder="Name"></div>
                <div class="col-md-6"><input type="text" class="form-control form-control-sm cert-issuer" placeholder="Issuer"></div>
                <div class="col-md-4"><input type="date" class="form-control form-control-sm cert-date"></div>
                <div class="col-12"><textarea class="form-control form-control-sm cert-desc" rows="2" placeholder="Description"></textarea></div>
            </div>
            <button class="btn btn-sm btn-success mt-2" onclick="saveCertification(0, this)"><i class="bi bi-check"></i> Save</button>
        </div>`;
        list.appendChild(div);
    }

    function saveCertification(id, btn) {
        const card = id ? document.querySelector(`.cert-card[data-id="${id}"]`) : btn.closest('.cert-card');
        api('save_certification', {
            id, name: card.querySelector('.cert-name').value,
            issuer: card.querySelector('.cert-issuer').value,
            date: card.querySelector('.cert-date').value,
            description: card.querySelector('.cert-desc').value, sort_order: 0
        }, (d) => { if (d.id && id === 0) card.dataset.id = d.id; });
    }

    function deleteCertification(id) {
        if (!confirm('Delete?')) return;
        api('delete_certification', { id }, () => document.querySelector(`.cert-card[data-id="${id}"]`)?.remove());
    }

    // Projects
    function addProject() {
        const list = document.getElementById('projectList');
        const div = document.createElement('div'); div.className = 'card mb-3 proj-card'; div.dataset.id = '0';
        div.innerHTML = `<div class="card-body">
            <div class="d-flex justify-content-between"><h6>New Project</h6><button class="btn btn-sm btn-outline-danger" onclick="this.closest('.proj-card').remove()"><i class="bi bi-trash"></i></button></div>
            <div class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control form-control-sm proj-name" placeholder="Project Name"></div>
                <div class="col-md-6"><input type="url" class="form-control form-control-sm proj-url" placeholder="URL"></div>
                <div class="col-md-3"><input type="date" class="form-control form-control-sm proj-start"></div>
                <div class="col-md-3"><input type="date" class="form-control form-control-sm proj-end"></div>
                <div class="col-md-6"><input type="text" class="form-control form-control-sm proj-tech" placeholder="Technologies"></div>
                <div class="col-12"><textarea class="form-control form-control-sm proj-desc" rows="3" placeholder="Description"></textarea></div>
            </div>
            <button class="btn btn-sm btn-success mt-2" onclick="saveProject(0, this)"><i class="bi bi-check"></i> Save</button>
        </div>`;
        list.appendChild(div);
    }

    function saveProject(id, btn) {
        const card = id ? document.querySelector(`.proj-card[data-id="${id}"]`) : btn.closest('.proj-card');
        api('save_project', {
            id, name: card.querySelector('.proj-name').value,
            description: card.querySelector('.proj-desc').value,
            url: card.querySelector('.proj-url').value,
            start_date: card.querySelector('.proj-start').value,
            end_date: card.querySelector('.proj-end').value,
            technologies: card.querySelector('.proj-tech').value, sort_order: 0
        }, (d) => { if (d.id && id === 0) card.dataset.id = d.id; });
    }

    function deleteProject(id) {
        if (!confirm('Delete?')) return;
        api('delete_project', { id }, () => document.querySelector(`.proj-card[data-id="${id}"]`)?.remove());
    }

    // Awards
    function addAward() {
        const list = document.getElementById('awardList');
        const div = document.createElement('div'); div.className = 'card mb-3 award-card'; div.dataset.id = '0';
        div.innerHTML = `<div class="card-body">
            <div class="d-flex justify-content-between"><h6>New Award</h6><button class="btn btn-sm btn-outline-danger" onclick="this.closest('.award-card').remove()"><i class="bi bi-trash"></i></button></div>
            <div class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control form-control-sm award-name" placeholder="Award Name"></div>
                <div class="col-md-4"><input type="text" class="form-control form-control-sm award-issuer" placeholder="Issuer"></div>
                <div class="col-md-2"><input type="date" class="form-control form-control-sm award-date"></div>
                <div class="col-12"><textarea class="form-control form-control-sm award-desc" rows="2" placeholder="Description"></textarea></div>
            </div>
            <button class="btn btn-sm btn-success mt-2" onclick="saveAward(0, this)"><i class="bi bi-check"></i> Save</button>
        </div>`;
        list.appendChild(div);
    }

    function saveAward(id, btn) {
        const card = id ? document.querySelector(`.award-card[data-id="${id}"]`) : btn.closest('.award-card');
        api('save_award', {
            id, name: card.querySelector('.award-name').value,
            issuer: card.querySelector('.award-issuer').value,
            date: card.querySelector('.award-date').value,
            description: card.querySelector('.award-desc').value, sort_order: 0
        }, (d) => { if (d.id && id === 0) card.dataset.id = d.id; });
    }

    function deleteAward(id) {
        if (!confirm('Delete?')) return;
        api('delete_award', { id }, () => document.querySelector(`.award-card[data-id="${id}"]`)?.remove());
    }

    // References
    function addReference() {
        const list = document.getElementById('referenceList');
        const div = document.createElement('div'); div.className = 'card mb-3 ref-card'; div.dataset.id = '0';
        div.innerHTML = `<div class="card-body">
            <div class="d-flex justify-content-between"><h6>New Reference</h6><button class="btn btn-sm btn-outline-danger" onclick="this.closest('.ref-card').remove()"><i class="bi bi-trash"></i></button></div>
            <div class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control form-control-sm ref-name" placeholder="Name"></div>
                <div class="col-md-6"><input type="text" class="form-control form-control-sm ref-company" placeholder="Company"></div>
                <div class="col-md-4"><input type="text" class="form-control form-control-sm ref-position" placeholder="Position"></div>
                <div class="col-md-4"><input type="email" class="form-control form-control-sm ref-email" placeholder="Email"></div>
                <div class="col-md-4"><input type="text" class="form-control form-control-sm ref-phone" placeholder="Phone"></div>
            </div>
            <button class="btn btn-sm btn-success mt-2" onclick="saveReference(0, this)"><i class="bi bi-check"></i> Save</button>
        </div>`;
        list.appendChild(div);
    }

    function saveReference(id, btn) {
        const card = id ? document.querySelector(`.ref-card[data-id="${id}"]`) : btn.closest('.ref-card');
        api('save_reference', {
            id, name: card.querySelector('.ref-name').value,
            company: card.querySelector('.ref-company').value,
            position: card.querySelector('.ref-position').value,
            email: card.querySelector('.ref-email').value,
            phone: card.querySelector('.ref-phone').value, sort_order: 0
        }, (d) => { if (d.id && id === 0) card.dataset.id = d.id; });
    }

    function deleteReference(id) {
        if (!confirm('Delete?')) return;
        api('delete_reference', { id }, () => document.querySelector(`.ref-card[data-id="${id}"]`)?.remove());
    }

    // Interests
    function addInterest() {
        const list = document.getElementById('interestList');
        const span = document.createElement('span');
        span.className = 'badge bg-light text-dark p-2 interest-item';
        span.dataset.id = '0';
        span.innerHTML = `<input type="text" class="form-control form-control-sm d-inline-block w-auto interest-name" placeholder="Interest" style="max-width:120px">
            <button class="btn btn-sm btn-success py-0 px-1" onclick="saveInterest(0, this)"><i class="bi bi-check"></i></button>
            <button class="btn btn-sm btn-outline-danger py-0 px-1" onclick="this.closest('.interest-item').remove()"><i class="bi bi-x"></i></button>`;
        list.appendChild(span);
    }

    function saveInterest(id, btn) {
        const item = id ? document.querySelector(`.interest-item[data-id="${id}"]`) : btn.closest('.interest-item');
        api('save_interest', {
            id, name: item.querySelector('.interest-name').value, sort_order: 0
        }, (d) => { if (d.id && id === 0) item.dataset.id = d.id; });
    }

    function deleteInterest(id) {
        if (!confirm('Delete?')) return;
        api('delete_interest', { id }, () => document.querySelector(`.interest-item[data-id="${id}"]`)?.remove());
    }

    // Settings
    function saveSettings() {
        const f = document.getElementById('settingsForm');
        api('save_settings', {
            template: f.querySelector('[name=template]').value,
            primary_color: f.querySelector('[name=primary_color]').value,
            accent_color: f.querySelector('[name=accent_color]').value,
            font_family: f.querySelector('[name=font_family]').value,
            font_size: f.querySelector('[name=font_size]').value,
            margins: f.querySelector('[name=margins]').value,
            spacing: f.querySelector('[name=spacing]').value,
            header_style: f.querySelector('[name=header_style]').value
        });
    }

    // Section order drag & drop
    new Sortable(document.getElementById('sectionOrderList'), {
        handle: '.bi-grip-vertical',
        animation: 150
    });

    document.querySelectorAll('.section-toggle').forEach(el => {
        el.addEventListener('change', function() {
            api('toggle_section', {
                section: this.dataset.section,
                hidden: !this.checked ? 'true' : 'false'
            });
        });
    });

    function saveSectionOrder() {
        const items = document.querySelectorAll('.section-sort-item');
        const order = Array.from(items).map(el => el.dataset.section);
        api('save_section_order', { section_order: JSON.stringify(order) });
    }

    // Live preview refresh
    function refreshPreview() {
        const container = document.getElementById('resumePreview');
        fetch('preview.php?id=<?= $resumeId ?>&ajax=1')
            .then(r => r.text())
            .then(html => { container.innerHTML = html; })
            .catch(() => {});
    }

    // Zoom control
    document.getElementById('zoomControl').addEventListener('change', function() {
        document.getElementById('previewScale').style.transform = `scale(${this.value})`;
    });

    // Auto-save on interval
    setInterval(() => {
        const active = document.querySelector('.tab-pane.active');
        if (active) {
            const id = active.id;
            if (id === 'personal' || id === 'summary') savePersonal();
        }
    }, 30000);

    // Skill level slider live update
    document.querySelectorAll('.skill-level').forEach(el => {
        el.addEventListener('input', function() {
            this.nextElementSibling.textContent = this.value + '%';
        });
    });

    // AI Assistant
    function aiImprove(field) {
        const btn = event.target.closest('button');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        
        setTimeout(() => {
            const suggestions = {
                summary: `Results-driven professional with proven expertise in delivering innovative solutions. Adept at leading cross-functional teams and driving strategic initiatives that achieve measurable business outcomes. Committed to continuous improvement and leveraging emerging technologies to solve complex challenges.`
            };
            const textarea = document.querySelector('#summaryForm textarea');
            if (textarea && suggestions[field]) {
                textarea.value = suggestions[field];
                savePersonal();
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-robot me-1"></i>Improve with AI';
            showToast('AI suggestion applied!');
        }, 1000);
    }

    function aiSuggestSkills() {
        const suggestions = ['JavaScript', 'Python', 'PHP', 'SQL', 'Project Management', 'Communication', 'Leadership', 'Problem Solving', 'Teamwork', 'Critical Thinking'];
        const techList = document.getElementById('techSkillList');
        const softList = document.getElementById('softSkillList');
        let sortOrder = document.querySelectorAll('.skill-item').length;

        suggestions.forEach((skill, i) => {
            if (document.querySelector(`.skill-name[value="${skill}"]`) || 
                document.querySelector(`.skill-item input[value="${skill}"]`)) return;
            
            const isTech = i < 5;
            const list = isTech ? techList : softList;
            const div = document.createElement('div');
            div.className = 'col-md-6 mb-3 skill-item';
            div.dataset.id = '0';
            div.innerHTML = `<div class="d-flex gap-2 align-items-center">
                <input type="text" class="form-control form-control-sm skill-name" value="${skill}">
                <input type="range" class="form-range w-25 skill-level" min="0" max="100" value="75">
                <span class="skill-val badge ${isTech?'bg-primary':'bg-success'}">75%</span>
                <button class="btn btn-sm btn-success" onclick="saveSkill(0, '${isTech?'technical':'soft'}', this)"><i class="bi bi-check"></i></button>
            </div>`;
            list.appendChild(div);
            div.querySelector('.skill-level').addEventListener('input', function() {
                this.nextElementSibling.textContent = this.value + '%';
            });
        });
        showToast('Skills suggested! Save each one.');
    }
    </script>
</body>
</html>
