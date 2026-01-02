<?php
$pageTitle = 'الإعدادات';
require_once __DIR__ . '/includes/admin-header.php';

$errors = [];
$success = false;

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'خطأ في التحقق من الطلب';
    } else {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $errors[] = 'جميع الحقول مطلوبة';
        } elseif ($newPassword !== $confirmPassword) {
            $errors[] = 'كلمة المرور الجديدة غير متطابقة';
        } elseif (strlen($newPassword) < 8) {
            $errors[] = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
        } else {
            // Verify current password
            $user = dbFetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['admin_id']]);
            
            if ($user && password_verify($currentPassword, $user['password'])) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                dbQuery("UPDATE users SET password = ? WHERE id = ?", [$hashedPassword, $_SESSION['admin_id']]);
                setFlashMessage('تم تغيير كلمة المرور بنجاح', 'success');
                $success = true;
            } else {
                $errors[] = 'كلمة المرور الحالية غير صحيحة';
            }
        }
    }
}
?>

<div class="admin-card">
    <h2 style="margin-bottom: 1.5rem;">⚙️ تغيير كلمة المرور</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul style="margin: 0;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo escapeOutput($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success">
            تم تغيير كلمة المرور بنجاح
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <?php echo getCSRFInput(); ?>
        
        <div class="form-group">
            <label for="current_password">كلمة المرور الحالية *</label>
            <input type="password" id="current_password" name="current_password" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="new_password">كلمة المرور الجديدة * (8 أحرف على الأقل)</label>
            <input type="password" id="new_password" name="new_password" class="form-control" required minlength="8">
        </div>
        
        <div class="form-group">
            <label for="confirm_password">تأكيد كلمة المرور الجديدة *</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8">
        </div>
        
        <button type="submit" class="btn">💾 حفظ التغييرات</button>
    </form>
</div>

<div class="admin-card">
    <h2 style="margin-bottom: 1rem;">ℹ️ معلومات النظام</h2>
    <table style="width: 100%;">
        <tr style="border-bottom: 1px solid var(--border-color);">
            <td style="padding: 0.75rem; font-weight: bold; width: 200px;">اسم المستخدم:</td>
            <td style="padding: 0.75rem;"><?php echo escapeOutput($_SESSION['admin_username']); ?></td>
        </tr>
        <tr style="border-bottom: 1px solid var(--border-color);">
            <td style="padding: 0.75rem; font-weight: bold;">إصدار PHP:</td>
            <td style="padding: 0.75rem;"><?php echo PHP_VERSION; ?></td>
        </tr>
        <tr style="border-bottom: 1px solid var(--border-color);">
            <td style="padding: 0.75rem; font-weight: bold;">الخادم:</td>
            <td style="padding: 0.75rem;"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
        </tr>
    </table>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
