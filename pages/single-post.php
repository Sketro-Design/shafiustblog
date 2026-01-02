<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/security.php';

startSecureSession();

// Get post slug from URL
$slug = isset($_GET['slug']) ? sanitizeInput($_GET['slug']) : '';

if (!$slug) {
    header('Location: /pages/blog.php');
    exit;
}

// Fetch post with category and PDF info
$post = dbFetchOne(
    "SELECT p.*, c.name as category_name, c.slug as category_slug, 
            pdf.id as pdf_id, pdf.title as pdf_title, pdf.file_path as pdf_path, 
            pdf.size as pdf_size, pdf.description as pdf_description
     FROM posts p 
     LEFT JOIN categories c ON p.category_id = c.id 
     LEFT JOIN pdfs pdf ON p.pdf_id = pdf.id 
     WHERE p.slug = ? AND p.is_published = 1",
    [$slug]
);

if (!$post) {
    header('HTTP/1.0 404 Not Found');
    echo '404 - المقال غير موجود';
    exit;
}

// Increment views
incrementPostViews($post['id']);

// Get post tags
$tags = dbFetchAll(
    "SELECT t.* FROM tags t 
     INNER JOIN post_tags pt ON t.id = pt.tag_id 
     WHERE pt.post_id = ?",
    [$post['id']]
);

// Get related posts
$relatedPosts = getRelatedPosts($post['id'], $post['category_id'], 3);

// SEO Meta Data
$pageTitle = $post['meta_title'] ?: $post['title'];
$metaDescription = $post['meta_description'] ?: getExcerpt($post['content'], 160);
$metaKeywords = $post['meta_keywords'] ?: implode(', ', array_column($tags, 'name'));
$ogType = 'article';
$ogImage = $post['featured_image'] ?: '/uploads/images/default-og-image.jpg';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Schema.org JSON-LD for Blog Post -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "<?php echo escapeOutput($post['title']); ?>",
  "description": "<?php echo escapeOutput($metaDescription); ?>",
  "author": {
    "@type": "Person",
    "name": "محمّد شافع الهدوي"
  },
  "datePublished": "<?php echo date('c', strtotime($post['created_at'])); ?>",
  "dateModified": "<?php echo date('c', strtotime($post['updated_at'])); ?>",
  "publisher": {
    "@type": "Organization",
    "name": "بساتيـن الجنّة",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo getBaseURL(); ?>/uploads/images/logo.png"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?php echo getCurrentURL(); ?>"
  },
  "articleSection": "<?php echo escapeOutput($post['category_name']); ?>",
  "keywords": "<?php echo escapeOutput($metaKeywords); ?>"
}
</script>

