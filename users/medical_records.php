<?php
session_start();
require_once '../connect.php';

// التأكد من أن المستخدم مسجل وله صلاحية طبيب (حسب هيكلك)
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: index.php');
    exit;
}

$doctor_id = $_SESSION['id'];
$successMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
// جلب الإضبارات مع بيانات المريض
$sql = "SELECT dossier.*, p.first_name, p.last_name 
        FROM dossier 
        JOIN patient p ON dossier.patient_id = p.id
        WHERE dossier.user_id = ? 
        AND dossier.status = 0
        ORDER BY dossier.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$doctor_id]);
$dossiers = $stmt->fetchAll();

require_once 'layout/functions.php';
startSection('content');
?>

<div class="container">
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
                    setTimeout(function() {
                        msg.remove();
                    }, 500);
                }
            }, 3000);
        </script>
    <?php endif; ?>
    <h2>📋السجلات الطبية</h2>

    <?php if (count($dossiers) > 0): ?>
        <table class="doctors-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المريض</th>
                    <th>التشخيص</th>
                    <th>الأعراض</th>
                    <th>الملاحظات</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dossiers as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                        <td><?= htmlspecialchars(substr($row['diagnosis'], 0, 50)) ?></td>
                        <td><?= htmlspecialchars(substr($row['symptoms'], 0, 50)) ?></td>
                        <?php
                        if ($row['notes'] != null) {
                            echo '<td>' . $row['notes'] . '</td>';
                        } else {
                            echo '<td>لا يوجد</td>';
                        }
                        ?>
                        <td class="actions">
                            <a href="book_appointment.php?id=<?= $row['id'] ?>" class="edit-btn" style="font-size: 13px; min-width: 100px;">📅 حجز موعد</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <span class="empty-icon">📭</span>
            <p>لا توجد إضبارات طبية مسجلة لك حتى الآن.</p>
        </div>
    <?php endif; ?>
</div>

<?php
endSection('content');
extend('layout/main.php');
?>