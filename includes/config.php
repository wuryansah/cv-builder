<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'cv_builder');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'CV Builder');
define('SITE_URL', 'http://localhost/cv/cv-builder/');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', SITE_URL . 'assets/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

date_default_timezone_set('Asia/Jakarta');
