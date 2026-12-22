<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$auth->requireLogin();

$db = Database::getInstance();
$userId = $auth->currentUserId();
$resumeId = (int)($_GET['id'] ?? 0);

$resume = $db->fetch("SELECT * FROM resumes WHERE id = ? AND user_id = ? AND is_deleted = 0", [$resumeId, $userId]);
if (!$resume) {
    if (isset($_GET['ajax'])) { jsonResponse(['error' => 'Not found'], 404); }
    header('Location: dashboard.php');
    exit;
}

$resumeData = getResumeData($db, $resumeId);

// AJAX request for live preview refresh
if (isset($_GET['ajax'])) {
    header('Content-Type: text/html; charset=utf-8');
    $templateFile = __DIR__ . '/templates/' . $resume['template'] . '.php';
    if (file_exists($templateFile)) {
        include $templateFile;
    } else {
        include __DIR__ . '/templates/modern.php';
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview - <?= htmlspecialchars($resume['title']) ?> - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/editor.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .preview-page { display: flex; flex-direction: column; align-items: center; padding: 20px; }
        .preview-toolbar { position: sticky; top: 0; z-index: 1000; background: #fff; border-radius: 12px; padding: 15px 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; width: 100%; max-width: 900px; }
        .preview-frame { background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.15); width: 210mm; min-height: 297mm; margin: 0 auto; overflow: hidden; }
        .preview-frame.loading { opacity: 0.5; }
        .zoom-controls { display: flex; align-items: center; gap: 8px; }
        .ats-score { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 20px; font-size: 0.85em; font-weight: 600; }
        @media print {
            body { background: #fff; }
            .preview-toolbar { display: none !important; }
            .preview-frame { box-shadow: none; width: 100%; }
            .preview-page { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="preview-page">
        <div class="preview-toolbar">
            <a href="editor.php?id=<?= $resumeId ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
            <span class="fw-bold flex-grow-1"><?= htmlspecialchars($resume['title']) ?> - <?= ucfirst($resume['template']) ?> Template</span>
            <div class="zoom-controls">
                <button class="btn btn-sm btn-outline-secondary" onclick="zoomOut()"><i class="bi bi-zoom-out"></i></button>
                <span id="zoomLevel" class="small fw-bold w-25 text-center">100%</span>
                <button class="btn btn-sm btn-outline-secondary" onclick="zoomIn()"><i class="bi bi-zoom-in"></i></button>
            </div>
            <button class="btn btn-sm btn-outline-info" onclick="printResume()"><i class="bi bi-printer me-1"></i>Print</button>
            <a href="download.php?id=<?= $resumeId ?>" class="btn btn-success btn-sm"><i class="bi bi-download me-1"></i>PDF</a>
            <button class="btn btn-sm btn-outline-warning" onclick="checkATS()"><i class="bi bi-check-circle me-1"></i>ATS Score</button>
        </div>

        <div id="atsScore" class="mb-3" style="display:none"></div>

        <div id="previewWrapper" style="overflow:auto;width:100%;display:flex;justify-content:center">
            <div id="previewFrame" class="preview-frame">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
    let currentZoom = 1;
    const frame = document.getElementById('previewFrame');

    function zoomIn() { currentZoom = Math.min(currentZoom + 0.1, 2); applyZoom(); }
    function zoomOut() { currentZoom = Math.max(currentZoom - 0.1, 0.3); applyZoom(); }
    function applyZoom() {
        frame.style.transform = `scale(${currentZoom})`;
        frame.style.transformOrigin = 'top center';
        document.getElementById('zoomLevel').textContent = Math.round(currentZoom * 100) + '%';
    }

    function printResume() { window.print(); }

    function downloadPDF() {
        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Generating...';

        const element = document.getElementById('previewFrame');
        html2canvas(element, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            logging: false,
            width: element.scrollWidth,
            height: element.scrollHeight,
            windowWidth: element.scrollWidth
        }).then(canvas => {
            const imgData = canvas.toDataURL('image/jpeg', 0.95);
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');
            const pdfWidth = 210;
            const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
            pdf.addImage(imgData, 'JPEG', 0, 0, pdfWidth, pdfHeight);
            pdf.save('<?= preg_replace('/[^a-zA-Z0-9_-]/', '_', $resume['title']) ?>.pdf');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-download me-1"></i>PDF';
        }).catch(err => {
            alert('PDF generation failed. Try using the browser print (Ctrl+P) and select "Save as PDF".');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-download me-1"></i>PDF';
        });
    }

    document.querySelector('a[href="download.php"]')?.addEventListener('click', function(e) {
        e.preventDefault();
        downloadPDF();
    });

    function checkATS() {
        const scoreDiv = document.getElementById('atsScore');
        scoreDiv.style.display = 'block';

        const content = frame.textContent.toLowerCase();
        let score = 0;
        let suggestions = [];

        // Check keywords
        const sections = ['experience', 'education', 'skills', 'summary'];
        sections.forEach(s => { if (content.includes(s)) { score += 10; } else { suggestions.push('Add "' + s + '" section'); } });

        if (content.includes('@')) { score += 5; } else { suggestions.push('Add email address'); }
        if (/\d{3}[\s-]?\d{3}[\s-]?\d{4}/.test(content)) { score += 5; } else { suggestions.push('Add phone number'); }
        if (content.split(' ').length > 200) { score += 10; } else { suggestions.push('Add more content (minimum 200 words)'); }

        const bullets = (content.match(/[•\-\*]\s/g) || []).length;
        if (bullets > 5) { score += 10; } else { suggestions.push('Use bullet points for achievements'); }

        const numbers = (content.match(/\d+/g) || []).length;
        if (numbers > 5) { score += 10; } else { suggestions.push('Include quantifiable achievements (numbers, %)'); }

        const actionWords = ['achieved', 'managed', 'developed', 'created', 'implemented', 'led', 'improved', 'increased', 'reduced', 'delivered'];
        const foundActions = actionWords.filter(w => content.includes(w));
        score += Math.min(foundActions.length * 5, 20);
        if (foundActions.length < 3) suggestions.push('Use more action verbs (achieved, managed, developed, etc.)');

        if (content.length > 1500) score += 10;
        if (content.length > 3000) score += 10;

        // Check for date gaps
        const dateRegex = /\b(19|20)\d{2}\b/g;
        const years = [...new Set(content.match(dateRegex) || [])].sort();
        if (years.length > 3) score += 10;

        score = Math.min(score, 100);

        let grade = 'F';
        let color = 'danger';
        if (score >= 90) { grade = 'A+'; color = 'success'; }
        else if (score >= 80) { grade = 'A'; color = 'success'; }
        else if (score >= 70) { grade = 'B'; color = 'primary'; }
        else if (score >= 60) { grade = 'C'; color = 'warning'; }
        else if (score >= 50) { grade = 'D'; color = 'warning'; }
        else { color = 'danger'; }

        let html = `<div class="card border-0 shadow-sm"><div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="ats-score bg-${color} text-white">Score: ${score}/100 (${grade})</div>
                <span class="text-muted small">ATS Compatibility Check</span>
            </div>`;
        if (suggestions.length > 0) {
            html += `<h6 class="text-muted mb-2">Suggestions to improve:</h6><ul class="small mb-0">`;
            suggestions.forEach(s => { html += `<li>${s}</li>`; });
            html += `</ul>`;
        } else {
            html += `<p class="text-success mb-0"><i class="bi bi-check-circle me-1"></i>Your resume looks great!</p>`;
        }
        html += `</div></div>`;
        scoreDiv.innerHTML = html;
        scoreDiv.scrollIntoView({ behavior: 'smooth' });
    }
    </script>
</body>
</html>
