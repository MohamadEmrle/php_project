<?php
session_start();
require_once '../connect.php'; // الاتصال بقاعدة البيانات (يجب أن يوفر متغير $pdo)

// التحقق من وجود جلسة للمريض
if (!isset($_SESSION['user_id'])) {
    // إذا لم يكن مسجلاً، يُعاد إلى صفحة تسجيل الدخول (غير المسار حسب مشروعك)
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT id, name, specialty, email FROM user WHERE role = 'doctor'");
$stmt->execute();
$doctors = $stmt->fetchAll();
// التأكد من أن المستخدم موجود في جدول patient (اختياري، لضمان أنه مريض)
$stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM patient WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$patient = $stmt->fetch();

if (!$patient) {
    // إذا لم يجد السجل (ربما محذوف أو ليس مريضاً)
    session_destroy();
    header('Location: index.php');
    exit;
}

// معالجة طلب تسجيل الخروج
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<?php
// pages/dashboard.php
require_once 'layout/functions.php';

startSection('title');
echo 'لوحة تحكم المريض - عيادتي';
endSection('title');
$successMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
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
<div class="doctors-grid">
    <?php if (count($doctors) > 0): ?>
        <?php foreach ($doctors as $doctor): ?>
            <div class="doctor-card">
                <div class="doctor-header">
                    <img class="doctor-img" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="د. سارة">
                </div>
                <div class="doctor-info">
                    <h3 class="doctor-name">. <?= htmlspecialchars($doctor['name']) ?></h3>
                    <p class="doctor-specialty">🔬 <?= htmlspecialchars($doctor['specialty'] ?? 'طبيب عام') ?></p>
                    <p class="doctor-email">📧 <?= htmlspecialchars($doctor['email']) ?></p>
                    <a href="dossier.php?doctor_id=<?= $doctor['id'] ?>" ><div class="book-btn">تقديم الإضبارة</div></a>
                </div>
            </div>
    <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-icon">👨‍⚕️</span>
                <p>لا يوجد أطباء مسجلون</p>
                <small>اضغط على زر "إضافة طبيب" لإضافة أول طبيب</small>
            </div>
        <?php endif; ?>
</div>

<?php
endSection('content');

extend('layout/main.php');
?>