<?php
require_once __DIR__ . '/../includes/header.php';

$pageTitle = 'المدونة - بساتيـن الجنّة';
$metaDescription = 'تصفح جميع مقالات المدونة الإسلامية في العقيدة والفقه والتزكية';

// Pagination settings
$perPage = 9;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $perPage;

// Search and filter
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$categorySlug = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

// Build query
$whereClauses = ['p.is_published = 1'];
$params = [];

if ($search) {
    $whereClauses[] = '(p.title LIKE ? OR p.content LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($categorySlug) {
    $whereClauses[] = 'c.slug = ?';
    $params[] = $categorySlug;
}

$whereSQL = implode(' AND ', $whereClauses);

// Get total count
$countSQL = "SELECT COUNT(*) as count 
             FROM posts p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE $whereSQL";
$totalResult = dbFetchOne($countSQL, $params);
$totalPosts = $totalResult['count'];

// Get posts
$postsSQL = "SELECT p.*, c.name as category_name, c.slug as category_slug 
             FROM posts p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE $whereSQL 
             ORDER BY p.created_at DESC 
             LIMIT $perPage OFFSET $offset";
$posts = dbFetchAll($postsSQL, $params);

// Get all categories for filter
$categories = dbFetchAll("SELECT * FROM categories ORDER BY name");

// Get current category name
$currentCategoryName = '';
if ($categorySlug) {
    $currentCategory = dbFetchOne("SELECT name FROM categories WHERE slug = ?", [$categorySlug]);
    if ($currentCategory) {
        $currentCategoryName = $currentCategory['name'];
    }
}
?>

<div class="container">
    <div class="breadcrumbs">
        <ul>
            <li><a href="/">الرئيسية</a></li>
            <li>المدونة</li>
            <?php if ($currentCategoryName): ?>
                <li><?php echo escapeOutput($currentCategoryName); ?></li>
            <?php endif; ?>
        </ul>
    </div>
    
    <h1 style="margin-bottom: 2rem;">
        <?php 
        if ($currentCategoryName) {
            echo 'تصنيف: ' . escapeOutput($currentCategoryName);
        } elseif ($search) {
            echo 'نتائج البحث عن: ' . escapeOutput($search);
        } else {
            echo 'جميع المقالات';
        }
        ?>
    </h1>
    
    <div class="content-with-sidebar">
        <div class="main-column">
            
            <?php if ($posts): ?>
                <div class="posts-grid">
                    <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <div class="post-card-image">
                            <?php if ($post['featured_image']): ?>
                                <img src="<?php echo escapeOutput($post['featured_image']); ?>" alt="<?php echo escapeOutput($post['title']); ?>">
                            <?php else: ?>
                                📄
                            <?php endif; ?>
                        </div>
                        <div class="post-card-content">
                            <div class="post-card-meta">
                                <span>📅 <?php echo formatArabicDate($post['created_at']); ?></span>
                                <span>👁️ <?php echo $post['views_count']; ?> مشاهدة</span>
                            </div>
                            <h2 class="post-card-title">
                                <a href="/pages/single-post.php?slug=<?php echo escapeOutput($post['slug']); ?>">
                                    <?php echo escapeOutput($post['title']); ?>
                                </a>
                            </h2>
                            <p class="post-card-excerpt">
                                <?php echo getExcerpt($post['content'], 120); ?>
                            </p>
                            <div class="post-card-footer">
                                <?php if ($post['category_name']): ?>
                                <span class="category-badge"><?php echo escapeOutput($post['category_name']); ?></span>
                                <?php endif; ?>
                                <a href="/pages/single-post.php?slug=<?php echo escapeOutput($post['slug']); ?>" class="read-more">اقرأ المزيد ←</a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                
                <?php
                $baseUrl = '/pages/blog.php';
                if ($search) $baseUrl .= '?search=' . urlencode($search) . '&';
                if ($categorySlug) $baseUrl .= '?category=' . urlencode($categorySlug) . '&';
                echo getPagination($currentPage, $totalPosts, $perPage, rtrim($baseUrl, '?&'));
                ?>
                
            <?php else: ?>
                <div class="alert alert-info">
                    <p>لم يتم العثور على مقالات</p>
                </div>
            <?php endif; ?>
            
        </div>
        
        <aside class="sidebar">
            <!-- Search Widget -->
            <div class="sidebar-widget">
                <h3>🔍 البحث</h3>
                <form method="GET" action="/pages/blog.php" class="search-form">
                    <input type="text" name="search" placeholder="ابحث عن مقال..." value="<?php echo escapeOutput($search); ?>">
                    <button type="submit">بحث</button>
                </form>
            </div>
            
            <!-- Categories Widget -->
            <div class="sidebar-widget">
                <h3>📚 التصنيفات</h3>
                <ul>
                    <li><a href="/pages/blog.php" style="<?php echo empty($categorySlug) ? 'font-weight: bold; color: var(--primary-color);' : ''; ?>">جميع التصنيفات</a></li>
                    <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="/pages/blog.php?category=<?php echo escapeOutput($cat['slug']); ?>"
                           style="<?php echo $categorySlug === $cat['slug'] ? 'font-weight: bold; color: var(--primary-color);' : ''; ?>">
                            <?php echo escapeOutput($cat['name']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Popular Posts Widget -->
            <div class="sidebar-widget">
                <h3>🔥 الأكثر مشاهدة</h3>
                <ul>
                    <?php
                    $popularPosts = getPopularPosts(5);
                    foreach ($popularPosts as $popular):
                    ?>
                    <li>
                        <a href="/pages/single-post.php?slug=<?php echo escapeOutput($popular['slug']); ?>">
                            <?php echo escapeOutput($popular['title']); ?>
                        </a>
                        <small style="display: block; color: var(--text-light); margin-top: 0.25rem;">
                            👁️ <?php echo $popular['views_count']; ?> مشاهدة
                        </small>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Recent Posts Widget -->
            <div class="sidebar-widget">
                <h3>📌 أحدث المقالات</h3>
                <ul>
                    <?php
                    $recentPosts = getRecentPosts(5);
                    foreach ($recentPosts as $recent):
                    ?>
                    <li>
                        <a href="/pages/single-post.php?slug=<?php echo escapeOutput($recent['slug']); ?>">
                            <?php echo escapeOutput($recent['title']); ?>
                        </a>
                        <small style="display: block; color: var(--text-light); margin-top: 0.25rem;">
                            <?php echo timeAgo($recent['created_at']); ?>
                        </small>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
