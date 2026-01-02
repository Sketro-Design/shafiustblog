<?php
$pageTitle = 'إدارة الوسوم';
require_once __DIR__ . '/includes/admin-header.php';

$action = $_GET['action'] ?? 'list';
$tagId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle Delete
if ($action === 'delete' && $tagId > 0) {
    dbQuery("DELETE FROM tags WHERE id = ?", [$tagId]);
    setFlashMessage('تم حذف الوسم بنجاح', 'success');
    header('Location: /admin/tags.php');
    exit;
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'edit'])) {
    if (verifyCSRFToken($_POST['csrf_token'])) {
        $name = sanitizeInput($_POST['name']);
        $slug = !empty($_POST['slug']) ? generateSlug($_POST['slug']) : generateSlug($name);
        
        if ($action === 'add') {
            dbQuery("INSERT INTO tags (name, slug) VALUES (?, ?)", [$name, $slug]);
            setFlashMessage('تم إضافة الوسم بنجاح', 'success');
        } else {
            dbQuery("UPDATE tags SET name = ?, slug = ? WHERE id = ?", [$name, $slug, $tagId]);
            setFlashMessage('تم تحديث الوسم بنجاح', 'success');
        }
        header('Location: /admin/tags.php');
        exit;
    }
}

if ($action === 'list') {
    $tags = dbFetchAll("SELECT t.*, COUNT(pt.post_id) as post_count FROM tags t LEFT JOIN post_tags pt ON t.id = pt.tag_id GROUP BY t.id ORDER BY t.name");
    ?>
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">جميع الوسوم (<?php echo count($tags); ?>)</h2>
            <a href="/admin/tags.php?action=add" class="btn">➕ إضافة وسم</a>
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
                <?php foreach ($tags as $tag): ?>
                <tr>
                    <td><?php echo $tag['id']; ?></td>
                    <td><strong><?php echo escapeOutput($tag['name']); ?></strong></td>
                    <td><?php echo escapeOutput($tag['slug']); ?></td>
                    <td><?php echo $tag['post_count']; ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="/admin/tags.php?action=edit&id=<?php echo $tag['id']; ?>" class="btn btn-sm">تعديل</a>
                            <a href="/admin/tags.php?action=delete&id=<?php echo $tag['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('هل أنت متأكد من حذف هذا الوسم؟');">حذف</a>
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
    $tag = $action === 'edit' ? dbFetchOne("SELECT * FROM tags WHERE id = ?", [$tagId]) : null;
    ?>
    <div class="admin-card">
        <h2><?php echo $action === 'add' ? '➕ إضافة وسم' : '✏️ تعديل الوسم'; ?></h2>
        <form method="POST" action="">
            <?php echo getCSRFInput(); ?>
            <div class="form-group">
                <label for="name">اسم الوسم *</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo $tag ? escapeOutput($tag['name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" class="form-control" value="<?php echo $tag ? escapeOutput($tag['slug']) : ''; ?>">
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn"><?php echo $action === 'add' ? 'إضافة' : 'حفظ'; ?></button>
                <a href="/admin/tags.php" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
?>
