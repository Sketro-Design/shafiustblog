<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$pdfId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$pdfId) {
    header('Location: /admin/pdfs.php');
    exit;
}

$pdf = getPDFById($pdo, $pdfId);

if (!$pdf) {
    header('Location: /admin/pdfs.php');
    exit;
}

$pageTitle = 'تعديل ملف PDF';

$categories = getAllCategories($pdo);

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'خطأ في التحقق من الطلب';
    } else {
        $titleAr = sanitizeInput($_POST['title_ar'] ?? '');
        $descriptionAr = sanitizeInput($_POST['description_ar'] ?? '');
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        
        if (empty($titleAr)) $errors[] = 'العنوان مطلوب';
        
        if (empty($errors)) {
            $stmt = $pdo->prepare("
                UPDATE pdfs SET
                    title_ar = ?, description_ar = ?, category_id = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $stmt->execute([$titleAr, $descriptionAr, $categoryId, $pdfId]);
            
            $success = 'تم تحديث الملف بنجاح';
            
            $stmt = $pdo->prepare("SELECT p.*, c.name_ar as category_name FROM pdfs p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
            $stmt->execute([$pdfId]);
            $pdf = $stmt->fetch();
        }
    }
}

include 'header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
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
            <label for="title_ar">عنوان الملف *</label>
            <input type="text" id="title_ar" name="title_ar" required value="<?php echo htmlspecialchars($pdf['title_ar']); ?>">
        </div>
        
        <div class="form-group">
            <label for="description_ar">الوصف</label>
            <textarea id="description_ar" name="description_ar" rows="3"><?php echo htmlspecialchars($pdf['description_ar'] ?? ''); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="category_id">القسم</label>
            <select id="category_id" name="category_id">
                <option value="">بدون قسم</option>
                <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>" <?php echo $pdf['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name_ar']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="background: var(--bg-light); padding: 1rem; border-radius: 5px; margin: 1rem 0;">
            <strong>معلومات الملف:</strong><br>
            اسم الملف: <?php echo htmlspecialchars($pdf['file_name']); ?><br>
            الحجم: <?php echo formatFileSize($pdf['file_size']); ?><br>
            التحميلات: <?php echo number_format($pdf['download_count']); ?><br>
            <a href="/download.php?id=<?php echo $pdf['id']; ?>" class="btn btn-outline btn-small" style="margin-top: 0.5rem;">تحميل الملف</a>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">💾 حفظ التعديلات</button>
            <a href="/admin/pdfs.php" class="btn btn-outline">إلغاء</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