<div class="container">
    <!-- Breadcrumbs with Schema.org markup -->
    <nav class="breadcrumbs" aria-label="breadcrumb">
        <ul itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="/" itemprop="item"><span itemprop="name">الرئيسية</span></a>
                <meta itemprop="position" content="1" />
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="/pages/blog.php" itemprop="item"><span itemprop="name">المدونة</span></a>
                <meta itemprop="position" content="2" />
            </li>
            <?php if ($post['category_name']): ?>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="/pages/blog.php?category=<?php echo escapeOutput($post['category_slug']); ?>" itemprop="item">
                    <span itemprop="name"><?php echo escapeOutput($post['category_name']); ?></span>
                </a>
                <meta itemprop="position" content="3" />
            </li>
            <?php endif; ?>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <span itemprop="name"><?php echo escapeOutput($post['title']); ?></span>
                <meta itemprop="position" content="4" />
            </li>
        </ul>
    </nav>
    
    <div class="content-with-sidebar">
        <article class="single-post">
            <header class="post-header">
                <h1 class="post-title"><?php echo escapeOutput($post['title']); ?></h1>
                
                <div class="post-meta">
                    <?php if ($post['category_name']): ?>
                    <span class="category-badge"><?php echo escapeOutput($post['category_name']); ?></span>
                    <?php endif; ?>
                    <span>📅 <?php echo formatArabicDate($post['created_at']); ?></span>
                    <span>👁️ <?php echo $post['views_count']; ?> مشاهدة</span>
                    <span>✍️ محمّد شافع الهدوي</span>
                </div>
                
                <?php if ($tags): ?>
                <div style="margin-top: 1rem;">
                    <strong>الوسوم: </strong>
                    <?php foreach ($tags as $tag): ?>
                        <a href="/pages/blog.php?tag=<?php echo escapeOutput($tag['slug']); ?>" 
                           style="display: inline-block; padding: 0.25rem 0.75rem; background: var(--bg-light); border-radius: 4px; margin: 0.25rem; font-size: 0.875rem;">
                            #<?php echo escapeOutput($tag['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </header>
            
            <?php if ($post['featured_image']): ?>
            <div style="margin: 2rem 0;">
                <img src="<?php echo escapeOutput($post['featured_image']); ?>" 
                     alt="<?php echo escapeOutput($post['title']); ?>" 
                     style="width: 100%; border-radius: 8px;">
            </div>
            <?php endif; ?>
            
            <div class="post-content">
                <?php echo $post['content']; // Content is already HTML from TinyMCE ?>
            </div>
            
            <?php if ($post['pdf_id']): ?>
            <div class="pdf-download-box">
                <h3>📥 تحميل ملف PDF</h3>
                <p><?php echo escapeOutput($post['pdf_title']); ?></p>
                <?php if ($post['pdf_description']): ?>
                    <p style="font-size: 0.95rem; opacity: 0.9;"><?php echo escapeOutput($post['pdf_description']); ?></p>
                <?php endif; ?>
                <p style="font-size: 0.875rem; margin-bottom: 1.5rem;">
                    الحجم: <?php echo formatFileSize($post['pdf_size']); ?> | 
                    التحميلات: <?php echo getDownloadCount($post['pdf_id']); ?>
                </p>
                <a href="/download.php?pdf=<?php echo $post['pdf_id']; ?>&post=<?php echo $post['id']; ?>" 
                   class="download-btn" target="_blank">
                    تحميل الملف
                </a>
            </div>
            <?php endif; ?>
            
            <footer class="post-footer" style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid var(--border-color);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <strong>شارك المقال:</strong>
                        <div style="margin-top: 0.5rem;">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(getCurrentURL()); ?>" 
                               target="_blank" style="margin-left: 0.5rem;">Facebook</a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(getCurrentURL()); ?>&text=<?php echo urlencode($post['title']); ?>" 
                               target="_blank" style="margin-left: 0.5rem;">Twitter</a>
                            <a href="https://wa.me/?text=<?php echo urlencode($post['title'] . ' - ' . getCurrentURL()); ?>" 
                               target="_blank">WhatsApp</a>
                        </div>
                    </div>
                </div>
            </footer>
        </article>
        
        <?php if ($relatedPosts): ?>
        <section style="margin-top: 3rem;">
            <h2 class="section-title">مقالات ذات صلة</h2>
            <div class="posts-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                <?php foreach ($relatedPosts as $related): ?>
                <article class="post-card">
                    <div class="post-card-image" style="height: 150px; font-size: 2rem;">
                        <?php if ($related['featured_image']): ?>
                            <img src="<?php echo escapeOutput($related['featured_image']); ?>" alt="<?php echo escapeOutput($related['title']); ?>">
                        <?php else: ?>
                            📄
                        <?php endif; ?>
                    </div>
                    <div class="post-card-content">
                        <h3 class="post-card-title" style="font-size: 1.25rem;">
                            <a href="/pages/single-post.php?slug=<?php echo escapeOutput($related['slug']); ?>">
                                <?php echo escapeOutput($related['title']); ?>
                            </a>
                        </h3>
                        <div style="margin-top: 1rem;">
                            <a href="/pages/single-post.php?slug=<?php echo escapeOutput($related['slug']); ?>" class="read-more">اقرأ المزيد ←</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
        
        <aside class="sidebar">
            <!-- Author Widget -->
            <div class="sidebar-widget">
                <h3>✍️ الكاتب</h3>
                <p><strong>محمّد شافع الهدوي</strong></p>
                <p style="font-size: 0.9rem; line-height: 1.6;">كاتب ومدون إسلامي مهتم بنشر العلم الشرعي والموعظة الحسنة</p>
            </div>
            
            <!-- Recent Posts -->
            <div class="sidebar-widget">
                <h3>📌 أحدث المقالات</h3>
                <ul>
                    <?php
                    $recentPosts = getRecentPosts(5);
                    foreach ($recentPosts as $recent):
                        if ($recent['id'] != $post['id']):
                    ?>
                    <li>
                        <a href="/pages/single-post.php?slug=<?php echo escapeOutput($recent['slug']); ?>">
                            <?php echo escapeOutput($recent['title']); ?>
                        </a>
                        <small style="display: block; color: var(--text-light); margin-top: 0.25rem;">
                            <?php echo timeAgo($recent['created_at']); ?>
                        </small>
                    </li>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </ul>
            </div>
            
            <!-- Categories -->
            <div class="sidebar-widget">
                <h3>📚 التصنيفات</h3>
                <ul>
                    <?php
                    $categories = dbFetchAll("SELECT * FROM categories ORDER BY name LIMIT 5");
                    foreach ($categories as $cat):
                    ?>
                    <li>
                        <a href="/pages/blog.php?category=<?php echo escapeOutput($cat['slug']); ?>">
                            <?php echo escapeOutput($cat['name']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
