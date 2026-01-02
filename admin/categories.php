<?php
$pageTitle = 'إدارة التصنيفات';
require_once __DIR__ . '/includes/admin-header.php';

$action = $_GET['action'] ?? 'list';
$catId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle Delete
if ($action === 'delete' && $catId > 0) {
    dbQuery("DELETE FROM categories WHERE id = ?", [$catId]);
    setFlashMessage('تم حذف التصنيف بنجاح', 'success');
    header('Location: /admin/categories.php');
    exit;
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'edit'])) {
    if (verifyCSRFToken($_POST['csrf_token'])) {
        $name = sanitizeInput($_POST['name']);
        $slug = !empty($_POST['slug']) ? generateSlug($_POST['slug']) : generateSlug($name);
        $description = sanitizeInput($_POST['description']);
        
        if ($action === 'add') {
            dbQuery("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)", [$name, $slug, $description]);
            setFlashMessage('تم إضافة التصنيف بنجاح', 'success');
        } else {
            dbQuery("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?", [$name, $slug, $description, $catId]);
            setFlashMessage('تم تحديث التصنيف بنجاح', 'success');
        }
        header('Location: /admin/categories.php');
        exit;
    }
}

if ($action === 'list') {
    $categories = dbFetchAll("SELECT c.*, COUNT(p.id) as post_count FROM categories c LEFT JOIN posts p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name");
    ?>
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">جميع التصنيفات (<?php echo count($categories); ?>)</h2>
            <a href="/admin/categories.php?action=add" class="btn">➕ إضافة تصنيف</a>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>الاسم</th>
                    <th>Slug</th>
                    <th>عدد المقالات</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><strong><?php echo escapeOutput($cat['name']); ?></strong></td>
                    <td><?php echo escapeOutput($cat['slug']); ?></td>
                    <td><?php echo $cat['post_count']; ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="/admin/categories.php?action=edit&id=<?php echo $cat['id']; ?>" class="btn btn-sm">تعديل</a>
                            <a href="/admin/categories.php?action=delete&id=<?php echo $cat['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('هل أنت متأكد من حذف هذا التصنيف؟');">حذف</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

if (in_array($action, ['add', 'edit'])) {
    $category = $action === 'edit' ? dbFetchOne("SELECT * FROM categories WHERE id = ?", [$catId]) : null;
    ?>
    <div class="admin-card">
        <h2><?php echo $action === 'add' ? '➕ إضافة تصنيف' : '✏️ تعديل التصنيف'; ?></h2>
        <form method="POST" action="">
            <?php echo getCSRFInput(); ?>
            <div class="form-group">
                <label for="name">اسم التصنيف *</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo $category ? escapeOutput($category['name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" class="form-control" value="<?php echo $category ? escapeOutput($category['slug']) : ''; ?>">
            </div>
            <div class="form-group">
                <label for="description">الوصف</label>
                <textarea id="description" name="description" class="form-control" rows="3"><?php echo $category ? escapeOutput($category['description']) : ''; ?></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'إضافة' : 'حفظ'; ?></button>
                <a href="/admin/categories.php" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
?>
