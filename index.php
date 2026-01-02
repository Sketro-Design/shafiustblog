<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'الرئيسية';
$metaDescription = 'مدونة عربية متخصصة في نشر المقالات الأكاديمية والثقافية والعلمية مع مكتبة ملفات PDF';

$featuredPosts = getFeaturedPosts($pdo, 3);
$latestPosts = getPosts($pdo, 6);
$popularPDFs = getPopularPDFs($pdo, 4);
$categories = getAllCategories($pdo);

$stmt = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'");
$totalPosts = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM pdfs");
$totalPDFs = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(download_count) FROM pdfs");
$totalDownloads = $stmt->fetchColumn();

include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <h1>مرحباً بك في المدونة العربية</h1>
        <p>منصة متخصصة في نشر المقالات الأكاديمية والثقافية والعلمية باللغة العربية</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number"><?php echo number_format($totalPosts); ?></span>
                <span class="stat-label">مقالة منشورة</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo number_format($totalPDFs); ?></span>
                <span class="stat-label">ملف PDF</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo number_format($totalDownloads); ?></span>
                <span class="stat-label">تحميل</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo count($categories); ?></span>
                <span class="stat-label">قسم</span>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($featuredPosts)): ?>
<section class="section" style="background: var(--bg-light);">
    <div class="container">
        <h2 class="section-title">المقالات المميزة</h2>
        <div class="posts-grid">
            <?php foreach ($featuredPosts as $post): ?>
            <article class="post-card">
                <?php if ($post['featured_image']): ?>
                <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title_ar']); ?>" class="post-card-image">
                <?php else: ?>
                <div class="post-card-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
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
                    <p class="post-excerpt"><?php echo truncateText(htmlspecialchars($post['excerpt_ar']), 120); ?></p>
                    <?php endif; ?>
                    
                    <div class="post-meta">
                        <span>👁️ <?php echo number_format($post['views']); ?> مشاهدة</span>
                        <span><?php echo formatDate($post['published_at']); ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title">أحدث المقالات</h2>
        <div class="posts-grid">
            <?php foreach ($latestPosts as $post): ?>
            <article class="post-card">
                <?php if ($post['featured_image']): ?>
                <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title_ar']); ?>" class="post-card-image">
                <?php else: ?>
                <div class="post-card-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);"></div>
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
                    <p class="post-excerpt"><?php echo truncateText(htmlspecialchars($post['excerpt_ar']), 120); ?></p>
                    <?php endif; ?>
                    
                    <div class="post-meta">
                        <span>👁️ <?php echo number_format($post['views']); ?> مشاهدة</span>
                        <span><?php echo formatDate($post['published_at']); ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="/blog.php" class="btn btn-primary">عرض جميع المقالات</a>
        </div>
    </div>
</section>

<?php if (!empty($popularPDFs)): ?>
<section class="section" style="background: var(--bg-light);">
    <div class="container">
        <h2 class="section-title">ملفات PDF الأكثر تحميلاً</h2>
        <div class="posts-grid">
            <?php foreach ($popularPDFs as $pdf): ?>
            <article class="pdf-card">
                <div class="pdf-icon">📄</div>
                <h3 class="pdf-title"><?php echo htmlspecialchars($pdf['title_ar']); ?></h3>
                <?php if ($pdf['description_ar']): ?>
                <p class="pdf-description"><?php echo truncateText(htmlspecialchars($pdf['description_ar']), 80); ?></p>
                <?php endif; ?>
                <div class="pdf-meta">
                    <span>⬇️ <?php echo number_format($pdf['download_count']); ?></span>
                    <a href="/download.php?id=<?php echo $pdf['id']; ?>" class="btn btn-success">تحميل</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="/pdf-library.php" class="btn btn-primary">عرض مكتبة PDF الكاملة</a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title">التصنيفات</h2>
        <div class="posts-grid">
            <?php foreach ($categories as $category): ?>
            <article class="post-card">
                <div class="post-card-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    📚
                </div>
                <div class="post-card-content">
                    <h3 class="post-title">
                        <a href="/blog.php?category=<?php echo $category['id']; ?>">
                            <?php echo htmlspecialchars($category['name_ar']); ?>
                        </a>
                    </h3>
                    <?php if ($category['description_ar']): ?>
                    <p class="post-excerpt"><?php echo htmlspecialchars($category['description_ar']); ?></p>
                    <?php endif; ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ? AND status = 'published'");
                    $stmt->execute([$category['id']]);
                    $postCount = $stmt->fetchColumn();
                    ?>
                    <div class="post-meta">
                        <span><?php echo $postCount; ?> مقالة</span>
                        <a href="/blog.php?category=<?php echo $category['id']; ?>" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.9rem;">تصفح</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
