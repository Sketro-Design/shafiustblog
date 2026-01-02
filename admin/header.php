<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>لوحة التحكم</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 250px;
            background: var(--primary-color);
            color: #fff;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar h2 {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            font-size: 1.5rem;
        }
        .admin-menu {
            list-style: none;
        }
        .admin-menu a {
            display: block;
            padding: 1rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-right: 3px solid transparent;
        }
        .admin-menu a:hover,
        .admin-menu a.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-right-color: var(--secondary-color);
        }
        .admin-content {
            flex: 1;
            margin-right: 250px;
            padding: 2rem;
            background: var(--bg-light);
        }
        .admin-header {
            background: #fff;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .admin-card {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .admin-table {
            width: 100%;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .admin-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table th {
            background: var(--primary-color);
            color: #fff;
            padding: 1rem;
            text-align: right;
            font-weight: 600;
        }
        .admin-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        .admin-table tr:hover {
            background: var(--bg-light);
        }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-box {
            background: #fff;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary-color);
            display: block;
        }
        .stat-label {
            color: var(--text-light);
            margin-top: 0.5rem;
        }
        .editor-toolbar {
            background: var(--bg-light);
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-bottom: none;
            border-radius: 5px 5px 0 0;
        }
        .editor-toolbar button {
            padding: 0.5rem 1rem;
            margin-left: 0.25rem;
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 3px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            .admin-content {
                margin-right: 0;
            }
            .admin-layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <h2>لوحة التحكم</h2>
            <ul class="admin-menu">
                <li><a href="/admin/index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">📊 الرئيسية</a></li>
                <li><a href="/admin/posts.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'posts.php' ? 'active' : ''; ?>">📝 المقالات</a></li>
                <li><a href="/admin/post-edit.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'post-edit.php' ? 'active' : ''; ?>">➕ مقالة جديدة</a></li>
                <li><a href="/admin/pdfs.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'pdfs.php' ? 'active' : ''; ?>">📄 ملفات PDF</a></li>
                <li><a href="/admin/categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">📁 الأقسام</a></li>
                <li><a href="/admin/messages.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : ''; ?>">✉️ الرسائل</a></li>
                <li><a href="/" target="_blank">🌐 عرض الموقع</a></li>
                <li><a href="/admin/logout.php">🚪 تسجيل الخروج</a></li>
            </ul>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1><?php echo $pageTitle ?? 'لوحة التحكم'; ?></h1>
                <div>
                    مرحباً، <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'المدير'); ?></strong>
                </div>
            </div>
