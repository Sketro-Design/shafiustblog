<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $postId > 0;

$pageTitle = $isEdit ? 'تعديل المقالة' : 'مقالة جديدة';

$post = null;
if ($isEdit) {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$postId]);
    $post = $stmt->fetch();
    
    if (!$post) {
        header('Location: /admin/posts.php');
        exit;
    }
}

$categories = getAllCategories($pdo);

$stmt = $pdo->query("SELECT * FROM pdfs ORDER BY title_ar ASC");
$pdfs = $stmt->fetchAll();

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'خطأ في التحقق من الطلب';
    } else {
        $titleAr = sanitizeInput($_POST['title_ar'] ?? '');
        $slug = sanitizeInput($_POST['slug'] ?? '');
        $contentAr = $_POST['content_ar'] ?? '';
        $excerptAr = sanitizeInput($_POST['excerpt_ar'] ?? '');
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $pdfId = !empty($_POST['pdf_id']) ? (int)$_POST['pdf_id'] : null;
        $status = in_array($_POST['status'], ['draft', 'published']) ? $_POST['status'] : 'draft';
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $metaTitleAr = sanitizeInput($_POST['meta_title_ar'] ?? '');
        $metaDescriptionAr = sanitizeInput($_POST['meta_description_ar'] ?? '');
        
        if (empty($titleAr)) $errors[] = 'العنوان مطلوب';
        if (empty($slug)) {
            $slug = createSlug($titleAr);
        }
        if (empty($contentAr)) $errors[] = 'المحتوى مطلوب';
        
        $slugCheckSql = "SELECT id FROM posts WHERE slug = ?";
        $slugCheckParams = [$slug];
        if ($isEdit) {
            $slugCheckSql .= " AND id != ?";
            $slugCheckParams[] = $postId;
        }
        $stmt = $pdo->prepare($slugCheckSql);
        $stmt->execute($slugCheckParams);
        if ($stmt->fetch()) {
            $errors[] = 'الرابط المختصر (Slug) مستخدم بالفعل';
        }
        
        if (empty($errors)) {
            if ($isEdit) {
                $stmt = $pdo->prepare("
                    UPDATE posts SET
                        title_ar = ?, slug = ?, content_ar = ?, excerpt_ar = ?,
                        category_id = ?, pdf_id = ?, status = ?, is_featured = ?,
                        meta_title_ar = ?, meta_description_ar = ?,
                        published_at = ?,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $publishedAt = $status == 'published' ? ($post['published_at'] ?? date('Y-m-d H:i:s')) : null;
                $stmt->execute([
                    $titleAr, $slug, $contentAr, $excerptAr,
                    $categoryId, $pdfId, $status, $isFeatured,
                    $metaTitleAr, $metaDescriptionAr, $publishedAt,
                    $postId
                ]);
                $success = 'تم تحديث المقالة بنجاح';
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO posts (
                        title_ar, slug, content_ar, excerpt_ar, category_id, pdf_id,
                        author_id, status, is_featured, meta_title_ar, meta_description_ar,
                        published_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $publishedAt = $status == 'published' ? date('Y-m-d H:i:s') : null;
                $stmt->execute([
                    $titleAr, $slug, $contentAr, $excerptAr, $categoryId, $pdfId,
                    $_SESSION['user_id'], $status, $isFeatured, $metaTitleAr, $metaDescriptionAr,
                    $publishedAt
                ]);
                $postId = $pdo->lastInsertId();
                $success = 'تم إنشاء المقالة بنجاح';
            }
            
            generateSitemap($pdo);
            
            $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
            $stmt->execute([$postId]);
            $post = $stmt->fetch();
        }
    }
}

include 'header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success">
    <?php echo $success; ?>
    <?php if ($post && $post['status'] == 'published'): ?>
    - <a href="/post.php?slug=<?php echo $post['slug']; ?>" target="_blank" style="color: inherit; text-decoration: underline;">عرض المقالة</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <strong>خطأ!</strong>
    <ul style="margin: 0.5rem 0 0 0; padding-right: 1.5rem;">
        <?php foreach ($errors as $error): ?>
        <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="admin-card">
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="title_ar">عنوان المقالة *</label>
            <input type="text" id="title_ar" name="title_ar" required value="<?php echo htmlspecialchars($post['title_ar'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="slug">الرابط المختصر (Slug) *</label>
            <input type="text" id="slug" name="slug" value="<?php echo htmlspecialchars($post['slug'] ?? ''); ?>">
            <small>اتركه فارغاً للإنشاء التلقائي من العنوان</small>
        </div>
        
        <div class="form-group">
            <label for="excerpt_ar">المقتطف</label>
            <textarea id="excerpt_ar" name="excerpt_ar" rows="3"><?php echo htmlspecialchars($post['excerpt_ar'] ?? ''); ?></textarea>
            <small>ملخص قصير للمقالة (اختياري)</small>
        </div>
        
        <div class="form-group">
            <label for="content_ar">محتوى المقالة *</label>
            <textarea id="content_ar" name="content_ar" rows="15" required style="font-family: 'Amiri', 'Tajawal', serif; font-size: 1.1rem; line-height: 2;"><?php echo htmlspecialchars($post['content_ar'] ?? ''); ?></textarea>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="category_id">القسم</label>
                <select id="category_id" name="category_id">
                    <option value="">بدون قسم</option>
                    <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo ($post['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name_ar']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="pdf_id">ملف PDF مرفق</label>
                <select id="pdf_id" name="pdf_id">
                    <option value="">بدون ملف</option>
                    <?php foreach ($pdfs as $pdf): ?>
                    <option value="<?php echo $pdf['id']; ?>" <?php echo ($post['pdf_id'] ?? '') == $pdf['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($pdf['title_ar']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="status">الحالة</label>
                <select id="status" name="status">
                    <option value="draft" <?php echo ($post['status'] ?? 'draft') == 'draft' ? 'selected' : ''; ?>>مسودة</option>
                    <option value="published" <?php echo ($post['status'] ?? '') == 'published' ? 'selected' : ''; ?>>منشور</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_featured" value="1" <?php echo ($post['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                    مقالة مميزة
                </label>
            </div>
        </div>
        
        <hr style="margin: 2rem 0;">
        
        <h3 style="margin-bottom: 1rem;">إعدادات SEO</h3>
        
        <div class="form-group">
            <label for="meta_title_ar">عنوان SEO</label>
            <input type="text" id="meta_title_ar" name="meta_title_ar" value="<?php echo htmlspecialchars($post['meta_title_ar'] ?? ''); ?>">
            <small>اتركه فارغاً لاستخدام عنوان المقالة</small>
        </div>
        
        <div class="form-group">
            <label for="meta_description_ar">وصف SEO</label>
            <textarea id="meta_description_ar" name="meta_description_ar" rows="2"><?php echo htmlspecialchars($post['meta_description_ar'] ?? ''); ?></textarea>
            <small>اتركه فارغاً لاستخدام المقتطف (الحد الأقصى 160 حرف)</small>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">💾 حفظ</button>
            <a href="/admin/posts.php" class="btn btn-outline">إلغاء</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
