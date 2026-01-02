<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/security.php';

startSecureSession();

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: /admin/index.php');
    exit;
}

$error = '';
$timeout = isset($_GET['timeout']) ? true : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'خطأ في التحقق من الطلب';
    } else {
        // Rate limiting
        if (!checkRateLimit('admin_login', 5, 900)) {
            $error = 'تجاوزت الحد المسموح من محاولات تسجيل الدخول. يرجى المحاولة بعد 15 دقيقة';
        } else {
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $error = 'يرجى إدخال اسم المستخدم وكلمة المرور';
            } else {
                // Fetch user
                $user = dbFetchOne("SELECT * FROM users WHERE username = ?", [$username]);
                
                if ($user && password_verify($password, $user['password'])) {
                    // Successful login
                    setAdminSession($user['id'], $user['username']);
                    header('Location: /admin/index.php');
                    exit;
                } else {
                    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
        .login-container {
            background: white;
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h1 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        .login-header p {
            color: var(--text-light);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🔐 لوحة التحكم</h1>
            <p>بساتيـن الجنّة</p>
        </div>
        
        <?php if ($timeout): ?>
            <div class="alert alert-warning">
                انتهت جلستك. يرجى تسجيل الدخول مرة أخرى
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo escapeOutput($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <?php echo getCSRFInput(); ?>
            
            <div class="form-group">
                <label for="username">اسم المستخدم</label>
                <input type="text" id="username" name="username" class="form-control" 
                       value="<?php echo isset($_POST['username']) ? escapeOutput($_POST['username']) : ''; ?>" 
                       required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn" style="width: 100%;">تسجيل الدخول</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-light);">
            <a href="/" style="color: var(--secondary-color);">← العودة إلى الموقع</a>
        </p>
    </div>
</body>
</html>
