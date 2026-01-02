<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/security.php';

startSecureSession();

// Get PDF ID and optional post ID
$pdfId = isset($_GET['pdf']) ? intval($_GET['pdf']) : 0;
$postId = isset($_GET['post']) ? intval($_GET['post']) : null;

if (!$pdfId) {
    die('Invalid PDF ID');
}

// Get PDF info
$pdf = dbFetchOne("SELECT * FROM pdfs WHERE id = ?", [$pdfId]);

if (!$pdf) {
    die('PDF not found');
}

// Check if file exists
$filePath = __DIR__ . $pdf['file_path'];

if (!file_exists($filePath)) {
    die('File not found on server');
}

// Record download
$ipAddress = getClientIP();
$sql = "INSERT INTO downloads (pdf_id, post_id, ip_address, downloaded_at) VALUES (?, ?, ?, NOW())";
dbQuery($sql, [$pdfId, $postId, $ipAddress]);

// Set headers for file download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($pdf['filename']) . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

// Clear output buffer
ob_clean();
flush();

// Read and output file
readfile($filePath);
exit;
