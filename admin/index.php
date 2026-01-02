<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'لوحة التحكم';

$stmt = $pdo->query("SELECT COUNT(*) FROM posts");
$totalPosts = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'");
$publishedPosts = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'");
$draftPosts = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM pdfs");
$totalPDFs = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(download_count) FROM pdfs");
$totalDownloads = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->query("SELECT SUM(views) FROM posts");
$totalViews = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
$unreadMessages = $stmt->fetchColumn();

$stmt = $pdo->query("
    SELECT p.*, c.name_ar as category_name, u.full_name as author_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN users u ON p.author_id = u.id
    ORDER BY p.created_at DESC
    LIMIT 5
");
$recentPosts = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT p.*, c.name_ar as category_name
    FROM pdfs p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
    LIMIT 5
");
$recentPDFs = $stmt->fetchAll();

include 'header.php';
?>

<div class="stats-grid">
    <div class="stat-box">
        <span class="stat-value"><?php echo number_format($publishedPosts); ?></span>
        <span class="stat-label">مقالة منشورة</span>
    </div>
    <div class="stat-box">
        <span class="stat-value"><?php echo number_format($draftPosts); ?></span>
        <span class="stat-label">مسودة</span>
    </div>
    <div class="stat-box">
        <span class="stat-value"><?php echo number_format($totalPDFs); ?></span>
        <span class="stat-label">ملف PDF</span>
    </div>
    <div class="stat-box">
        <span class="stat-value"><?php echo number_format($totalDownloads); ?></span>
        <span class="stat-label">إجمالي التحميلات</span>
    </div>
    <div class="stat-box">
        <span class="stat-value"><?php echo number_format($totalViews); ?></span>
        <span class="stat-label">إجمالي المشاهدات</span>
    </div>
    <div class="stat-box">
        <span class="stat-value" style="color: var(--accent-color);"><?php echo number_format($unreadMessages); ?></span>
        <span class="stat-label">رسائل غير مقروءة</span>
    </div>
</div>

<div class="admin-card">
    <h2 style="margin-bottom: 1.5rem;">أحدث المقالات</h2>
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>القسم</th>
                    <th>الحالة</th>
                    <th>المشاهدات</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentPosts)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem;">لا توجد مقالات</td>
                </tr>
                <?php else: ?>
                <?php foreach ($recentPosts as $post): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($post['title_ar']); ?></strong></td>
                    <td><?php echo htmlspecialchars($post['category_name'] ?? '-'); ?></td>
                    <td>
                        <span class="badge <?php echo $post['status'] == 'published' ? 'badge-success' : 'badge-warning'; ?>">
                            <?php echo $post['status'] == 'published' ? 'منشور' : 'مسودة'; ?>
                        </span>
                    </td>
                    <td><?php echo number_format($post['views']); ?></td>
                    <td><?php echo formatDate($post['created_at']); ?></td>
                    <td>
                        <a href="/admin/post-edit.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-small">تعديل</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1rem; text-align: center;">
        <a href="/admin/posts.php" class="btn btn-outline">عرض جميع المقالات</a>
    </div>
</div>

<div class="admin-card">
    <h2 style="margin-bottom: 1.5rem;">أحدث ملفات PDF</h2>
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>القسم</th>
                    <th>التحميلات</th>
                    <th>الحجم</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentPDFs)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem;">لا توجد ملفات PDF</td>
                </tr>
                <?php else: ?>
                <?php foreach ($recentPDFs as $pdf): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($pdf['title_ar']); ?></strong></td>
                    <td><?php echo htmlspecialchars($pdf['category_name'] ?? '-'); ?></td>
                    <td><?php echo number_format($pdf['download_count']); ?></td>
                    <td><?php echo formatFileSize($pdf['file_size']); ?></td>
                    <td><?php echo formatDate($pdf['created_at']); ?></td>
                    <td>
                        <a href="/admin/pdf-edit.php?id=<?php echo $pdf['id']; ?>" class="btn btn-primary btn-small">تعديل</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1rem; text-align: center;">
        <a href="/admin/pdfs.php" class="btn btn-outline">عرض جميع الملفات</a>
    </div>
</div>

<?php if ($unreadMessages > 0): ?>
<div class="alert alert-info">
    <strong>لديك <?php echo $unreadMessages; ?> رسائل غير مقروءة</strong> - 
    <a href="/admin/messages.php" style="color: inherit; text-decoration: underline;">عرض الرسائل</a>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
