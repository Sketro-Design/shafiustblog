<?php
$pageTitle = 'بساتيـن الجنّة - الصفحة الرئيسية';
$metaDescription = 'مدونة إسلامية تقدم مقالات في العقيدة والفقه والتزكية والقرآن الكريم';
$metaKeywords = 'إسلام، مدونة إسلامية، عقيدة، فقه، قرآن، حديث، تزكية، علم شرعي';

require_once __DIR__ . '/includes/header.php';

// Get featured posts
$featuredPosts = dbFetchAll(
    "SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_published = 1 AND p.is_featured = 1 
    ORDER BY p.created_at DESC 
    LIMIT 3"
);

// Get latest posts
$latestPosts = dbFetchAll(
    "SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_published = 1 
    ORDER BY p.created_at DESC 
    LIMIT 6"
);

// Get categories with post count
$categories = dbFetchAll(
    "SELECT c.*, COUNT(p.id) as post_count 
    FROM categories c 
    LEFT JOIN posts p ON c.id = p.category_id AND p.is_published = 1 
    GROUP BY c.id 
    ORDER BY c.name"
);

// Get statistics
$totalPosts = dbCount('posts', 'is_published = 1');
$totalCategories = dbCount('categories');
$totalPdfs = dbCount('pdfs');
?>

<div class="hero-section">
    <div class="container">
        <h1>مرحباً بكم في بساتيـن الجنّة</h1>
        <p>موقع إسلامي شامل يقدم مقالات في العقيدة والفقه والتزكية والقرآن الكريم</p>
        <p style="font-size: 1rem; margin-top: 1rem;">بقلم: محمّد شافع الهدوي</p>
    </div>
</div>

<div class="container">
    
    <?php if ($featuredPosts): ?>
    <section class="featured-posts">
        <h2 class="section-title">المقالات المميزة</h2>
        <div class="posts-grid">
            <?php foreach ($featuredPosts as $post): ?>
            <article class="post-card">
                <div class="post-card-image">
                    <?php if ($post['featured_image']): ?>
                        <img src="<?php echo escapeOutput($post['featured_image']); ?>" alt="<?php echo escapeOutput($post['title']); ?>">
                    <?php else: ?>
                        📖
                    <?php endif; ?>
                </div>
                <div class="post-card-content">
                    <div class="post-card-meta">
                        <span>📅 <?php echo formatArabicDate($post['created_at']); ?></span>
                        <span>👁️ <?php echo $post['views_count']; ?> مشاهدة</span>
                    </div>
                    <h3 class="post-card-title">
                        <a href="/pages/single-post.php?slug=<?php echo escapeOutput($post['slug']); ?>">
                            <?php echo escapeOutput($post['title']); ?>
                        </a>
                    </h3>
                    <p class="post-card-excerpt">
                        <?php echo getExcerpt($post['content'], 150); ?>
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
    </section>
    <?php endif; ?>
    
    <section class="latest-posts">
        <h2 class="section-title">أحدث المقالات</h2>
        <div class="posts-grid">
            <?php foreach ($latestPosts as $post): ?>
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
                    <h3 class="post-card-title">
                        <a href="/pages/single-post.php?slug=<?php echo escapeOutput($post['slug']); ?>">
                            <?php echo escapeOutput($post['title']); ?>
                        </a>
                    </h3>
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
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="/pages/blog.php" class="btn">عرض جميع المقالات</a>
        </div>
    </section>
    
    <section class="categories-section" style="margin-top: 3rem;">
        <h2 class="section-title">التصنيفات</h2>
        <div class="posts-grid">
            <?php foreach ($categories as $category): ?>
            <div class="post-card">
                <div class="post-card-content" style="text-align: center;">
                    <h3 class="post-card-title">
                        <a href="/pages/blog.php?category=<?php echo escapeOutput($category['slug']); ?>">
                            <?php echo escapeOutput($category['name']); ?>
                        </a>
                    </h3>
                    <p class="post-card-excerpt">
                        <?php echo escapeOutput($category['description'] ?? 'استكشف المقالات في هذا التصنيف'); ?>
                    </p>
                    <p style="color: var(--text-light); margin-top: 1rem;">
                        <?php echo $category['post_count']; ?> مقال
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <section class="stats-section" style="margin-top: 3rem; text-align: center;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
            <div style="background: var(--bg-color); padding: 2rem; border-radius: 8px; box-shadow: var(--shadow);">
                <h3 style="font-size: 3rem; color: var(--accent-color); margin: 0;"><?php echo $totalPosts; ?></h3>
                <p style="margin: 0.5rem 0 0;">مقال منشور</p>
            </div>
            <div style="background: var(--bg-color); padding: 2rem; border-radius: 8px; box-shadow: var(--shadow);">
                <h3 style="font-size: 3rem; color: var(--accent-color); margin: 0;"><?php echo $totalCategories; ?></h3>
                <p style="margin: 0.5rem 0 0;">تصنيف</p>
            </div>
            <div style="background: var(--bg-color); padding: 2rem; border-radius: 8px; box-shadow: var(--shadow);">
                <h3 style="font-size: 3rem; color: var(--accent-color); margin: 0;"><?php echo $totalPdfs; ?></h3>
                <p style="margin: 0.5rem 0 0;">ملف PDF</p>
            </div>
        </div>
    </section>
    
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
