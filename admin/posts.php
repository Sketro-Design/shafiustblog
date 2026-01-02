<?php
$pageTitle = 'إدارة المقالات';
require_once __DIR__ . '/includes/admin-header.php';

$action = $_GET['action'] ?? 'list';
$postId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle Delete
if ($action === 'delete' && $postId > 0) {
    if (dbQuery("DELETE FROM posts WHERE id = ?", [$postId])) {
        setFlashMessage('تم حذف المقال بنجاح', 'success');
    } else {
        setFlashMessage('حدث خطأ أثناء حذف المقال', 'error');
    }
    header('Location: /admin/posts.php');
    exit;
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'edit'])) {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('خطأ في التحقق من الطلب', 'error');
    } else {
        $title = sanitizeInput($_POST['title']);
        $content = $_POST['content']; // HTML from TinyMCE
        $slug = !empty($_POST['slug']) ? generateSlug($_POST['slug']) : generateSlug($title);
        $metaTitle = sanitizeInput($_POST['meta_title']);
        $metaDescription = sanitizeInput($_POST['meta_description']);
        $metaKeywords = sanitizeInput($_POST['meta_keywords']);
        $categoryId = intval($_POST['category_id']);
        $pdfId = !empty($_POST['pdf_id']) ? intval($_POST['pdf_id']) : null;
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $isPublished = isset($_POST['is_published']) ? 1 : 0;
        $tags = isset($_POST['tags']) ? $_POST['tags'] : [];
        
        $errors = [];
        if (empty($title)) $errors[] = 'العنوان مطلوب';
        if (empty($content)) $errors[] = 'المحتوى مطلوب';
        if (empty($slug)) $errors[] = 'الرابط المختصر مطلوب';
        
        // Check slug uniqueness
        if ($action === 'add') {
            $existingSlug = dbFetchOne("SELECT id FROM posts WHERE slug = ?", [$slug]);
        } else {
            $existingSlug = dbFetchOne("SELECT id FROM posts WHERE slug = ? AND id != ?", [$slug, $postId]);
        }
        if ($existingSlug) $errors[] = 'الرابط المختصر مستخدم بالفعل';
        
        if (empty($errors)) {
            if ($action === 'add') {
                $sql = "INSERT INTO posts (title, content, slug, meta_title, meta_description, meta_keywords, category_id, pdf_id, is_featured, is_published, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                $params = [$title, $content, $slug, $metaTitle, $metaDescription, $metaKeywords, $categoryId, $pdfId, $isFeatured, $isPublished];
                
                if (dbQuery($sql, $params)) {
                    $newPostId = dbLastInsertId();
                    
                    // Insert tags
                    if (!empty($tags)) {
                        foreach ($tags as $tagId) {
                            dbQuery("INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)", [$newPostId, $tagId]);
                        }
                    }
                    
                    setFlashMessage('تم إضافة المقال بنجاح', 'success');
                    header('Location: /admin/posts.php');
                    exit;
                }
            } else {
                $sql = "UPDATE posts SET title = ?, content = ?, slug = ?, meta_title = ?, meta_description = ?, meta_keywords = ?, category_id = ?, pdf_id = ?, is_featured = ?, is_published = ?, updated_at = NOW() WHERE id = ?";
                $params = [$title, $content, $slug, $metaTitle, $metaDescription, $metaKeywords, $categoryId, $pdfId, $isFeatured, $isPublished, $postId];
                
                if (dbQuery($sql, $params)) {
                    // Delete existing tags
                    dbQuery("DELETE FROM post_tags WHERE post_id = ?", [$postId]);
                    
                    // Insert new tags
                    if (!empty($tags)) {
                        foreach ($tags as $tagId) {
                            dbQuery("INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)", [$postId, $tagId]);
                        }
                    }
                    
                    setFlashMessage('تم تحديث المقال بنجاح', 'success');
                    header('Location: /admin/posts.php');
                    exit;
                }
            }
        } else {
            setFlashMessage(implode('<br>', $errors), 'error');
        }
    }
}

// List View
if ($action === 'list') {
    $posts = dbFetchAll(
        "SELECT p.*, c.name as category_name 
        FROM posts p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.created_at DESC"
    );
    ?>
    
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">جميع المقالات (<?php echo count($posts); ?>)</h2>
            <a href="/admin/posts.php?action=add" class="btn">➕ إضافة مقال جديد</a>
        </div>
        
        <?php if ($posts): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>العنوان</th>
                        <th>التصنيف</th>
                        <th>المشاهدات</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $post['id']; ?></td>
                        <td>
                            <strong><?php echo escapeOutput(truncateText($post['title'], 60)); ?></strong>
                            <?php if ($post['is_featured']): ?>
                                <span style="color: var(--accent-color);">★</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo escapeOutput($post['category_name'] ?? '-'); ?></td>
                        <td><?php echo $post['views_count']; ?></td>
                        <td>
                            <?php if ($post['is_published']): ?>
                                <span style="color: var(--success-color); font-weight: bold;">منشور</span>
                            <?php else: ?>
                                <span style="color: var(--warning-color);">مسودة</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size: 0.875rem;"><?php echo timeAgo($post['created_at']); ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="/pages/single-post.php?slug=<?php echo $post['slug']; ?>" target="_blank" class="btn btn-sm">عرض</a>
                                <a href="/admin/posts.php?action=edit&id=<?php echo $post['id']; ?>" class="btn btn-sm">تعديل</a>
                                <a href="/admin/posts.php?action=delete&id=<?php echo $post['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   data-confirm="هل أنت متأكد من حذف هذا المقال؟"
                                   onclick="return confirm('هل أنت متأكد من حذف هذا المقال؟');">حذف</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: var(--text-light);">لا توجد مقالات</p>
        <?php endif; ?>
    </div>
    
    <?php
}

