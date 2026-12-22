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
    header('Location: dashboard.php');
    exit;
}

$resumeData = getResumeData($db, $resumeId);

// Track download
$db->insert("INSERT INTO downloads (resume_id, user_id) VALUES (?, ?)", [$resumeId, $userId]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download PDF - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .download-card { max-width: 500px; width: 100%; }
        .resume-preview-thumb { max-width: 100%; border: 1px solid #dee2e6; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .download-options label { cursor: pointer; padding: 12px 16px; border: 2px solid #dee2e6; border-radius: 8px; transition: all 0.2s; }
        .download-options label:hover { border-color: #0d6efd; background: #f0f7ff; }
        .download-options input:checked + label { border-color: #0d6efd; background: #e7f1ff; }
    </style>
</head>
<body>
    <div class="download-card card shadow-lg border-0">
        <div class="card-body p-5 text-center">
            <i class="bi bi-file-pdf display-3 text-danger mb-3"></i>
            <h3 class="fw-bold mb-2">Download PDF</h3>
            <p class="text-muted mb-4"><?= htmlspecialchars($resume['title']) ?> - <?= ucfirst($resume['template']) ?> Template</p>

            <div class="mb-4">
                <img src="preview.php?id=<?= $resumeId ?>" alt="Preview" class="resume-preview-thumb" style="display:none">
                <div class="border rounded p-4 bg-light" id="thumbPlaceholder">
                    <i class="bi bi-file-earmark-text display-5 text-muted"></i>
                    <p class="text-muted small mt-2 mb-0">Resume Preview Available</p>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button onclick="generatePDF()" class="btn btn-danger btn-lg" id="downloadBtn">
                    <i class="bi bi-download me-2"></i>Generate & Download PDF
                </button>
                <button onclick="window.print()" class="btn btn-outline-secondary">
                    <i class="bi bi-printer me-2"></i>Print (Ctrl+P)
                </button>
                <a href="editor.php?id=<?= $resumeId ?>" class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-2"></i>Back to Editor
                </a>
                <a href="preview.php?id=<?= $resumeId ?>" class="btn btn-outline-info">
                    <i class="bi bi-eye me-2"></i>View Full Preview
                </a>
            </div>
        </div>
    </div>

    <div style="position:absolute;left:-9999px" id="pdfContent">
        <?php
        $templateFile = __DIR__ . '/templates/' . $resume['template'] . '.php';
        if (file_exists($templateFile)) {
            include $templateFile;
        } else {
            include __DIR__ . '/templates/modern.php';
        }
        ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
    async function generatePDF() {
        const btn = document.getElementById('downloadBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Generating PDF...';

        try {
            const element = document.getElementById('pdfContent');
            const canvas = await html2canvas(element, {
                scale: 2,
                useCORS: true,
                allowTaint: true,
                logging: false,
                width: element.scrollWidth,
                height: element.scrollHeight
            });

            const imgData = canvas.toDataURL('image/jpeg', 0.95);
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');
            const pdfWidth = 210;
            const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

            if (pdfHeight > 297) {
                // Multi-page
                let heightLeft = pdfHeight;
                let position = 0;
                const pageHeight = 297;
                pdf.addImage(imgData, 'JPEG', 0, 0, pdfWidth, pdfHeight);
                while (heightLeft > pageHeight) {
                    heightLeft -= pageHeight;
                    position -= pageHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'JPEG', 0, position, pdfWidth, pdfHeight);
                }
            } else {
                pdf.addImage(imgData, 'JPEG', 0, 0, pdfWidth, pdfHeight);
            }

            const filename = '<?= preg_replace('/[^a-zA-Z0-9_-]/', '_', $resume['title']) ?>_CV.pdf';
            pdf.save(filename);
            btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Downloaded!';
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-download me-2"></i>Generate & Download PDF';
            }, 2000);
        } catch (err) {
            console.error(err);
            alert('PDF generation failed. Please use Ctrl+P and select "Save as PDF" as a backup method.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-download me-2"></i>Generate & Download PDF';
        }
    }
    </script>
</body>
</html>
