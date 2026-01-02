<?php
// Utility Functions

// Generate URL-friendly slug from Arabic/English text
function generateSlug($text) {
    // Transliterate Arabic to Latin for URL
    $transliteration = [
        'أ' => 'a', 'ا' => 'a', 'إ' => 'i', 'آ' => 'aa',
        'ب' => 'b', 'ت' => 't', 'ث' => 'th', 'ج' => 'j',
        'ح' => 'h', 'خ' => 'kh', 'د' => 'd', 'ذ' => 'dh',
        'ر' => 'r', 'ز' => 'z', 'س' => 's', 'ش' => 'sh',
        'ص' => 's', 'ض' => 'd', 'ط' => 't', 'ظ' => 'dh',
        'ع' => 'a', 'غ' => 'gh', 'ف' => 'f', 'ق' => 'q',
        'ك' => 'k', 'ل' => 'l', 'م' => 'm', 'ن' => 'n',
        'ه' => 'h', 'و' => 'w', 'ي' => 'y', 'ى' => 'a',
        'ة' => 'h', 'ئ' => 'e', 'ء' => 'a', 'ؤ' => 'o'
    ];
    
    $text = str_replace(array_keys($transliteration), array_values($transliteration), $text);
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    $text = trim($text, '-');
    
    return $text;
}

// Sanitize input
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Escape output
function escapeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Truncate text
function truncateText($text, $length = 150, $suffix = '...') {
    $text = strip_tags($text);
    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length, 'UTF-8') . $suffix;
}

// Format date in Arabic
function formatArabicDate($date, $format = 'long') {
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    
    if ($format === 'short') {
        return date('Y/m/d', $timestamp);
    }
    
    $months = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
        5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
        9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
    ];
    
    $day = date('d', $timestamp);
    $month = $months[(int)date('m', $timestamp)];
    $year = date('Y', $timestamp);
    
    return "$day $month $year";
}

// Format number in Arabic
function formatArabicNumber($number) {
    $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
    return str_replace($western, $arabic, $number);
}

// Get time ago in Arabic
function timeAgo($date) {
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return 'منذ لحظات';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return "منذ $mins دقيقة";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "منذ $hours ساعة";
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "منذ $days يوم";
    } else {
        return formatArabicDate($timestamp);
    }
}

// Format file size
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' جيجابايت';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' ميجابايت';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' كيلوبايت';
    } else {
        return $bytes . ' بايت';
    }
}

// Get current page URL
function getCurrentURL() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

// Get base URL
function getBaseURL() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    return $protocol . '://' . $host . $path;
}

// Redirect helper
function redirect($url, $statusCode = 302) {
    header('Location: ' . $url, true, $statusCode);
    exit;
}

// Flash message helper
function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Pagination helper
function getPagination($currentPage, $totalItems, $perPage, $baseUrl) {
    $totalPages = ceil($totalItems / $perPage);
    
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<div class="pagination">';
    
    // Previous button
    if ($currentPage > 1) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($currentPage - 1) . '" class="page-link">السابق</a>';
    }
    
    // Page numbers
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $currentPage) {
            $html .= '<span class="page-link active">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $baseUrl . '?page=' . $i . '" class="page-link">' . $i . '</a>';
        }
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($currentPage + 1) . '" class="page-link">التالي</a>';
    }
    
    $html .= '</div>';
    
    return $html;
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Get excerpt from HTML content
function getExcerpt($content, $length = 200) {
    $text = strip_tags($content);
    return truncateText($text, $length);
}

// Get related posts
function getRelatedPosts($postId, $categoryId, $limit = 3) {
    $sql = "SELECT id, title, slug, created_at, featured_image 
            FROM posts 
            WHERE is_published = 1 AND id != ? AND category_id = ? 
            ORDER BY created_at DESC 
            LIMIT ?";
    return dbFetchAll($sql, [$postId, $categoryId, $limit]);
}

// Get download count for PDF
function getDownloadCount($pdfId) {
    return dbCount('downloads', 'pdf_id = ?', [$pdfId]);
}

// Increment post views
function incrementPostViews($postId) {
    $sql = "UPDATE posts SET views_count = views_count + 1 WHERE id = ?";
    return dbQuery($sql, [$postId]);
}

// Get popular posts
function getPopularPosts($limit = 5) {
    $sql = "SELECT id, title, slug, views_count, created_at 
            FROM posts 
            WHERE is_published = 1 
            ORDER BY views_count DESC 
            LIMIT ?";
    return dbFetchAll($sql, [$limit]);
}

// Get recent posts
function getRecentPosts($limit = 5) {
    $sql = "SELECT id, title, slug, created_at 
            FROM posts 
            WHERE is_published = 1 
            ORDER BY created_at DESC 
            LIMIT ?";
    return dbFetchAll($sql, [$limit]);
}
