<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Build Professional Resumes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="landing-page">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-file-earmark-text me-2"></i><?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#templates">Templates</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="btn btn-primary ms-2" href="dashboard.php">Dashboard</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="btn btn-outline-light me-2" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary" href="register.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-4">Build a Professional Resume<br>in Minutes</h1>
            <p class="lead mb-5">Create, customize, and download ATS-friendly resumes with our easy-to-use builder.</p>
            <a href="register.php" class="btn btn-primary btn-lg px-5 py-3">Get Started Free</a>
            <div class="mt-5">
                <img src="https://placehold.co/900x500/1a1a2e/ffffff?text=Resume+Preview" alt="Resume Preview" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </section>

    <section id="features" class="features-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Why Choose <?= SITE_NAME ?>?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <i class="bi bi-layers fs-1 text-primary"></i>
                        <h4>Multiple Templates</h4>
                        <p>Choose from 10+ professionally designed templates.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <i class="bi bi-pencil-square fs-1 text-primary"></i>
                        <h4>Easy Customization</h4>
                        <p>Drag & drop sections, change colors, fonts and more.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <i class="bi bi-file-pdf fs-1 text-primary"></i>
                        <h4>PDF Export</h4>
                        <p>Download high-quality PDFs optimized for A4 printing.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <i class="bi bi-robot fs-1 text-primary"></i>
                        <h4>AI Assistant</h4>
                        <p>Get smart suggestions to improve your resume content.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <i class="bi bi-check-circle fs-1 text-primary"></i>
                        <h4>ATS Friendly</h4>
                        <p>Ensure your resume passes Applicant Tracking Systems.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <i class="bi bi-eye fs-1 text-primary"></i>
                        <h4>Live Preview</h4>
                        <p>See changes in real-time as you build your resume.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="templates" class="templates-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Professional Templates</h2>
            <div class="row g-4">
                <?php
                $templates = [
                    ['modern', 'Modern', 'Clean and contemporary design'],
                    ['minimal', 'Minimal', 'Simple and elegant layout'],
                    ['ats', 'ATS Friendly', 'Optimized for applicant tracking'],
                    ['corporate', 'Corporate', 'Professional business style'],
                    ['creative', 'Creative', 'Stand out with creative design'],
                    ['elegant', 'Elegant', 'Sophisticated and refined'],
                    ['dark', 'Dark', 'Modern dark theme'],
                    ['two-column', 'Two Column', 'Efficient space utilization'],
                    ['single-column', 'Single Column', 'Traditional vertical layout'],
                    ['student', 'Student', 'Perfect for entry-level']
                ];
                foreach ($templates as $t): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="template-card card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-file-earmark-text display-4 text-primary"></i>
                            <h5 class="mt-3"><?= $t[1] ?></h5>
                            <p class="text-muted small"><?= $t[2] ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
