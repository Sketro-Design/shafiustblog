<?php
require_once 'config.php';
require_once 'includes/functions.php';

$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * PDFS_PER_PAGE;

$category = null;
if ($categoryId) {
    $category = getCategoryById($pdo, $categoryId);
}

$pageTitle = 'مكتبة PDF';
if ($category) {
    $pageTitle = $category['name_ar'] . ' - مكتبة PDF';
    $metaDescription = 'ملفات PDF في قسم ' . $category['name_ar'];
} else {
    $metaDescription = 'مكتبة شاملة لملفات PDF الأكاديمية والعلمية للتحميل المجاني';
}

$pdfs = getPDFs($pdo, PDFS_PER_PAGE, $offset, $categoryId);
$totalPDFs = getPDFCount($pdo, $categoryId);
$totalPages = ceil($totalPDFs / PDFS_PER_PAGE);

$categories = getAllCategories($pdo);

include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <h1>مكتبة PDF</h1>
        <p>مجموعة شاملة من الملفات الأكاديمية والعلمية للتحميل المجاني</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <form method="GET" action="">
                <select name="category" onchange="this.form.submit()">
                    <option value="">جميع الأقسام</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name_ar']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        
        <?php if ($category): ?>
        <div style="margin-bottom: 2rem;">
            <p>قسم: <strong><?php echo htmlspecialchars($category['name_ar']); ?></strong> (<?php echo $totalPDFs; ?> ملف)</p>
            <a href="/pdf-library.php" class="btn btn-outline">عرض جميع الملفات</a>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($pdfs)): ?>
        <div class="posts-grid">
            <?php foreach ($pdfs as $pdf): ?>
            <article class="pdf-card">
                <div class="pdf-icon">📄</div>
                
                <?php if ($pdf['category_name']): ?>
                <a href="/pdf-library.php?category=<?php echo $pdf['category_id']; ?>" class="post-category">
                    <?php echo htmlspecialchars($pdf['category_name']); ?>
                </a>
                <?php endif; ?>
                
                <h3 class="pdf-title"><?php echo htmlspecialchars($pdf['title_ar']); ?></h3>
                
                <?php if ($pdf['description_ar']): ?>
                <p class="pdf-description"><?php echo truncateText(htmlspecialchars($pdf['description_ar']), 100); ?></p>
                <?php endif; ?>
                
                <div class="pdf-meta">
                    <div>
                        <div>⬇️ <?php echo number_format($pdf['download_count']); ?> تحميل</div>
                        <div style="font-size: 0.85rem; color: var(--text-light);">
                            <?php echo formatFileSize($pdf['file_size']); ?>
                        </div>
                    </div>
                    <a href="/download.php?id=<?php echo $pdf['id']; ?>" class="btn btn-success">تحميل</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <?php if ($totalPages > 1): ?>
        <?php
        $baseUrl = '/pdf-library.php';
        if ($categoryId) $baseUrl .= '?category=' . $categoryId;
        echo getPagination($page, $totalPages, $baseUrl);
        ?>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="no-results">
            <div class="no-results-icon">📄</div>
            <h2>لا توجد ملفات</h2>
            <p>لم يتم العثور على ملفات في هذا القسم</p>
            <a href="/pdf-library.php" class="btn btn-primary">عرض جميع الملفات</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
