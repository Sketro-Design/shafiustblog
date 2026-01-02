<?php
require_once '../config.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'إدارة ملفات PDF';

$success = '';
$error = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdf = getPDFById($pdo, $id);
    
    if ($pdf) {
        $filePath = __DIR__ . '/..' . $pdf['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        $stmt = $pdo->prepare("DELETE FROM pdfs WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success = 'تم حذف الملف بنجاح';
        } else {
            $error = 'حدث خطأ أثناء الحذف';
        }
    }
}

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("
    SELECT p.*, c.name_ar as category_name
    FROM pdfs p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->execute([$perPage, $offset]);
$pdfs = $stmt->fetchAll();

$stmt = $pdo->query("SELECT COUNT(*) FROM pdfs");
$totalPDFs = $stmt->fetchColumn();
$totalPages = ceil($totalPDFs / $perPage);

include 'header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>إدارة ملفات PDF (<?php echo $totalPDFs; ?>)</h2>
        <a href="/admin/pdf-upload.php" class="btn btn-primary">➕ رفع ملف PDF</a>
    </div>
    
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>العنوان</th>
                    <th>القسم</th>
                    <th>الحجم</th>
                    <th>التحميلات</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pdfs)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem;">لا توجد ملفات PDF</td>
                </tr>
                <?php else: ?>
                <?php foreach ($pdfs as $pdf): ?>
                <tr>
                    <td><?php echo $pdf['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($pdf['title_ar']); ?></strong></td>
                    <td><?php echo htmlspecialchars($pdf['category_name'] ?? '-'); ?></td>
                    <td><?php echo formatFileSize($pdf['file_size']); ?></td>
                    <td><?php echo number_format($pdf['download_count']); ?></td>
                    <td><?php echo formatDate($pdf['created_at']); ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/download.php?id=<?php echo $pdf['id']; ?>" class="btn btn-outline btn-small">تحميل</a>
                            <a href="/admin/pdf-edit.php?id=<?php echo $pdf['id']; ?>" class="btn btn-primary btn-small">تعديل</a>
                            <a href="?delete=<?php echo $pdf['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟ سيتم حذف الملف نهائياً')" class="btn btn-danger btn-small">حذف</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if ($totalPages > 1): ?>
    <div style="margin-top: 1.5rem;">
        <?php echo getPagination($page, $totalPages, '/admin/pdfs.php'); ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
