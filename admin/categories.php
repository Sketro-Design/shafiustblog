<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'إدارة الأقسام';

$success = '';
$errors = [];

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'تم حذف القسم بنجاح';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'خطأ في التحقق من الطلب';
    } else {
        $nameAr = sanitizeInput($_POST['name_ar'] ?? '');
        $slug = sanitizeInput($_POST['slug'] ?? '');
        $descriptionAr = sanitizeInput($_POST['description_ar'] ?? '');
        
        if (empty($nameAr)) $errors[] = 'اسم القسم مطلوب';
        if (empty($slug)) $slug = createSlug($nameAr);
        
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            $errors[] = 'الرابط المختصر مستخدم بالفعل';
        }
        
        if (empty($errors)) {
            $stmt = $pdo->prepare("INSERT INTO categories (name_ar, slug, description_ar) VALUES (?, ?, ?)");
            $stmt->execute([$nameAr, $slug, $descriptionAr]);
            $success = 'تم إضافة القسم بنجاح';
        }
    }
}

$categories = getAllCategories($pdo);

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

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div class="admin-card">
        <h2 style="margin-bottom: 1.5rem;">إضافة قسم جديد</h2>
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="name_ar">اسم القسم *</label>
                <input type="text" id="name_ar" name="name_ar" required>
            </div>
            
            <div class="form-group">
                <label for="slug">الرابط المختصر</label>
                <input type="text" id="slug" name="slug">
                <small>اتركه فارغاً للإنشاء التلقائي</small>
            </div>
            
            <div class="form-group">
                <label for="description_ar">الوصف</label>
                <textarea id="description_ar" name="description_ar" rows="3"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">➕ إضافة القسم</button>
        </form>
    </div>
    
    <div class="admin-card">
        <h2 style="margin-bottom: 1.5rem;">الأقسام الحالية (<?php echo count($categories); ?>)</h2>
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>القسم</th>
                        <th>Slug</th>
                        <th>المقالات</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($category['name_ar']); ?></strong></td>
                        <td><?php echo htmlspecialchars($category['slug']); ?></td>
                        <td>
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
                            $stmt->execute([$category['id']]);
                            echo number_format($stmt->fetchColumn());
                            ?>
                        </td>
                        <td>
                            <a href="/blog.php?category=<?php echo $category['id']; ?>" target="_blank" class="btn btn-outline btn-small">عرض</a>
                            <a href="?delete=<?php echo $category['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')" class="btn btn-danger btn-small">حذف</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
