<?php
session_start();
require_once '../connect.php';
require_once 'layout/functions.php';

// تأكد من أن المستخدم مريض
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$patient_id = $_SESSION['user_id'];

// جلب مواعيد المريض مع اسم الطبيب
$sql = "SELECT a.*, u.name AS doctor_name 
        FROM appointments a
        JOIN user u ON a.user_id = u.id
        WHERE a.patient_id = ?
        ORDER BY a.date DESC, a.time ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll();

$appointmentsCount = count($appointments); // العدد الكلي للمواعيد

startSection('content');
?>

<div class="appointments-container" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>📅 مواعيدي</h2>
    </div>

    <?php if (count($appointments) > 0): ?>
        <div class="appointments-list">
            <?php foreach ($appointments as $apt): ?>
                <div class="appointment-card">
                    <div class="appointment-header">
                        <div>
                            <h4>👨‍⚕️ د. <?= htmlspecialchars($apt['doctor_name']) ?></h4>
                            <p>
                                📆 اليوم: <?= htmlspecialchars($apt['day']) ?> |
                                📅 التاريخ: <?= htmlspecialchars($apt['date']) ?> |
                                🕐 الوقت: <?= htmlspecialchars($apt['time'] ?? '--') ?>
                            </p>
                        </div>

                    </div>
                    <!-- <?php if ($apt['notes']): ?>
                        <div class="appointment-notes" style="margin-top: 10px; font-size: 13px; color: #666;">
                            📝 ملاحظات: <?= htmlspecialchars($apt['note']) ?>
                        </div>
                    <?php endif; ?> -->
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state" style="text-align: center; padding: 40px;">
            <span style="font-size: 48px;">📭</span>
            <p>لا توجد مواعيد مسجلة لك حتى الآن.</p>
            <a href="doctors.php" class="btn" style="display: inline-block; margin-top: 10px; padding: 8px 20px; background: #667eea; color: white; border-radius: 20px; text-decoration: none;">🔍 حجز موعد جديد</a>
        </div>
    <?php endif; ?>
</div>

<style>
    .appointment-card {
        background: white;
        border-radius: 15px;
        padding: 15px 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: 0.2s;
    }

    .appointment-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .appointment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }
</style>

<?php
endSection('content');
extend('layout/main.php');
?>