<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// --- رسالة النجاح من الجلسة (اختياري، يمكن إبقاؤها) ---
$successMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
// -----------------------------

// جلب المرضى من جدول patient (مع ترتيب حسب الاسم)
$stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM patient ORDER BY first_name ASC");
$stmt->execute();
$patients = $stmt->fetchAll();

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
    <h2 style="margin: 0; color: #2d3748; font-size: 24px;">👤 قائمة المرضى</h2>
    <!-- تم إلغاء زر إضافة مريض (لعدم الحاجة) -->
</div>

<div class="doctors-table-wrapper">
    <table class="doctors-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم الكامل</th>
                <th>البريد الإلكتروني</th>
                <!-- يمكن إضافة عمود الهاتف هنا إذا وجد -->
            </tr>
        </thead>
        <tbody>
            <?php if (count($patients) > 0): ?>
                <?php foreach ($patients as $index => $patient): ?>
                    <tr>
                        <td><?= htmlspecialchars($index + 1) ?></td>
                        <td><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></td>
                        <td><?= htmlspecialchars($patient['email']) ?></td>
                        <!-- تم إلغاء أزرار التعديل والحذف -->
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="empty-row">
                    <td colspan="3">لا يوجد مرضى مسجلون</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
endSection('content');
extend('layout/main.php');
?>