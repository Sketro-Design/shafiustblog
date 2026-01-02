# 🚀 دليل البدء السريع (Quick Start Guide)

دليل سريع لتشغيل الموقع على Hostinger في أقل من 10 دقائق!

---

## ⚡ التثبيت السريع (5 خطوات فقط)

### 1️⃣ إنشاء قاعدة البيانات (دقيقة واحدة)

```
1. افتح hPanel → Databases → MySQL Databases
2. انقر "Create New Database"
3. سجّل البيانات: Database Name, Username, Password
```

### 2️⃣ رفع الملفات (3 دقائق)

```
1. hPanel → Files → File Manager
2. اذهب إلى public_html
3. احذف index.html إن وُجد
4. ارفع جميع ملفات المشروع
```

### 3️⃣ استيراد قاعدة البيانات (دقيقة واحدة)

```
1. hPanel → Databases → phpMyAdmin
2. اختر قاعدة البيانات
3. Import → اختر database.sql → Go
```

### 4️⃣ تحديث الإعدادات (دقيقتان)

افتح `config.php` وعدّل:

```php
define('DB_NAME', 'u123456_blog'); // اسم قاعدة بياناتك
define('DB_USER', 'u123456_user'); // اسم المستخدم
define('DB_PASS', 'your_password'); // كلمة المرور
define('SITE_URL', 'https://yourdomain.com'); // رابط موقعك
```

### 5️⃣ ضبط الصلاحيات (30 ثانية)

```
في File Manager:
- انقر بزر الماوس الأيمن على uploads/pdfs/
- Permissions → 755
- ✓ Apply to subdirectories
```

---

## ✅ اختبار سريع

### افتح موقعك:
```
https://yourdomain.com
```

### سجل دخول لوحة التحكم:
```
URL: https://yourdomain.com/admin/login.php
Username: admin
Password: admin123
```

⚠️ **غيّر كلمة المرور فوراً!**

---

## 🎯 الخطوات التالية (أول 15 دقيقة)

### 1. تغيير كلمة المرور
```
1. phpMyAdmin → users table
2. عدّل صف admin
3. استبدل password بـ hash جديد
```

لإنشاء hash:
```php
<?php echo password_hash('كلمة_مرور_جديدة', PASSWORD_DEFAULT); ?>
```

### 2. إضافة أول قسم
```
لوحة التحكم → الأقسام → أضف قسم جديد
مثال: "التكنولوجيا" - "technology"
```

### 3. كتابة أول مقالة
```
لوحة التحكم → مقالة جديدة
- العنوان: مقالتك الأولى
- المحتوى: محتوى تجريبي
- القسم: اختر قسم
- الحالة: منشور
- حفظ
```

### 4. رفع ملف PDF
```
لوحة التحكم → ملفات PDF → رفع ملف PDF
- العنوان: اسم الملف
- الوصف: وصف قصير
- اختر ملف PDF (أقل من 10MB)
- رفع
```

---

## 📝 مهام مهمة (لا تنساها!)

- [ ] غيّر كلمة مرور admin
- [ ] عدّل بريد المدير في config.php
- [ ] فعّل SSL (HTTPS)
- [ ] احذف أو أمّن database.sql
- [ ] أنشئ نسخة احتياطية

---

## 🔧 حل المشاكل السريع

### "خطأ في الاتصال بقاعدة البيانات"
✅ راجع بيانات config.php

### "خطأ 500"
✅ راجع Error Logs في hPanel

### "لا يمكن رفع PDF"
✅ تحقق من صلاحيات uploads/pdfs/ (755)

### "الموقع لا يظهر"
✅ تأكد من رفع جميع الملفات إلى public_html

---

## 📚 ملفات مهمة

| الملف | الوصف |
|------|------|
| `INSTALLATION.md` | دليل التثبيت الكامل |
| `README.md` | معلومات المشروع |
| `DEPLOYMENT_CHECKLIST.md` | قائمة التحقق |
| `config.php` | ملف الإعدادات |
| `database.sql` | قاعدة البيانات |

---

## 💡 نصائح سريعة

### الأمان:
- استخدم كلمات مرور قوية
- فعّل SSL دائماً
- احتفظ بنسخ احتياطية

### الأداء:
- ضغط الصور قبل رفعها
- استخدم خطوط Google Fonts
- فعّل Caching

### SEO:
- اكتب عناوين جذابة
- أضف وصف meta لكل مقالة
- استخدم الروابط النظيفة

---

## 🎨 التخصيص السريع

### تغيير الألوان:
```css
/* في assets/css/style.css */
:root {
    --primary-color: #2c3e50;
    --secondary-color: #3498db;
    --accent-color: #e74c3c;
}
```

### تغيير اسم الموقع:
```php
/* في config.php */
define('SITE_NAME', 'اسم موقعك');
```

---

## 📞 تحتاج مساعدة؟

1. راجع [INSTALLATION.md](INSTALLATION.md) للتفاصيل الكاملة
2. استخدم Live Chat في Hostinger
3. راجع Error Logs في hPanel

---

## ✨ موقعك الآن جاهز!

ابدأ بإضافة محتوى رائع وشاركه مع العالم! 🌍

**وقت التثبيت الفعلي: 5-10 دقائق ⏱️**

---

**Built with ❤️ for Arabic Content Creators**
