<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'رفع ملف PDF';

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
        if (empty($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] === UPLOAD_ERR_NO_FILE) {
            $errors[] = 'يرجى اختيار ملف PDF';
        }
        
        if (empty($errors) && isset($_FILES['pdf_file'])) {
            $uploadResult = uploadPDF($_FILES['pdf_file']);
            
            if ($uploadResult['success']) {
                $stmt = $pdo->prepare("
                    INSERT INTO pdfs (title_ar, description_ar, file_name, file_path, file_size, category_id, uploaded_by)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $titleAr,
                    $descriptionAr,
                    $uploadResult['file_name'],
                    $uploadResult['file_path'],
                    $uploadResult['file_size'],
                    $categoryId,
                    $_SESSION['user_id']
                ]);
                
                $success = 'تم رفع الملف بنجاح';
            } else {
                $errors = $uploadResult['errors'];
            }
        }
    }
}

include 'header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success">
    <?php echo $success; ?> - <a href="/admin/pdfs.php" style="color: inherit; text-decoration: underline;">عرض جميع الملفات</a>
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
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <div class="form-group">
            <label for="title_ar">عنوان الملف *</label>
            <input type="text" id="title_ar" name="title_ar" required value="<?php echo htmlspecialchars($_POST['title_ar'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="description_ar">الوصف</label>
            <textarea id="description_ar" name="description_ar" rows="3"><?php echo htmlspecialchars($_POST['description_ar'] ?? ''); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="category_id">القسم</label>
            <select id="category_id" name="category_id">
                <option value="">بدون قسم</option>
                <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>" <?php echo ($_POST['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name_ar']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="pdf_file">ملف PDF *</label>
            <input type="file" id="pdf_file" name="pdf_file" accept=".pdf" required>
            <small>الحد الأقصى لحجم الملف: 10 ميجابايت</small>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">⬆️ رفع الملف</button>
            <a href="/admin/pdfs.php" class="btn btn-outline">إلغاء</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
