<?php
$pageTitle = 'الرسائل';
require_once __DIR__ . '/includes/admin-header.php';

$messageId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Mark as read when viewing
if ($messageId > 0) {
    dbQuery("UPDATE contact_messages SET is_read = 1 WHERE id = ?", [$messageId]);
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && $messageId > 0) {
    dbQuery("DELETE FROM contact_messages WHERE id = ?", [$messageId]);
    setFlashMessage('تم حذف الرسالة بنجاح', 'success');
    header('Location: /admin/messages.php');
    exit;
}

// Single Message View
if ($messageId > 0) {
    $message = dbFetchOne("SELECT * FROM contact_messages WHERE id = ?", [$messageId]);
    if (!$message) {
        setFlashMessage('الرسالة غير موجودة', 'error');
        header('Location: /admin/messages.php');
        exit;
    }
    ?>
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">تفاصيل الرسالة</h2>
            <div style="display: flex; gap: 0.5rem;">
                <a href="/admin/messages.php" class="btn btn-secondary">← العودة</a>
                <a href="/admin/messages.php?action=delete&id=<?php echo $message['id']; ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('هل أنت متأكد من حذف هذه الرسالة؟');">حذف</a>
            </div>
        </div>
        
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid var(--border-color);">
                <td style="padding: 1rem; font-weight: bold; width: 150px;">الاسم:</td>
                <td style="padding: 1rem;"><?php echo escapeOutput($message['name']); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid var(--border-color);">
                <td style="padding: 1rem; font-weight: bold;">البريد الإلكتروني:</td>
                <td style="padding: 1rem;"><a href="mailto:<?php echo escapeOutput($message['email']); ?>"><?php echo escapeOutput($message['email']); ?></a></td>
            </tr>
            <tr style="border-bottom: 1px solid var(--border-color);">
                <td style="padding: 1rem; font-weight: bold;">الموضوع:</td>
                <td style="padding: 1rem;"><?php echo escapeOutput($message['subject']); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid var(--border-color);">
                <td style="padding: 1rem; font-weight: bold;">التاريخ:</td>
                <td style="padding: 1rem;"><?php echo formatArabicDate($message['created_at']); ?></td>
            </tr>
        </table>
        
        <div style="margin-top: 2rem; padding: 1.5rem; background: var(--bg-light); border-radius: 4px;">
            <h3 style="margin-bottom: 1rem;">الرسالة:</h3>
            <p style="line-height: 1.8; white-space: pre-wrap;"><?php echo escapeOutput($message['message']); ?></p>
        </div>
    </div>
    <?php
} else {
    // Messages List
    $messages = dbFetchAll("SELECT * FROM contact_messages ORDER BY created_at DESC");
    ?>
    <div class="admin-card">
        <h2 style="margin-bottom: 1.5rem;">جميع الرسائل (<?php echo count($messages); ?>)</h2>
        
        <?php if ($messages): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الموضوع</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                    <tr style="<?php echo !$msg['is_read'] ? 'font-weight: bold; background: #f0f8ff;' : ''; ?>">
                        <td><?php echo escapeOutput($msg['name']); ?></td>
                        <td><?php echo escapeOutput($msg['email']); ?></td>
                        <td><?php echo escapeOutput(truncateText($msg['subject'], 40)); ?></td>
                        <td><?php echo timeAgo($msg['created_at']); ?></td>
                        <td>
                            <?php if ($msg['is_read']): ?>
                                <span style="color: var(--text-light);">مقروء</span>
                            <?php else: ?>
                                <span style="color: var(--error-color); font-weight: bold;">● جديد</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="/admin/messages.php?id=<?php echo $msg['id']; ?>" class="btn btn-sm">عرض</a>
                                <a href="/admin/messages.php?action=delete&id=<?php echo $msg['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('هل أنت متأكد من حذف هذه الرسالة؟');">حذف</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: var(--text-light);">لا توجد رسائل</p>
        <?php endif; ?>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
?>
