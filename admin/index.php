<?php
$pageTitle = 'لوحة التحكم';
require_once __DIR__ . '/includes/admin-header.php';

// Get statistics
$totalPosts = dbCount('posts');
$publishedPosts = dbCount('posts', 'is_published = 1');
$totalCategories = dbCount('categories');
$totalTags = dbCount('tags');
$totalPdfs = dbCount('pdfs');
$totalDownloads = dbCount('downloads');
$totalMessages = dbCount('contact_messages');
$unreadMessages = dbCount('contact_messages', 'is_read = 0');

// Get recent posts
$recentPosts = dbFetchAll(
    "SELECT p.*, c.name as category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC 
    LIMIT 5"
);

// Get recent messages
$recentMessages = dbFetchAll(
    "SELECT * FROM contact_messages 
    ORDER BY created_at DESC 
    LIMIT 5"
);

// Get popular posts
$popularPosts = dbFetchAll(
    "SELECT id, title, views_count 
    FROM posts 
    WHERE is_published = 1 
    ORDER BY views_count DESC 
    LIMIT 5"
);
?>

<div class="stats-grid">
    <div class="stat-card">
        <h3><?php echo $totalPosts; ?></h3>
        <p>إجمالي المقالات</p>
        <small style="opacity: 0.8;"><?php echo $publishedPosts; ?> منشور</small>
    </div>
    
    <div class="stat-card">
        <h3><?php echo $totalCategories; ?></h3>
        <p>التصنيفات</p>
    </div>
    
    <div class="stat-card">
        <h3><?php echo $totalPdfs; ?></h3>
        <p>ملفات PDF</p>
        <small style="opacity: 0.8;"><?php echo $totalDownloads; ?> تحميل</small>
    </div>
    
    <div class="stat-card">
        <h3><?php echo $totalMessages; ?></h3>
        <p>الرسائل</p>
        <small style="opacity: 0.8;"><?php echo $unreadMessages; ?> غير مقروء</small>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
    
    <div class="admin-card">
        <h2 style="margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--accent-color);">
            📝 أحدث المقالات
        </h2>
        <?php if ($recentPosts): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>العنوان</th>
                        <th>التصنيف</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPosts as $post): ?>
                    <tr>
                        <td>
                            <a href="/admin/posts.php?action=edit&id=<?php echo $post['id']; ?>">
                                <?php echo escapeOutput(truncateText($post['title'], 40)); ?>
                            </a>
                        </td>
                        <td><?php echo escapeOutput($post['category_name'] ?? '-'); ?></td>
                        <td>
                            <?php if ($post['is_published']): ?>
                                <span style="color: var(--success-color);">منشور</span>
                            <?php else: ?>
                                <span style="color: var(--warning-color);">مسودة</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size: 0.875rem;"><?php echo timeAgo($post['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="text-align: center; margin-top: 1rem;">
                <a href="/admin/posts.php" class="btn btn-sm">عرض الكل</a>
            </div>
        <?php else: ?>
            <p style="color: var(--text-light);">لا توجد مقالات</p>
        <?php endif; ?>
    </div>
    
    <div class="admin-card">
        <h2 style="margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--accent-color);">
            📧 أحدث الرسائل
        </h2>
        <?php if ($recentMessages): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الموضوع</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMessages as $msg): ?>
                    <tr style="<?php echo !$msg['is_read'] ? 'font-weight: bold;' : ''; ?>">
                        <td>
                            <a href="/admin/messages.php?id=<?php echo $msg['id']; ?>">
                                <?php echo escapeOutput($msg['name']); ?>
                                <?php if (!$msg['is_read']): ?>
                                    <span style="color: var(--error-color);">●</span>
                                <?php endif; ?>
                            </a>
                        </td>
                        <td><?php echo escapeOutput(truncateText($msg['subject'], 30)); ?></td>
                        <td style="font-size: 0.875rem;"><?php echo timeAgo($msg['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="text-align: center; margin-top: 1rem;">
                <a href="/admin/messages.php" class="btn btn-sm">عرض الكل</a>
            </div>
        <?php else: ?>
            <p style="color: var(--text-light);">لا توجد رسائل</p>
        <?php endif; ?>
    </div>
    
</div>

<div class="admin-card" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--accent-color);">
        🔥 المقالات الأكثر مشاهدة
    </h2>
    <?php if ($popularPosts): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>المشاهدات</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($popularPosts as $post): ?>
                <tr>
                    <td><?php echo escapeOutput($post['title']); ?></td>
                    <td><strong style="color: var(--accent-color);"><?php echo $post['views_count']; ?></strong></td>
                    <td>
                        <a href="/admin/posts.php?action=edit&id=<?php echo $post['id']; ?>" class="btn btn-sm">تعديل</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="admin-card">
    <h2 style="margin-bottom: 1rem;">⚡ روابط سريعة</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <a href="/admin/posts.php?action=add" class="btn">➕ إضافة مقال جديد</a>
        <a href="/admin/pdfs.php?action=upload" class="btn">📤 رفع ملف PDF</a>
        <a href="/admin/categories.php?action=add" class="btn">➕ إضافة تصنيف</a>
        <a href="/" target="_blank" class="btn btn-secondary">🌐 عرض الموقع</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
