<?php
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validateUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', $time);
}

function formatDate($date, $format = 'M Y') {
    if (!$date) return 'Present';
    return date($format, strtotime($date));
}

function getResumeData($db, $resumeId) {
    $resume = $db->fetch("SELECT * FROM resumes WHERE id = ?", [$resumeId]);
    if (!$resume) return null;

    $resume['personal_info'] = $db->fetch("SELECT * FROM personal_info WHERE resume_id = ?", [$resumeId]) ?: [];
    $resume['experiences'] = $db->fetchAll("SELECT * FROM experiences WHERE resume_id = ? ORDER BY sort_order ASC, start_date DESC", [$resumeId]);
    $resume['education'] = $db->fetchAll("SELECT * FROM education WHERE resume_id = ? ORDER BY sort_order ASC, end_date DESC", [$resumeId]);
    $resume['skills'] = $db->fetchAll("SELECT * FROM skills WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);
    $resume['languages'] = $db->fetchAll("SELECT * FROM languages WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);
    $resume['certifications'] = $db->fetchAll("SELECT * FROM certifications WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);
    $resume['projects'] = $db->fetchAll("SELECT * FROM projects WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);
    $resume['references'] = $db->fetchAll("SELECT * FROM resume_references WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);
    $resume['awards'] = $db->fetchAll("SELECT * FROM awards WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);
    $resume['interests'] = $db->fetchAll("SELECT * FROM interests WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);
    $resume['social_media'] = $db->fetchAll("SELECT * FROM social_media WHERE resume_id = ? ORDER BY sort_order ASC", [$resumeId]);

    if ($resume['section_order']) {
        $resume['section_order'] = json_decode($resume['section_order'], true);
    }
    if ($resume['show_sections']) {
        $resume['show_sections'] = json_decode($resume['show_sections'], true);
    }

    $resume['template_settings'] = [];
    try {
        $settings = $db->fetchAll("SELECT * FROM template_settings WHERE resume_id = ?", [$resumeId]);
        foreach ($settings as $setting) {
            $resume['template_settings'][$setting['setting_key']] = $setting['setting_value'];
        }
    } catch (Exception $e) {
        $resume['template_settings'] = [];
    }

    return $resume;
}

function getDefaultSectionOrder() {
    return [
        'personal', 'summary', 'experience', 'education', 'skills',
        'certifications', 'projects', 'languages', 'awards', 'references', 'interests'
    ];
}

function getTemplateList() {
    return [
        'modern' => 'Modern',
        'minimal' => 'Minimal',
        'ats' => 'ATS Friendly',
        'corporate' => 'Corporate',
        'creative' => 'Creative',
        'elegant' => 'Elegant',
        'dark' => 'Dark',
        'two-column' => 'Two Column',
        'single-column' => 'Single Column',
        'student' => 'Student'
    ];
}
