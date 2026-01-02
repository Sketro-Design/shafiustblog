<?php
$pageTitle = 'إدارة ملفات PDF';
require_once __DIR__ . '/includes/admin-header.php';

$action = $_GET['action'] ?? 'list';
$pdfId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle Delete
if ($action === 'delete' && $pdfId > 0) {
    $pdf = dbFetchOne("SELECT * FROM pdfs WHERE id = ?", [$pdfId]);
    if ($pdf) {
        $filePath = __DIR__ . '/..' . $pdf['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        dbQuery("DELETE FROM pdfs WHERE id = ?", [$pdfId]);
        setFlashMessage('تم حذف الملف بنجاح', 'success');
    }
    header('Location: /admin/pdfs.php');
    exit;
}

// Handle Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'upload') {
    if (verifyCSRFToken($_POST['csrf_token'])) {
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        $categoryId = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
        
        $errors = validateFileUpload($_FILES['pdf'], ['pdf'], 52428800);
        
        if (empty($errors) && !empty($title)) {
            $uploadDir = __DIR__ . '/../uploads/pdfs/';
            $filename = time() . '_' . basename($_FILES['pdf']['name']);
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['pdf']['tmp_name'], $filepath)) {
                $filesize = filesize($filepath);
                $dbPath = '/uploads/pdfs/' . $filename;
                
                dbQuery("INSERT INTO pdfs (filename, file_path, title, description, size, category_id) VALUES (?, ?, ?, ?, ?, ?)", 
                    [basename($_FILES['pdf']['name']), $dbPath, $title, $description, $filesize, $categoryId]);
                
                setFlashMessage('تم رفع الملف بنجاح', 'success');
                header('Location: /admin/pdfs.php');
                exit;
            } else {
                $errors[] = 'فشل رفع الملف';
            }
        }
        if (!empty($errors)) {
            setFlashMessage(implode('<br>', $errors), 'error');
        }
    }
}

if ($action === 'list') {
    $pdfs = dbFetchAll("SELECT p.*, c.name as category_name FROM pdfs p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.upload_date DESC");
    ?>
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">جميع ملفات PDF (<?php echo count($pdfs); ?>)</h2>
            <a href="/admin/pdfs.php?action=upload" class="btn">📤 رفع ملف PDF</a>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>العنوان</th>
                    <th>التصنيف</th>
                    <th>الحجم</th>
                    <th>التحميلات</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pdfs as $pdf): ?>
                <tr>
                    <td><?php echo $pdf['id']; ?></td>
                    <td><strong><?php echo escapeOutput($pdf['title']); ?></strong></td>
                    <td><?php echo escapeOutput($pdf['category_name'] ?? '-'); ?></td>
                    <td><?php echo formatFileSize($pdf['size']); ?></td>
                    <td><?php echo getDownloadCount($pdf['id']); ?></td>
                    <td><?php echo timeAgo($pdf['upload_date']); ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="/download.php?pdf=<?php echo $pdf['id']; ?>" target="_blank" class="btn btn-sm">تحميل</a>
                            <a href="/admin/pdfs.php?action=delete&id=<?php echo $pdf['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('هل أنت متأكد من حذف هذا الملف؟');">حذف</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

if ($action === 'upload') {
    $categories = dbFetchAll("SELECT * FROM categories ORDER BY name");
    ?>
    <div class="admin-card">
        <h2>📤 رفع ملف PDF جديد</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <?php echo getCSRFInput(); ?>
            <div class="form-group">
                <label for="title">عنوان الملف *</label>
                <input type="text" id="title" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="description">الوصف</label>
                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="category_id">التصنيف</label>
                <select id="category_id" name="category_id" class="form-control">
                    <option value="">بدون تصنيف</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo escapeOutput($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="pdf">اختر ملف PDF * (الحد الأقصى: 50 ميجابايت)</label>
                <input type="file" id="pdf" name="pdf" class="form-control" accept="application/pdf" required>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn">📤 رفع الملف</button>
                <a href="/admin/pdfs.php" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
?>
