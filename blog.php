<?php
require_once 'config.php';
require_once 'includes/functions.php';

$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * POSTS_PER_PAGE;

$category = null;
if ($categoryId) {
    $category = getCategoryById($pdo, $categoryId);
}

$pageTitle = 'المدونة';
if ($category) {
    $pageTitle = $category['name_ar'] . ' - المدونة';
    $metaDescription = $category['description_ar'] ?? 'مقالات في قسم ' . $category['name_ar'];
} elseif ($search) {
    $pageTitle = 'نتائج البحث: ' . $search;
    $metaDescription = 'نتائج البحث عن: ' . $search;
} else {
    $metaDescription = 'تصفح جميع المقالات الأكاديمية والثقافية المنشورة';
}

$posts = getPosts($pdo, POSTS_PER_PAGE, $offset, $categoryId, $search);
$totalPosts = getPostCount($pdo, $categoryId, $search);
$totalPages = ceil($totalPosts / POSTS_PER_PAGE);

$categories = getAllCategories($pdo);

include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <h1><?php echo $category ? htmlspecialchars($category['name_ar']) : 'المدونة'; ?></h1>
        <p><?php echo $category && $category['description_ar'] ? htmlspecialchars($category['description_ar']) : 'جميع المقالات المنشورة'; ?></p>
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
                
                <input type="text" name="search" placeholder="ابحث في المقالات..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
                
                <button type="submit" class="btn btn-primary">بحث</button>
            </form>
        </div>
        
        <?php if ($search): ?>
        <div style="margin-bottom: 2rem;">
            <p>نتائج البحث عن: <strong><?php echo htmlspecialchars($search); ?></strong> (<?php echo $totalPosts; ?> نتيجة)</p>
            <a href="/blog.php" class="btn btn-outline">إلغاء البحث</a>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($posts)): ?>
        <div class="posts-grid">
            <?php foreach ($posts as $post): ?>
            <article class="post-card">
                <?php if ($post['featured_image']): ?>
                <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title_ar']); ?>" class="post-card-image">
                <?php else: ?>
                <div class="post-card-image" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);"></div>
                <?php endif; ?>
                
                <div class="post-card-content">
                    <?php if ($post['category_name']): ?>
                    <a href="/blog.php?category=<?php echo $post['category_id']; ?>" class="post-category">
                        <?php echo htmlspecialchars($post['category_name']); ?>
                    </a>
                    <?php endif; ?>
                    
                    <h3 class="post-title">
                        <a href="/post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>">
                            <?php echo htmlspecialchars($post['title_ar']); ?>
                        </a>
                    </h3>
                    
                    <?php if ($post['excerpt_ar']): ?>
                    <p class="post-excerpt"><?php echo truncateText(htmlspecialchars($post['excerpt_ar']), 150); ?></p>
                    <?php endif; ?>
                    
                    <div class="post-meta">
                        <span>👁️ <?php echo number_format($post['views']); ?> مشاهدة</span>
                        <span><?php echo formatDate($post['published_at']); ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <?php if ($totalPages > 1): ?>
        <?php
        $baseUrl = '/blog.php';
        $params = [];
        if ($categoryId) $params[] = 'category=' . $categoryId;
        if ($search) $params[] = 'search=' . urlencode($search);
        if (!empty($params)) $baseUrl .= '?' . implode('&', $params);
        echo getPagination($page, $totalPages, $baseUrl);
        ?>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="no-results">
            <div class="no-results-icon">🔍</div>
            <h2>لا توجد نتائج</h2>
            <p>لم يتم العثور على مقالات تطابق معايير البحث</p>
            <a href="/blog.php" class="btn btn-primary">عرض جميع المقالات</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
