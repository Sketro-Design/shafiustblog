<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'من نحن';
$metaDescription = 'تعرف على المدونة العربية ورسالتنا في نشر المحتوى الأكاديمي والثقافي';

include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <h1>من نحن</h1>
        <p>تعرف على رسالتنا ورؤيتنا</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-content">
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem;">مرحباً بكم في المدونة العربية</h2>
            
            <p>
                نحن منصة عربية متخصصة في نشر المحتوى الأكاديمي والثقافي والعلمي عالي الجودة. 
                تأسست مدونتنا بهدف توفير مصدر موثوق للمعرفة باللغة العربية، مع التركيز على 
                المقالات المتعمقة والأبحاث الأكاديمية التي تثري الفكر العربي.
            </p>
            
            <h3 style="color: var(--primary-color); margin: 2rem 0 1rem;">رؤيتنا</h3>
            <p>
                نسعى لأن نكون المرجع الأول للباحثين والمهتمين بالمحتوى الأكاديمي العربي، 
                من خلال توفير منصة شاملة تجمع بين المقالات المتخصصة والملفات البحثية القابلة للتحميل.
            </p>
            
            <h3 style="color: var(--primary-color); margin: 2rem 0 1rem;">رسالتنا</h3>
            <p>
                نلتزم بنشر محتوى علمي دقيق ومفيد يساهم في إثراء المكتبة العربية الرقمية، 
                ويسهل الوصول إلى المعرفة لجميع المهتمين والباحثين في مختلف المجالات.
            </p>
            
            <h3 style="color: var(--primary-color); margin: 2rem 0 1rem;">ما نقدمه</h3>
            <ul style="font-size: 1.1rem; line-height: 2; margin-right: 2rem;">
                <li>مقالات أكاديمية متخصصة في مختلف المجالات</li>
                <li>أبحاث علمية وثقافية معمقة</li>
                <li>مكتبة شاملة من ملفات PDF القابلة للتحميل المجاني</li>
                <li>محتوى منظم ومصنف حسب الموضوعات</li>
                <li>واجهة سهلة الاستخدام ومحسنة للقراءة العربية</li>
            </ul>
            
            <h3 style="color: var(--primary-color); margin: 2rem 0 1rem;">مجالات اهتمامنا</h3>
            <p>
                نغطي مجموعة واسعة من المواضيع بما في ذلك:
            </p>
            <ul style="font-size: 1.1rem; line-height: 2; margin-right: 2rem;">
                <li>التكنولوجيا والبرمجة</li>
                <li>العلوم والأبحاث العلمية</li>
                <li>الثقافة والأدب</li>
                <li>التعليم والتطوير الذاتي</li>
                <li>الصحة والرفاهية</li>
            </ul>
            
            <div style="background: var(--bg-light); padding: 2rem; border-radius: 10px; margin-top: 2rem; text-align: center;">
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">انضم إلينا</h3>
                <p style="margin-bottom: 1.5rem;">
                    نحن سعداء بتواصلك معنا ومشاركتك في إثراء المحتوى العربي
                </p>
                <a href="/contact.php" class="btn btn-primary">تواصل معنا</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
