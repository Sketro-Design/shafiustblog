<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/security.php';

startSecureSession();

// Get site settings
$siteName = 'بساتيـن الجنّة';
$siteDescription = 'مدونة إسلامية تقدم مقالات في العقيدة والفقه والتزكية والقرآن';
$authorName = 'محمّد شافع الهدوي';

// Get current page info for meta tags
$pageTitle = $pageTitle ?? $siteName;
$metaDescription = $metaDescription ?? $siteDescription;
$metaKeywords = $metaKeywords ?? 'إسلام، عقيدة، فقه، قرآن، حديث، تزكية';
$ogImage = $ogImage ?? '/uploads/images/default-og-image.jpg';
$canonicalUrl = getCurrentURL();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escapeOutput($pageTitle); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo escapeOutput($metaDescription); ?>">
    <meta name="keywords" content="<?php echo escapeOutput($metaKeywords); ?>">
    <meta name="author" content="<?php echo escapeOutput($authorName); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo escapeOutput($canonicalUrl); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="<?php echo isset($ogType) ? escapeOutput($ogType) : 'website'; ?>">
    <meta property="og:title" content="<?php echo escapeOutput($pageTitle); ?>">
    <meta property="og:description" content="<?php echo escapeOutput($metaDescription); ?>">
    <meta property="og:url" content="<?php echo escapeOutput($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo escapeOutput($siteName); ?>">
    <meta property="og:locale" content="ar_AR">
    <?php if (isset($ogImage)): ?>
    <meta property="og:image" content="<?php echo escapeOutput($ogImage); ?>">
    <?php endif; ?>
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo escapeOutput($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo escapeOutput($metaDescription); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="/css/style.css">
    
    <!-- Google Fonts - Arabic Support -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <a href="/">
                        <h1><?php echo escapeOutput($siteName); ?></h1>
                        <p class="tagline">بقلم: <?php echo escapeOutput($authorName); ?></p>
                    </a>
                </div>
                <button class="mobile-menu-toggle" aria-label="القائمة">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
            
            <nav class="main-nav">
                <ul class="nav-menu">
                    <li><a href="/" <?php echo ($_SERVER['REQUEST_URI'] === '/' || $_SERVER['REQUEST_URI'] === '/index.php') ? 'class="active"' : ''; ?>>الرئيسية</a></li>
                    <li><a href="/pages/blog.php" <?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/blog.php') !== false) ? 'class="active"' : ''; ?>>المدونة</a></li>
                    <li><a href="/pages/pdf-library.php" <?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/pdf-library.php') !== false) ? 'class="active"' : ''; ?>>مكتبة PDF</a></li>
                    <li><a href="/pages/categories.php" <?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/categories.php') !== false) ? 'class="active"' : ''; ?>>التصنيفات</a></li>
                    <li><a href="/pages/about.php" <?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/about.php') !== false) ? 'class="active"' : ''; ?>>من نحن</a></li>
                    <li><a href="/pages/contact.php" <?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/contact.php') !== false) ? 'class="active"' : ''; ?>>اتصل بنا</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <main class="main-content">
