<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'إدارة المقالات';

$success = '';
$error = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'تم حذف المقالة بنجاح';
    } else {
        $error = 'حدث خطأ أثناء الحذف';
    }
}

$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$sql = "
    SELECT p.*, c.name_ar as category_name, u.full_name as author_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN users u ON p.author_id = u.id
    WHERE 1=1
";

$params = [];

if ($filter == 'published') {
    $sql .= " AND p.status = 'published'";
} elseif ($filter == 'draft') {
    $sql .= " AND p.status = 'draft'";
}

if (!empty($search)) {
    $sql .= " AND (p.title_ar LIKE ? OR p.content_ar LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$sql .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$countSql = "SELECT COUNT(*) FROM posts p WHERE 1=1";
$countParams = [];
if ($filter == 'published') {
    $countSql .= " AND status = 'published'";
} elseif ($filter == 'draft') {
    $countSql .= " AND status = 'draft'";
}
if (!empty($search)) {
    $countSql .= " AND (title_ar LIKE ? OR content_ar LIKE ?)";
    $searchTerm = "%$search%";
    $countParams[] = $searchTerm;
    $countParams[] = $searchTerm;
}
$stmt = $pdo->prepare($countSql);
$stmt->execute($countParams);
$totalPosts = $stmt->fetchColumn();
$totalPages = ceil($totalPosts / $perPage);

include 'header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>إدارة المقالات (<?php echo $totalPosts; ?>)</h2>
        <a href="/admin/post-edit.php" class="btn btn-primary">➕ مقالة جديدة</a>
    </div>
    
    <form method="GET" style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
        <select name="filter" onchange="this.form.submit()">
            <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>الكل</option>
            <option value="published" <?php echo $filter == 'published' ? 'selected' : ''; ?>>منشور</option>
            <option value="draft" <?php echo $filter == 'draft' ? 'selected' : ''; ?>>مسودة</option>
        </select>
        <input type="text" name="search" placeholder="بحث..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">بحث</button>
        <?php if (!empty($search) || $filter != 'all'): ?>
        <a href="/admin/posts.php" class="btn btn-outline">إعادة تعيين</a>
        <?php endif; ?>
    </form>
    
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>العنوان</th>
                    <th>القسم</th>
                    <th>الحالة</th>
                    <th>المشاهدات</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($posts)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem;">لا توجد مقالات</td>
                </tr>
                <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?php echo $post['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($post['title_ar']); ?></strong>
                        <?php if ($post['is_featured']): ?>
                        <span class="badge badge-info">مميز</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($post['category_name'] ?? '-'); ?></td>
                    <td>
                        <span class="badge <?php echo $post['status'] == 'published' ? 'badge-success' : 'badge-warning'; ?>">
                            <?php echo $post['status'] == 'published' ? 'منشور' : 'مسودة'; ?>
                        </span>
                    </td>
                    <td><?php echo number_format($post['views']); ?></td>
                    <td><?php echo formatDate($post['created_at']); ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <?php if ($post['status'] == 'published'): ?>
                            <a href="/post.php?slug=<?php echo $post['slug']; ?>" target="_blank" class="btn btn-outline btn-small">عرض</a>
                            <?php endif; ?>
                            <a href="/admin/post-edit.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-small">تعديل</a>
                            <a href="?delete=<?php echo $post['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')" class="btn btn-danger btn-small">حذف</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if ($totalPages > 1): ?>
    <div style="margin-top: 1.5rem;">
        <?php
        $baseUrl = '/admin/posts.php';
        $params = [];
        if ($filter != 'all') $params[] = 'filter=' . $filter;
        if (!empty($search)) $params[] = 'search=' . urlencode($search);
        if (!empty($params)) $baseUrl .= '?' . implode('&', $params);
        echo getPagination($page, $totalPages, $baseUrl);
        ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
