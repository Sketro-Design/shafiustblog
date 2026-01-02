    </main>
    
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo SITE_NAME; ?></h3>
                    <p>مدونة عربية متخصصة في نشر المقالات الأكاديمية والثقافية والعلمية</p>
                </div>
                
                <div class="footer-section">
                    <h4>روابط سريعة</h4>
                    <ul class="footer-links">
                        <li><a href="/">الرئيسية</a></li>
                        <li><a href="/blog.php">المدونة</a></li>
                        <li><a href="/pdf-library.php">مكتبة PDF</a></li>
                        <li><a href="/about.php">من نحن</a></li>
                        <li><a href="/contact.php">اتصل بنا</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>الأقسام</h4>
                    <ul class="footer-links">
                        <?php
                        $categories = getAllCategories($pdo);
                        foreach (array_slice($categories, 0, 5) as $category):
                        ?>
                        <li><a href="/blog.php?category=<?php echo $category['id']; ?>"><?php echo $category['name_ar']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>
    
    <script src="/assets/js/script.js"></script>
</body>
</html>
