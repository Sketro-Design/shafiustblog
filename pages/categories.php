<?php
$pageTitle = 'التصنيفات - بساتيـن الجنّة';
$metaDescription = 'تصفح جميع تصنيفات المدونة الإسلامية';

require_once __DIR__ . '/../includes/header.php';

// Get all categories with post count
$categories = dbFetchAll(
    "SELECT c.*, COUNT(p.id) as post_count 
    FROM categories c 
    LEFT JOIN posts p ON c.id = p.category_id AND p.is_published = 1 
    GROUP BY c.id 
    ORDER BY c.name"
);
?>

<div class="container">
    <div class="breadcrumbs">
        <ul>
            <li><a href="/">الرئيسية</a></li>
            <li>التصنيفات</li>
        </ul>
    </div>
    
    <h1 style="margin-bottom: 2rem;">📚 التصنيفات</h1>
    
    <div class="posts-grid">
        <?php foreach ($categories as $category): ?>
        <div class="post-card">
            <div class="post-card-image" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                <span style="font-size: 4rem;">📂</span>
            </div>
            <div class="post-card-content">
                <h2 class="post-card-title">
                    <a href="/pages/blog.php?category=<?php echo escapeOutput($category['slug']); ?>">
                        <?php echo escapeOutput($category['name']); ?>
                    </a>
                </h2>
                <?php if ($category['description']): ?>
                <p class="post-card-excerpt">
                    <?php echo escapeOutput($category['description']); ?>
                </p>
                <?php endif; ?>
                <div class="post-card-footer">
                    <span style="color: var(--text-light);">
                        <?php echo $category['post_count']; ?> مقال
                    </span>
                    <a href="/pages/blog.php?category=<?php echo escapeOutput($category['slug']); ?>" class="read-more">
                        عرض المقالات ←
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
