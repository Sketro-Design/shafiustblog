<?php
// Database Configuration for Hostinger
// Update these values with your Hostinger MySQL credentials

define('DB_HOST', 'localhost'); // Usually 'localhost' on Hostinger
define('DB_NAME', 'arabic_blog'); // Your database name from hPanel
define('DB_USER', 'root'); // Your MySQL username
define('DB_PASS', ''); // Your MySQL password
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_NAME', 'المدونة العربية');
define('SITE_URL', 'http://yourdomain.com'); // Update with your domain
define('ADMIN_EMAIL', 'admin@yourdomain.com');

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/uploads/pdfs/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['pdf']);

// Security
define('SESSION_LIFETIME', 7200); // 2 hours
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('POSTS_PER_PAGE', 9);
define('PDFS_PER_PAGE', 12);

// Database Connection
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
