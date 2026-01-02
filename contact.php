<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'اتصل بنا';
$metaDescription = 'تواصل معنا لأي استفسار أو اقتراح';

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'خطأ في التحقق من الطلب';
    } else {
        $name = sanitizeInput($_POST['name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $subject = sanitizeInput($_POST['subject'] ?? '');
        $message = sanitizeInput($_POST['message'] ?? '');
        
        if (empty($name)) $errors[] = 'الاسم مطلوب';
        if (empty($email)) $errors[] = 'البريد الإلكتروني مطلوب';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'البريد الإلكتروني غير صالح';
        if (empty($message)) $errors[] = 'الرسالة مطلوبة';
        
        if (empty($errors)) {
            if (saveContactMessage($pdo, $name, $email, $subject, $message)) {
                $success = true;
            } else {
                $errors[] = 'حدث خطأ أثناء إرسال الرسالة';
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <h1>اتصل بنا</h1>
        <p>نحن هنا للإجابة على استفساراتكم واقتراحاتكم</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($success): ?>
        <div class="alert alert-success" style="max-width: 600px; margin: 0 auto 2rem;">
            <strong>شكراً لك!</strong> تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.
        </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
        <div class="alert alert-error" style="max-width: 600px; margin: 0 auto 2rem;">
            <strong>خطأ!</strong>
            <ul style="margin: 0.5rem 0 0 0; padding-right: 1.5rem;">
                <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <form class="contact-form" method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="name">الاسم *</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">البريد الإلكتروني *</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="subject">الموضوع</label>
                <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="message">الرسالة *</label>
                <textarea id="message" name="message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">إرسال الرسالة</button>
        </form>
        
        <div style="max-width: 600px; margin: 3rem auto 0; text-align: center; padding: 2rem; background: var(--bg-light); border-radius: 10px;">
            <h3 style="color: var(--primary-color); margin-bottom: 1rem;">معلومات التواصل</h3>
            <p style="margin: 0.5rem 0;">
                <strong>البريد الإلكتروني:</strong> <?php echo ADMIN_EMAIL; ?>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
