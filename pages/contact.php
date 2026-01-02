<?php
$pageTitle = 'اتصل بنا - بساتيـن الجنّة';
$metaDescription = 'تواصل معنا عبر نموذج الاتصال لأي استفسارات أو اقتراحات';

require_once __DIR__ . '/../includes/header.php';

$success = false;
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'خطأ في التحقق من الطلب';
    }
    
    // Rate limiting
    if (!checkRateLimit('contact_form', 3, 3600)) {
        $errors[] = 'لقد تجاوزت الحد المسموح من الرسائل. يرجى المحاولة لاحقاً';
    }
    
    // Validate inputs
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    if (empty($name)) $errors[] = 'الاسم مطلوب';
    if (empty($email)) $errors[] = 'البريد الإلكتروني مطلوب';
    if (!isValidEmail($email)) $errors[] = 'البريد الإلكتروني غير صحيح';
    if (empty($subject)) $errors[] = 'الموضوع مطلوب';
    if (empty($message)) $errors[] = 'الرسالة مطلوبة';
    if (mb_strlen($message) < 10) $errors[] = 'الرسالة قصيرة جداً';
    
    // If no errors, save message
    if (empty($errors)) {
        $sql = "INSERT INTO contact_messages (name, email, subject, message, is_read, created_at) 
                VALUES (?, ?, ?, ?, 0, NOW())";
        
        if (dbQuery($sql, [$name, $email, $subject, $message])) {
            $success = true;
            setFlashMessage('تم إرسال رسالتك بنجاح. سنقوم بالرد عليك قريباً إن شاء الله.', 'success');
        } else {
            $errors[] = 'حدث خطأ أثناء إرسال الرسالة. يرجى المحاولة مرة أخرى';
        }
    }
}

$flash = getFlashMessage();
?>

<div class="container">
    <div class="breadcrumbs">
        <ul>
            <li><a href="/">الرئيسية</a></li>
            <li>اتصل بنا</li>
        </ul>
    </div>
    
    <div class="single-post">
        <h1 class="post-title">📧 اتصل بنا</h1>
        
        <div class="post-content">
            <p>نسعد بتواصلكم معنا. يمكنكم إرسال استفساراتكم واقتراحاتكم من خلال النموذج أدناه، وسنقوم بالرد عليكم في أقرب وقت إن شاء الله.</p>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo escapeOutput($flash['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul style="margin: 0;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo escapeOutput($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="POST" action="" id="contact-form" data-validate="true" style="margin-top: 2rem;">
                <?php echo getCSRFInput(); ?>
                
                <div class="form-group">
                    <label for="name">الاسم *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?php echo isset($_POST['name']) ? escapeOutput($_POST['name']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني *</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?php echo isset($_POST['email']) ? escapeOutput($_POST['email']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="subject">الموضوع *</label>
                    <input type="text" id="subject" name="subject" class="form-control" 
                           value="<?php echo isset($_POST['subject']) ? escapeOutput($_POST['subject']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="message">الرسالة *</label>
                    <textarea id="message" name="message" class="form-control" rows="8" 
                              data-maxlength="1000" required><?php echo isset($_POST['message']) ? escapeOutput($_POST['message']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn">إرسال الرسالة</button>
            </form>
            <?php endif; ?>
            
            <div style="margin-top: 3rem; padding: 2rem; background: var(--bg-light); border-radius: 8px;">
                <h3>معلومات التواصل</h3>
                <p><strong>الموقع:</strong> بساتيـن الجنّة</p>
                <p><strong>الكاتب:</strong> محمّد شافع الهدوي</p>
                <p style="margin-top: 1rem;">نرحب باستفساراتكم واقتراحاتكم، ونسعد بخدمتكم.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
