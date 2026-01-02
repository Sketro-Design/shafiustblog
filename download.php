<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pdfId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$postId = isset($_GET['post']) ? (int)$_GET['post'] : null;

if (!$pdfId) {
    header('Location: /pdf-library.php');
    exit;
}

$pdf = getPDFById($pdo, $pdfId);

if (!$pdf) {
    header('HTTP/1.0 404 Not Found');
    die('الملف غير موجود');
}

$filePath = __DIR__ . $pdf['file_path'];

if (!file_exists($filePath)) {
    die('الملف غير موجود على الخادم');
}

trackDownload($pdo, $pdfId, $postId);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $pdf['file_name'] . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

readfile($filePath);
exit;
