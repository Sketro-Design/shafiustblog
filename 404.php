<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'الصفحة غير موجودة - 404';
$metaDescription = 'الصفحة المطلوبة غير موجودة';

http_response_code(404);

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="no-results">
            <div class="no-results-icon" style="font-size: 6rem;">❌</div>
            <h1 style="font-size: 3rem; color: var(--primary-color);">404</h1>
            <h2>الصفحة غير موجودة</h2>
            <p>عذراً، الصفحة التي تبحث عنها غير موجودة أو تم نقلها</p>
            <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem;">
                <a href="/" class="btn btn-primary">العودة للرئيسية</a>
                <a href="/blog.php" class="btn btn-outline">تصفح المدونة</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
