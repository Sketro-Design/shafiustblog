<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'الرسائل';

$success = '';

if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->execute([$id]);
    $success = 'تم تعليم الرسالة كمقروءة';
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'تم حذف الرسالة';
    }
}

$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT * FROM contact_messages WHERE 1=1";
if ($filter == 'unread') {
    $sql .= " AND is_read = 0";
} elseif ($filter == 'read') {
    $sql .= " AND is_read = 1";
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->query($sql);
$messages = $stmt->fetchAll();

$stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
$unreadCount = $stmt->fetchColumn();

include 'header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>الرسائل (<?php echo count($messages); ?>)</h2>
        <?php if ($unreadCount > 0): ?>
        <span class="badge badge-warning"><?php echo $unreadCount; ?> رسالة غير مقروءة</span>
        <?php endif; ?>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <a href="?filter=all" class="btn <?php echo $filter == 'all' ? 'btn-primary' : 'btn-outline'; ?> btn-small">الكل</a>
        <a href="?filter=unread" class="btn <?php echo $filter == 'unread' ? 'btn-primary' : 'btn-outline'; ?> btn-small">غير مقروءة</a>
        <a href="?filter=read" class="btn <?php echo $filter == 'read' ? 'btn-primary' : 'btn-outline'; ?> btn-small">مقروءة</a>
    </div>
    
    <?php if (empty($messages)): ?>
    <div class="no-results">
        <p>لا توجد رسائل</p>
    </div>
    <?php else: ?>
    <?php foreach ($messages as $message): ?>
    <div class="admin-card" style="margin-bottom: 1rem; <?php echo !$message['is_read'] ? 'border-right: 4px solid var(--accent-color);' : ''; ?>">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <div>
                <strong style="font-size: 1.1rem;"><?php echo htmlspecialchars($message['name']); ?></strong>
                <?php if (!$message['is_read']): ?>
                <span class="badge badge-warning">جديد</span>
                <?php endif; ?>
                <br>
                <small style="color: var(--text-light);">
                    ✉️ <?php echo htmlspecialchars($message['email']); ?> | 
                    📅 <?php echo formatDate($message['created_at']); ?>
                </small>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <?php if (!$message['is_read']): ?>
                <a href="?mark_read=<?php echo $message['id']; ?>" class="btn btn-outline btn-small">✓ مقروءة</a>
                <?php endif; ?>
                <a href="?delete=<?php echo $message['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')" class="btn btn-danger btn-small">حذف</a>
            </div>
        </div>
        
        <?php if ($message['subject']): ?>
        <p><strong>الموضوع:</strong> <?php echo htmlspecialchars($message['subject']); ?></p>
        <?php endif; ?>
        
        <div style="background: var(--bg-light); padding: 1rem; border-radius: 5px; line-height: 1.8;">
            <?php echo nl2br(htmlspecialchars($message['message'])); ?>
        </div>
        
        <div style="margin-top: 1rem;">
            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn btn-primary btn-small">
                📧 الرد عبر البريد الإلكتروني
            </a>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
