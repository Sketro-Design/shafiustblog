<?php
require_once 'config.php';
require_once 'includes/functions.php';

$slug = isset($_GET['slug']) ? sanitizeInput($_GET['slug']) : '';

if (empty($slug)) {
    header('Location: /blog.php');
    exit;
}

$post = getPostBySlug($pdo, $slug);

if (!$post) {
    header('HTTP/1.0 404 Not Found');
    include '404.php';
    exit;
}

incrementPostViews($pdo, $post['id']);

$relatedPosts = getRelatedPosts($pdo, $post['id'], $post['category_id'], 3);

$pageTitle = $post['meta_title_ar'] ?? $post['title_ar'];
$metaDescription = $post['meta_description_ar'] ?? truncateText(strip_tags($post['excerpt_ar'] ?? $post['content_ar']), 160);
$ogType = 'article';
$ogImage = $post['featured_image'] ? SITE_URL . $post['featured_image'] : null;

include 'includes/header.php';
?>

<article class="post-single">
    <div class="container">
        <header class="post-single-header">
            <?php if ($post['category_name']): ?>
            <a href="/blog.php?category=<?php echo $post['category_id']; ?>" class="post-category">
                <?php echo htmlspecialchars($post['category_name']); ?>
            </a>
            <?php endif; ?>
            
            <h1 class="post-single-title"><?php echo htmlspecialchars($post['title_ar']); ?></h1>
            
            <div class="post-meta" style="justify-content: flex-start; gap: 2rem;">
                <?php if ($post['author_name']): ?>
                <span>✍️ <?php echo htmlspecialchars($post['author_name']); ?></span>
                <?php endif; ?>
                <span>📅 <?php echo formatDate($post['published_at']); ?></span>
                <span>👁️ <?php echo number_format($post['views']); ?> مشاهدة</span>
            </div>
        </header>
        
        <?php if ($post['featured_image']): ?>
        <div style="margin: 2rem 0;">
            <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title_ar']); ?>" style="width: 100%; border-radius: 10px;">
        </div>
        <?php endif; ?>
        
        <?php if ($post['excerpt_ar']): ?>
        <div style="background: var(--bg-light); padding: 1.5rem; border-right: 4px solid var(--secondary-color); margin: 2rem 0; font-size: 1.15rem; line-height: 1.8;">
            <?php echo nl2br(htmlspecialchars($post['excerpt_ar'])); ?>
        </div>
        <?php endif; ?>
        
        <div class="post-single-content">
            <?php echo nl2br($post['content_ar']); ?>
        </div>
        
        <?php if ($post['pdf_id'] && $post['pdf_path']): ?>
        <div class="post-pdf-attachment">
            <h3>📄 ملف PDF مرفق</h3>
            <p><?php echo htmlspecialchars($post['pdf_title']); ?></p>
            <a href="/download.php?id=<?php echo $post['pdf_id']; ?>&post=<?php echo $post['id']; ?>" class="btn btn-success" style="margin-top: 1rem;">
                تحميل الملف
            </a>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($relatedPosts)): ?>
        <div class="related-posts">
            <h3>مقالات ذات صلة</h3>
            <div class="posts-grid">
                <?php foreach ($relatedPosts as $relatedPost): ?>
                <article class="post-card">
                    <?php if ($relatedPost['featured_image']): ?>
                    <img src="<?php echo htmlspecialchars($relatedPost['featured_image']); ?>" alt="<?php echo htmlspecialchars($relatedPost['title_ar']); ?>" class="post-card-image">
                    <?php else: ?>
                    <div class="post-card-image" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);"></div>
                    <?php endif; ?>
                    
                    <div class="post-card-content">
                        <h3 class="post-title">
                            <a href="/post.php?slug=<?php echo htmlspecialchars($relatedPost['slug']); ?>">
                                <?php echo htmlspecialchars($relatedPost['title_ar']); ?>
                            </a>
                        </h3>
                        
                        <?php if ($relatedPost['excerpt_ar']): ?>
                        <p class="post-excerpt"><?php echo truncateText(htmlspecialchars($relatedPost['excerpt_ar']), 100); ?></p>
                        <?php endif; ?>
                        
                        <div class="post-meta">
                            <span>👁️ <?php echo number_format($relatedPost['views']); ?></span>
                            <span><?php echo formatDate($relatedPost['published_at']); ?></span>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div style="margin-top: 3rem; text-align: center;">
            <a href="/blog.php" class="btn btn-outline">العودة إلى المدونة</a>
        </div>
    </div>
</article>

<?php include 'includes/footer.php'; ?>
