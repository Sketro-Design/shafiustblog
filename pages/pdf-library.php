<?php
$pageTitle = 'مكتبة PDF - بساتيـن الجنّة';
$metaDescription = 'تصفح وحمل الكتب والمقالات الإسلامية بصيغة PDF';
$metaKeywords = 'كتب إسلامية، PDF، مكتبة إسلامية، تحميل كتب';

require_once __DIR__ . '/../includes/header.php';

// Pagination
$perPage = 12;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $perPage;

// Filter by category
$categoryId = isset($_GET['category']) ? intval($_GET['category']) : 0;

$whereClauses = [];
$params = [];

if ($categoryId > 0) {
    $whereClauses[] = 'category_id = ?';
    $params[] = $categoryId;
}

$whereSQL = !empty($whereClauses) ? 'WHERE ' . implode(' AND ', $whereClauses) : '';

// Get total count
$totalResult = dbFetchOne("SELECT COUNT(*) as count FROM pdfs $whereSQL", $params);
$totalPdfs = $totalResult['count'];

// Get PDFs
$pdfsSQL = "SELECT p.*, c.name as category_name 
            FROM pdfs p 
            LEFT JOIN categories c ON p.category_id = c.id 
            $whereSQL 
            ORDER BY p.upload_date DESC 
            LIMIT $perPage OFFSET $offset";
$pdfs = dbFetchAll($pdfsSQL, $params);

// Get categories
$categories = dbFetchAll("SELECT * FROM categories ORDER BY name");
?>

<div class="container">
    <div class="breadcrumbs">
        <ul>
            <li><a href="/">الرئيسية</a></li>
            <li>مكتبة PDF</li>
        </ul>
    </div>
    
    <h1 style="margin-bottom: 2rem;">📚 مكتبة PDF</h1>
    
    <div class="content-with-sidebar">
        <div class="main-column">
            
            <?php if ($pdfs): ?>
                <div class="posts-grid">
                    <?php foreach ($pdfs as $pdf): 
                        $downloadCount = getDownloadCount($pdf['id']);
                    ?>
                    <div class="post-card">
                        <div class="post-card-image" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                            <span style="font-size: 4rem;">📄</span>
                        </div>
                        <div class="post-card-content">
                            <h3 class="post-card-title" style="font-size: 1.25rem;">
                                <?php echo escapeOutput($pdf['title']); ?>
                            </h3>
                            <?php if ($pdf['description']): ?>
                            <p class="post-card-excerpt" style="font-size: 0.9rem;">
                                <?php echo escapeOutput(truncateText($pdf['description'], 100)); ?>
                            </p>
                            <?php endif; ?>
                            <div class="post-card-meta" style="margin-top: 1rem;">
                                <span>📦 <?php echo formatFileSize($pdf['size']); ?></span>
                                <span>⬇️ <?php echo $downloadCount; ?> تحميل</span>
                            </div>
                            <?php if ($pdf['category_name']): ?>
                            <div style="margin-top: 0.5rem;">
                                <span class="category-badge"><?php echo escapeOutput($pdf['category_name']); ?></span>
                            </div>
                            <?php endif; ?>
                            <div style="margin-top: 1rem;">
                                <a href="/download.php?pdf=<?php echo $pdf['id']; ?>" 
                                   class="btn" target="_blank" style="width: 100%; text-align: center;">
                                    تحميل PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php
                $baseUrl = '/pages/pdf-library.php';
                if ($categoryId) $baseUrl .= '?category=' . $categoryId . '&';
                echo getPagination($currentPage, $totalPdfs, $perPage, rtrim($baseUrl, '?&'));
                ?>
                
            <?php else: ?>
                <div class="alert alert-info">
                    <p>لا توجد ملفات PDF متاحة حالياً</p>
                </div>
            <?php endif; ?>
            
        </div>
        
        <aside class="sidebar">
            <!-- Filter by Category -->
            <div class="sidebar-widget">
                <h3>🗂️ تصفية حسب التصنيف</h3>
                <ul>
                    <li>
                        <a href="/pages/pdf-library.php" 
                           style="<?php echo $categoryId === 0 ? 'font-weight: bold; color: var(--primary-color);' : ''; ?>">
                            جميع الملفات
                        </a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="/pages/pdf-library.php?category=<?php echo $cat['id']; ?>"
                           style="<?php echo $categoryId === $cat['id'] ? 'font-weight: bold; color: var(--primary-color);' : ''; ?>">
                            <?php echo escapeOutput($cat['name']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Stats -->
            <div class="sidebar-widget">
                <h3>📊 إحصائيات المكتبة</h3>
                <ul style="list-style: none; margin: 0;">
                    <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                        <strong style="color: var(--primary-color);"><?php echo dbCount('pdfs'); ?></strong>
                        <span> ملف PDF</span>
                    </li>
                    <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                        <strong style="color: var(--primary-color);"><?php echo dbCount('downloads'); ?></strong>
                        <span> عملية تحميل</span>
                    </li>
                    <li style="padding: 0.75rem 0;">
                        <strong style="color: var(--primary-color);"><?php echo dbCount('categories'); ?></strong>
                        <span> تصنيف</span>
                    </li>
                </ul>
            </div>
            
            <!-- Recent PDFs -->
            <div class="sidebar-widget">
                <h3>📌 أحدث الملفات</h3>
                <ul>
                    <?php
                    $recentPdfs = dbFetchAll("SELECT id, title, size FROM pdfs ORDER BY upload_date DESC LIMIT 5");
                    foreach ($recentPdfs as $recent):
                    ?>
                    <li>
                        <a href="/download.php?pdf=<?php echo $recent['id']; ?>" target="_blank">
                            <?php echo escapeOutput($recent['title']); ?>
                        </a>
                        <small style="display: block; color: var(--text-light); margin-top: 0.25rem;">
                            <?php echo formatFileSize($recent['size']); ?>
                        </small>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
