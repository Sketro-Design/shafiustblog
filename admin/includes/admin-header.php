<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/security.php';

startSecureSession();
requireLogin('/admin/login.php');

$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'لوحة التحكم';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escapeOutput($pageTitle); ?> - بساتيـن الجنّة</title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .admin-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .admin-sidebar {
            background-color: var(--primary-color);
            color: white;
            padding: 2rem 0;
        }
        .admin-sidebar-header {
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1.5rem;
        }
        .admin-sidebar-header h2 {
            color: var(--accent-color);
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .admin-sidebar-header p {
            font-size: 0.875rem;
            opacity: 0.8;
            margin: 0;
        }
        .admin-nav {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .admin-nav li {
            margin: 0;
        }
        .admin-nav a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            border-right: 3px solid transparent;
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-right-color: var(--accent-color);
            color: white;
        }
        .admin-content {
            background-color: var(--bg-light);
            padding: 2rem;
        }
        .admin-header {
            background-color: white;
            padding: 1.5rem 2rem;
            margin: -2rem -2rem 2rem;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-header h1 {
            margin: 0;
            font-size: 1.75rem;
        }
        .admin-header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .admin-card {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
        }
        .stat-card h3 {
            color: var(--accent-color);
            font-size: 2.5rem;
            margin: 0 0 0.5rem;
        }
        .stat-card p {
            margin: 0;
            font-size: 1rem;
        }
        .table-actions {
            display: flex;
            gap: 0.5rem;
        }
        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
        }
        @media (max-width: 768px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }
            .admin-sidebar {
                position: relative;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <h2>⚙️ لوحة التحكم</h2>
                <p>مرحباً، <?php echo escapeOutput($_SESSION['admin_username']); ?></p>
            </div>
            <nav>
                <ul class="admin-nav">
                    <li><a href="/admin/index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">📊 الرئيسية</a></li>
                    <li><a href="/admin/posts.php" class="<?php echo $currentPage === 'posts.php' ? 'active' : ''; ?>">📝 المقالات</a></li>
                    <li><a href="/admin/pdfs.php" class="<?php echo $currentPage === 'pdfs.php' ? 'active' : ''; ?>">📄 ملفات PDF</a></li>
                    <li><a href="/admin/categories.php" class="<?php echo $currentPage === 'categories.php' ? 'active' : ''; ?>">📚 التصنيفات</a></li>
                    <li><a href="/admin/tags.php" class="<?php echo $currentPage === 'tags.php' ? 'active' : ''; ?>">🏷️ الوسوم</a></li>
                    <li><a href="/admin/messages.php" class="<?php echo $currentPage === 'messages.php' ? 'active' : ''; ?>">📧 الرسائل</a></li>
                    <li><a href="/admin/settings.php" class="<?php echo $currentPage === 'settings.php' ? 'active' : ''; ?>">⚙️ الإعدادات</a></li>
                    <li><a href="/" target="_blank">🌐 عرض الموقع</a></li>
                    <li><a href="/admin/logout.php" style="border-top: 1px solid rgba(255, 255, 255, 0.1); margin-top: 1rem;">🚪 تسجيل الخروج</a></li>
                </ul>
            </nav>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1><?php echo escapeOutput($pageTitle); ?></h1>
                <div class="admin-header-actions">
                    <span style="color: var(--text-light); font-size: 0.875rem;">
                        📅 <?php echo formatArabicDate(time()); ?>
                    </span>
                </div>
            </div>
            
            <?php
            $flash = getFlashMessage();
            if ($flash):
            ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo escapeOutput($flash['message']); ?>
                </div>
            <?php endif; ?>
