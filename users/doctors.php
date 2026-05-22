<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// ===== معالجة طلب الحذف =====
if (isset($_GET['delete_id'])) {
    $deleteId = filter_input(INPUT_GET, 'delete_id', FILTER_VALIDATE_INT);
    if ($deleteId) {
        $stmt = $pdo->prepare("DELETE FROM user WHERE id = ? AND role = 'doctor'");
        $stmt->execute([$deleteId]);
        $_SESSION['success_message'] = '✅ تم حذف الطبيب بنجاح.';
    } else {
        $_SESSION['error_message'] = '❌ معرف غير صالح.';
    }
    // إعادة التوجيه إلى نفس الصفحة بدون parameters لمنع إعادة الحذف عند التحديث
    header('Location: doctors.php');
    exit;
}
// =============================

// --- رسالة النجاح من الجلسة ---
$successMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
// -----------------------------

// جلب الأطباء
$stmt = $pdo->prepare("SELECT id, name, specialty, email FROM user WHERE role = 'doctor' ORDER BY id");
$stmt->execute();
$doctors = $stmt->fetchAll();

require_once 'layout/functions.php';

startSection('content');
?>

<?php if ($successMessage): ?>
    <div id="success-message" style="background: #d1fae5; color: #10b981; padding: 12px 20px; border-radius: 12px; margin-bottom: 20px; text-align: center; font-weight: bold;">
        <?= htmlspecialchars($successMessage) ?>
    </div>
    <script>
        setTimeout(function() {
            var msg = document.getElementById('success-message');
            if (msg) {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(function() { msg.remove(); }, 500);
            }
        }, 3000);
    </script>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
    <h2 style="margin: 0; color: #2d3748; font-size: 24px;">👨‍⚕️ الأطباء</h2>
    <div>
        <a href="createDoctor.php" class="add-doctor-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; border-radius: 10px; font-weight: bold; transition: 0.3s;">
            <span>➕</span> إضافة طبيب
        </a>
    </div>
</div>

<div class="doctors-table-wrapper">
    <table class="doctors-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>التخصص</th>
                <th>البريد الإلكتروني</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($doctors) > 0): ?>
                <?php foreach ($doctors as $index => $doctor): ?>
                    <tr>
                        <td><?= htmlspecialchars($index + 1) ?></td>
                        <td><?= htmlspecialchars($doctor['name']) ?></td>
                        <td><?= htmlspecialchars($doctor['specialty'] ?? 'غير محدد') ?></td>
                        <td><?= htmlspecialchars($doctor['email']) ?></td>
                        <td class="actions">
                            <a href="editDoctor.php?id=<?= $doctor['id'] ?>" class="edit-btn" title="تعديل">تعديل</a>
                            <a href="javascript:void(0);" class="delete-btn" data-id="<?= $doctor['id'] ?>" data-name="<?= htmlspecialchars($doctor['name']) ?>" title="حذف">حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="empty-row">
                    <td colspan="5">لا يوجد أطباء مسجلون</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<?php
endSection('content');
extend('layout/main.php');
?>