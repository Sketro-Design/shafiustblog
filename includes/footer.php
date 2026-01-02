    </main>
    
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>بساتيـن الجنّة</h3>
                    <p>مدونة إسلامية تهدف إلى نشر العلم الشرعي الصحيح والموعظة الحسنة</p>
                </div>
                
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="/">الرئيسية</a></li>
                        <li><a href="/pages/blog.php">المدونة</a></li>
                        <li><a href="/pages/pdf-library.php">مكتبة PDF</a></li>
                        <li><a href="/pages/about.php">من نحن</a></li>
                        <li><a href="/pages/contact.php">اتصل بنا</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>التصنيفات</h3>
                    <ul>
                        <?php
                        $categories = dbFetchAll("SELECT name, slug FROM categories ORDER BY name LIMIT 5");
                        if ($categories) {
                            foreach ($categories as $cat) {
                                echo '<li><a href="/pages/blog.php?category=' . escapeOutput($cat['slug']) . '">' . escapeOutput($cat['name']) . '</a></li>';
                            }
                        }
                        ?>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>تواصل معنا</h3>
                    <ul>
                        <li><a href="/pages/contact.php">نموذج الاتصال</a></li>
                        <li><a href="/sitemap.xml">خريطة الموقع</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> بساتيـن الجنّة - جميع الحقوق محفوظة</p>
                <p>بقلم: محمّد شافع الهدوي</p>
            </div>
        </div>
    </footer>
    
    <script src="/js/script.js"></script>
</body>
</html>