// Add/Edit Form
if (in_array($action, ['add', 'edit'])) {
    $post = null;
    $postTags = [];
    
    if ($action === 'edit') {
        $post = dbFetchOne("SELECT * FROM posts WHERE id = ?", [$postId]);
        if (!$post) {
            setFlashMessage('المقال غير موجود', 'error');
            header('Location: /admin/posts.php');
            exit;
        }
        
        $postTags = array_column(
            dbFetchAll("SELECT tag_id FROM post_tags WHERE post_id = ?", [$postId]),
            'tag_id'
        );
    }
    
    $categories = dbFetchAll("SELECT * FROM categories ORDER BY name");
    $tags = dbFetchAll("SELECT * FROM tags ORDER BY name");
    $pdfs = dbFetchAll("SELECT * FROM pdfs ORDER BY title");
    ?>
    
    <div class="admin-card">
        <h2 style="margin-bottom: 1.5rem;">
            <?php echo $action === 'add' ? '➕ إضافة مقال جديد' : '✏️ تعديل المقال'; ?>
        </h2>
        
        <form method="POST" action="">
            <?php echo getCSRFInput(); ?>
            
            <div class="form-group">
                <label for="title">عنوان المقال *</label>
                <input type="text" id="title" name="title" class="form-control" 
                       value="<?php echo $post ? escapeOutput($post['title']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="slug">الرابط المختصر (Slug) *</label>
                <input type="text" id="slug" name="slug" class="form-control" 
                       value="<?php echo $post ? escapeOutput($post['slug']) : ''; ?>" 
                       placeholder="سيتم إنشاؤه تلقائياً من العنوان">
                <small style="color: var(--text-light);">استخدم الحروف الإنجليزية والأرقام والشرطة فقط</small>
            </div>
            
            <div class="form-group">
                <label for="content">محتوى المقال *</label>
                <textarea id="content" name="content" class="form-control tinymce" rows="15"><?php echo $post ? $post['content'] : ''; ?></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="category_id">التصنيف</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="0">بدون تصنيف</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo ($post && $post['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo escapeOutput($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="pdf_id">ملف PDF مرفق (اختياري)</label>
                    <select id="pdf_id" name="pdf_id" class="form-control">
                        <option value="">بدون ملف PDF</option>
                        <?php foreach ($pdfs as $pdf): ?>
                            <option value="<?php echo $pdf['id']; ?>" 
                                    <?php echo ($post && $post['pdf_id'] == $pdf['id']) ? 'selected' : ''; ?>>
                                <?php echo escapeOutput($pdf['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>الوسوم (Tags)</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.5rem;">
                    <?php foreach ($tags as $tag): ?>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="tags[]" value="<?php echo $tag['id']; ?>" 
                                   <?php echo in_array($tag['id'], $postTags) ? 'checked' : ''; ?>>
                            <span><?php echo escapeOutput($tag['name']); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <h3 style="margin: 2rem 0 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid var(--border-color);">
                SEO Meta Tags
            </h3>
            
            <div class="form-group">
                <label for="meta_title">عنوان SEO (Meta Title)</label>
                <input type="text" id="meta_title" name="meta_title" class="form-control" maxlength="70"
                       value="<?php echo $post ? escapeOutput($post['meta_title']) : ''; ?>" 
                       placeholder="اتركه فارغاً لاستخدام عنوان المقال">
                <small style="color: var(--text-light);">الحد الأقصى: 70 حرف</small>
            </div>
            
            <div class="form-group">
                <label for="meta_description">وصف SEO (Meta Description)</label>
                <textarea id="meta_description" name="meta_description" class="form-control" rows="3" maxlength="160"
                          placeholder="وصف قصير للمقال يظهر في نتائج البحث"><?php echo $post ? escapeOutput($post['meta_description']) : ''; ?></textarea>
                <small style="color: var(--text-light);">الحد الأقصى: 160 حرف</small>
            </div>
            
            <div class="form-group">
                <label for="meta_keywords">الكلمات المفتاحية (Keywords)</label>
                <input type="text" id="meta_keywords" name="meta_keywords" class="form-control" 
                       value="<?php echo $post ? escapeOutput($post['meta_keywords']) : ''; ?>" 
                       placeholder="كلمة1، كلمة2، كلمة3">
                <small style="color: var(--text-light);">افصل بين الكلمات بفاصلة</small>
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" 
                           <?php echo ($post && $post['is_featured']) ? 'checked' : ''; ?>>
                    <span>مقال مميز (يظهر في الصفحة الرئيسية)</span>
                </label>
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_published" value="1" 
                           <?php echo (!$post || $post['is_published']) ? 'checked' : ''; ?>>
                    <span>نشر المقال (إلغاء التحديد لحفظه كمسودة)</span>
                </label>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn">
                    <?php echo $action === 'add' ? '➕ إضافة المقال' : '💾 حفظ التغييرات'; ?>
                </button>
                <a href="/admin/posts.php" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
    
    <!-- TinyMCE Editor -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: 'textarea.tinymce',
            height: 500,
            directionality: 'rtl',
            language: 'ar',
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family: Tajawal, Arial, sans-serif; font-size: 16px; direction: rtl; text-align: right; line-height: 2; }',
            menubar: 'file edit view insert format tools table help',
            branding: false
        });
    </script>
    
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
?>
