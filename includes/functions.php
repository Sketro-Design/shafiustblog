<?php

// Security Functions
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function sanitizeHTML($html) {
    return $html;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function checkAdminRole() {
    if (!isLoggedIn() || $_SESSION['user_role'] !== 'admin') {
        header('Location: /admin/index.php');
        exit;
    }
}

// String Functions
function createSlug($text) {
    $text = preg_replace('/[^\p{Arabic}\p{N}\s-]/u', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');
    return strtolower($text);
}

function truncateText($text, $length = 150) {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '...';
}

function formatDate($date) {
    $timestamp = strtotime($date);
    $months = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
        5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
        9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
    ];
    $day = date('d', $timestamp);
    $month = $months[(int)date('n', $timestamp)];
    $year = date('Y', $timestamp);
    return "$day $month $year";
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return 'قبل لحظات';
    if ($diff < 3600) return 'قبل ' . floor($diff / 60) . ' دقيقة';
    if ($diff < 86400) return 'قبل ' . floor($diff / 3600) . ' ساعة';
    if ($diff < 604800) return 'قبل ' . floor($diff / 86400) . ' يوم';
    return formatDate($datetime);
}

// Database Functions
function getPostById($pdo, $id) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name_ar as category_name, c.slug as category_slug,
               u.full_name as author_name, pdf.title_ar as pdf_title,
               pdf.file_path as pdf_path, pdf.id as pdf_id
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.author_id = u.id
        LEFT JOIN pdfs pdf ON p.pdf_id = pdf.id
        WHERE p.id = ? AND p.status = 'published'
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getPostBySlug($pdo, $slug) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name_ar as category_name, c.slug as category_slug,
               u.full_name as author_name, pdf.title_ar as pdf_title,
               pdf.file_path as pdf_path, pdf.id as pdf_id
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.author_id = u.id
        LEFT JOIN pdfs pdf ON p.pdf_id = pdf.id
        WHERE p.slug = ? AND p.status = 'published'
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getPosts($pdo, $limit = 10, $offset = 0, $categoryId = null, $search = null) {
    $sql = "
        SELECT p.*, c.name_ar as category_name, c.slug as category_slug,
               u.full_name as author_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.author_id = u.id
        WHERE p.status = 'published'
    ";
    
    $params = [];
    
    if ($categoryId) {
        $sql .= " AND p.category_id = ?";
        $params[] = $categoryId;
    }
    
    if ($search) {
        $sql .= " AND (p.title_ar LIKE ? OR p.content_ar LIKE ? OR p.excerpt_ar LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $sql .= " ORDER BY p.published_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getPostCount($pdo, $categoryId = null, $search = null) {
    $sql = "SELECT COUNT(*) FROM posts WHERE status = 'published'";
    $params = [];
    
    if ($categoryId) {
        $sql .= " AND category_id = ?";
        $params[] = $categoryId;
    }
    
    if ($search) {
        $sql .= " AND (title_ar LIKE ? OR content_ar LIKE ? OR excerpt_ar LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function getFeaturedPosts($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name_ar as category_name, c.slug as category_slug
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'published' AND p.is_featured = 1
        ORDER BY p.published_at DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function getRelatedPosts($pdo, $postId, $categoryId, $limit = 3) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name_ar as category_name, c.slug as category_slug
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id != ? AND p.category_id = ? AND p.status = 'published'
        ORDER BY p.published_at DESC
        LIMIT ?
    ");
    $stmt->execute([$postId, $categoryId, $limit]);
    return $stmt->fetchAll();
}

function incrementPostViews($pdo, $postId) {
    $stmt = $pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
    $stmt->execute([$postId]);
}

function getAllCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name_ar ASC");
    return $stmt->fetchAll();
}

function getCategoryById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCategoryBySlug($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getPDFs($pdo, $limit = 12, $offset = 0, $categoryId = null) {
    $sql = "
        SELECT p.*, c.name_ar as category_name
        FROM pdfs p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE 1=1
    ";
    
    $params = [];
    
    if ($categoryId) {
        $sql .= " AND p.category_id = ?";
        $params[] = $categoryId;
    }
    
    $sql .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getPDFCount($pdo, $categoryId = null) {
    $sql = "SELECT COUNT(*) FROM pdfs WHERE 1=1";
    $params = [];
    
    if ($categoryId) {
        $sql .= " AND category_id = ?";
        $params[] = $categoryId;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function getPopularPDFs($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name_ar as category_name
        FROM pdfs p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.download_count DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function getPDFById($pdo, $id) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name_ar as category_name
        FROM pdfs p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function trackDownload($pdo, $pdfId, $postId = null) {
    $stmt = $pdo->prepare("
        INSERT INTO downloads (pdf_id, post_id, ip_address, user_agent)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $pdfId,
        $postId,
        $_SERVER['REMOTE_ADDR'] ?? null,
        $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
    
    $stmt = $pdo->prepare("UPDATE pdfs SET download_count = download_count + 1 WHERE id = ?");
    $stmt->execute([$pdfId]);
}

function saveContactMessage($pdo, $name, $email, $subject, $message) {
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, subject, message)
        VALUES (?, ?, ?, ?)
    ");
    return $stmt->execute([$name, $email, $subject, $message]);
}

// File Upload Functions
function uploadPDF($file) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'حدث خطأ أثناء رفع الملف';
        return ['success' => false, 'errors' => $errors];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = 'حجم الملف يتجاوز الحد المسموح (10 ميجابايت)';
        return ['success' => false, 'errors' => $errors];
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        $errors[] = 'يسمح فقط برفع ملفات PDF';
        return ['success' => false, 'errors' => $errors];
    }
    
    $fileName = uniqid() . '_' . time() . '.pdf';
    $filePath = UPLOAD_DIR . $fileName;
    
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        $errors[] = 'فشل حفظ الملف';
        return ['success' => false, 'errors' => $errors];
    }
    
    return [
        'success' => true,
        'file_name' => $file['name'],
        'file_path' => '/uploads/pdfs/' . $fileName,
        'file_size' => $file['size']
    ];
}

// Pagination
function getPagination($currentPage, $totalPages, $baseUrl) {
    $html = '<div class="pagination">';
    
    if ($currentPage > 1) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($currentPage - 1) . '" class="page-link">السابق</a>';
    }
    
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $currentPage) {
            $html .= '<span class="page-link active">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $baseUrl . '?page=' . $i . '" class="page-link">' . $i . '</a>';
        }
    }
    
    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($currentPage + 1) . '" class="page-link">التالي</a>';
    }
    
    $html .= '</div>';
    return $html;
}

// SEO Functions
function generateSitemap($pdo) {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    
    $xml .= '<url><loc>' . SITE_URL . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
    
    $stmt = $pdo->query("SELECT slug, updated_at FROM posts WHERE status = 'published' ORDER BY updated_at DESC");
    $posts = $stmt->fetchAll();
    
    foreach ($posts as $post) {
        $xml .= '<url>';
        $xml .= '<loc>' . SITE_URL . '/post.php?slug=' . htmlspecialchars($post['slug']) . '</loc>';
        $xml .= '<lastmod>' . date('Y-m-d', strtotime($post['updated_at'])) . '</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.8</priority>';
        $xml .= '</url>';
    }
    
    $xml .= '</urlset>';
    
    file_put_contents(__DIR__ . '/../sitemap.xml', $xml);
}

function formatFileSize($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' ميجابايت';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' كيلوبايت';
    } else {
        return $bytes . ' بايت';
    }
}
