<?php
session_start();
require_once '../connect.php'; // تأكد من أن هذا الملف يعرّف $pdo

// التحقق من تسجيل الدخول
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}
$successMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
// جلب بيانات المستخدم الحالي
$stmt = $pdo->prepare("SELECT id, name, specialty, email, role FROM user WHERE id = ?");
$stmt->execute([$_SESSION['id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// ----- إحصائيات المدير -----
$stmt = $pdo->prepare("SELECT COUNT(*) FROM user WHERE role = 'doctor'");
$stmt->execute();
$doctorsCount = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM patient");
$stmt->execute();
$patientsCount = $stmt->fetchColumn();

// إحصائيات المواعيد (افتراضية حتى يتم إنشاء الجدول)
$totalAppointments = 0;
$approvedCount = 0;
$pendingCount = 0;
$cancelledCount = 0;
// إذا كان جدول appointments موجوداً، يمكن تفعيل هذه الأسطر:

$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();


// جلب قائمة الأطباء
$stmt = $pdo->prepare("SELECT id, name, specialty, email FROM user WHERE role = 'doctor' ORDER BY name");
$stmt->execute();
$doctors = $stmt->fetchAll();

$doctor_id = $_SESSION['id'];
$sql = "SELECT a.*, p.first_name, p.last_name 
        FROM appointments a
        INNER JOIN patient p ON a.patient_id = p.id
        WHERE a.user_id = ? AND a.date = CURDATE()
        ORDER BY a.time ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$doctor_id]);
$appointments = $stmt->fetchAll();

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

require_once 'layout/functions.php';
startSection('content');

?>

<?php if ($user['role'] == 'admin'): ?>
    <!-- الصف الأول: 3 بطاقات إحصائية (أطباء، مرضى، قيد المراجعة) -->
    <div class="stats-grid-three">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">👨‍⚕️</div>
            <div class="stat-info">
                <div class="stat-number"><?= $doctorsCount ?></div>
                <div class="stat-label">الأطباء</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">👤</div>
            <div class="stat-info">
                <div class="stat-number"><?= $patientsCount ?></div>
                <div class="stat-label">المرضى</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">📅</div>
            <div class="stat-info">
                <div class="stat-number"><?= $totalAppointments ?></div>
                <div class="stat-label">إجمالي المواعيد</div>
            </div>
        </div>
    </div>

    <!-- الصف الثاني: 3 بطاقات (موافق، قيد المعالجة، ملغي) 
    <div class="stats-grid-three">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">✓</div>
            <div class="stat-info">
                <div class="stat-number"><?= $approvedCount ?></div>
                <div class="stat-label">موافق</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">⏳</div>
            <div class="stat-info">
                <div class="stat-number"><?= $pendingCount ?></div>
                <div class="stat-label">قيد المعالجة</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">✗</div>
            <div class="stat-info">
                <div class="stat-number"><?= $cancelledCount ?></div>
                <div class="stat-label">ملغاة</div>
            </div>
        </div>
    </div>-->
    <!-- رسم بياني بسيط للمواعيد -->
    <!--<div class="chart-card">
        <h3 class="chart-title">📊 توزيع المواعيد</h3>
        <div class="progress-bar">
            <div class="progress-fill" style="width: <?= ($totalAppointments > 0) ? round(($approvedCount / $totalAppointments) * 100) : 0 ?>%; background: #10b981;"></div>
        </div>
    </div>-->

    <!-- شبكة عرض الأطباء -->
    <div class="doctors-grid">
        <?php if (count($doctors) > 0): ?>
            <?php foreach ($doctors as $doctor): ?>
                <div class="doctor-card">
                    <div class="doctor-image-wrapper">
                        <img class="doctor-image" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="د. <?= htmlspecialchars($doctor['name']) ?>">
                    </div>
                    <div class="doctor-info">
                        <h3 class="doctor-name">د. <?= htmlspecialchars($doctor['name']) ?></h3>
                        <p class="doctor-specialty">🔬 <?= htmlspecialchars($doctor['specialty'] ?? 'طبيب عام') ?></p>
                        <p class="doctor-email">📧 <?= htmlspecialchars($doctor['email']) ?></p>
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

<?php elseif ($user['role'] == 'doctor'): ?>
    <!-- <?php if ($successMessage): ?>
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
    <?php endif; ?> -->
    <div class="appointments-list">
        <?php if (count($appointments) > 0): ?>
            <?php foreach ($appointments as $apt): ?>
                <?php
                // تحديد لون وخلفية الحالة
                switch ($apt['status']) {
                    case 'cancelled':
                        $badge_style = 'background: #fee2e2; color: #ef4444;';
                        $status_text = '✗ ملغي';
                        break;
                    default: // pending
                        $badge_style = 'background: #fed7aa; color: #f59e0b;';
                        $status_text = '⏳ قيد المراجعة';
                        break;
                }
                // الحرف الأول من اسم المريض
                $initial = mb_substr($apt['first_name'], 0, 1, 'UTF-8');
                ?>
                <div class="appointment-card">
                    <div class="appointment-header">
                        <div class="patient-info">
                            <div class="patient-avatar"><?= htmlspecialchars($initial) ?></div>
                            <div>
                                <h4 class="patient-name"><?= htmlspecialchars($apt['first_name'] . ' ' . $apt['last_name']) ?></h4>
                                <p class="appointment-time">🕐 <?= htmlspecialchars($apt['time']) ?></p>
                            </div>
                        </div>
                        <div class="status-badge" style="<?= $badge_style ?>">
                            <?= $status_text ?>
                        </div>
                    </div>
                   
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-icon">📭</span>
                <p>لا توجد مواعيد لهذا اليوم</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php
endSection('content');
extend('layout/main.php');
?>