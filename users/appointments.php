<?php
session_start(); // بدء الجلسة في بداية الملف

require_once '../connect.php'; // تضمين الاتصال بقاعدة البيانات

// التحقق من وجود جلسة نشطة
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

$role = $_SESSION['role'];
$userId = $_SESSION['id'];

// جلب المواعيد حسب الدور
if ($role == 'admin') {
    // المدير يرى كل المواعيد مع بيانات المريض والطبيب
    $sql = "SELECT a.*, p.first_name, p.last_name, u.name AS doctor_name 
            FROM appointments a
            JOIN patient p ON a.patient_id = p.id
            JOIN user u ON a.user_id = u.id
            ORDER BY a.date DESC, a.time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $allAppointments = $stmt->fetchAll();
    
    // للمدير لا نحتاج تبويبات (نعرض الكل مباشرة)
    $showTabs = false;
    
} elseif ($role == 'doctor') {
    // الطبيب يرى مواعيده فقط مع بيانات المريض
    $sql = "SELECT a.*, p.first_name, p.last_name 
            FROM appointments a
            JOIN patient p ON a.patient_id = p.id
            WHERE a.user_id = ?
            ORDER BY a.date DESC, a.time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $allAppointments = $stmt->fetchAll();
    $showTabs = true;
    
} elseif ($role == 'patient') {
    // المريض يرى مواعيده فقط مع بيانات الطبيب
    $sql = "SELECT a.*, u.name AS doctor_name 
            FROM appointments a
            JOIN user u ON a.user_id = u.id
            WHERE a.patient_id = ?
            ORDER BY a.date DESC, a.time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $allAppointments = $stmt->fetchAll();
    $showTabs = true;
    
} else {
    header('Location: index.php');
    exit;
}

// تصنيف المواعيد إلى ماضية وقادمة (للطبيب والمريض)
$today = date('Y-m-d');
$pastAppointments = [];
$upcomingAppointments = [];

if ($showTabs) {
    foreach ($allAppointments as $apt) {
        if ($apt['date'] < $today) {
            $pastAppointments[] = $apt;
        } else {
            $upcomingAppointments[] = $apt;
        }
    }
}

require_once 'layout/functions.php';
startSection('content');
?>

<div class="appointments-container">
    <?php if ($role == 'admin'): ?>
        <!-- عرض عادي لجميع المواعيد (للمدير) -->
        <?php if (count($allAppointments) > 0): ?>
            <div class="appointments-list">
                <?php foreach ($allAppointments as $apt): ?>
                    <div class="appointment-card">
                        <div class="appointment-info">
                            <strong>👤 المريض:</strong> <?= htmlspecialchars($apt['first_name'] . ' ' . $apt['last_name']) ?><br>
                            <strong>👨‍⚕️ الطبيب:</strong> د. <?= htmlspecialchars($apt['doctor_name']) ?><br>
                            <strong>📅 التاريخ:</strong> <?= htmlspecialchars($apt['date']) ?> |
                            <strong>🕐 الوقت:</strong> <?= htmlspecialchars($apt['time']) ?> |
                            <strong>📆 اليوم:</strong> <?= htmlspecialchars($apt['day']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">لا توجد مواعيد مسجلة.</div>
        <?php endif; ?>
        
    <?php else: ?>
        <!-- عرض مع تبويبات (للطبيب والمريض) -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="upcoming">📅 الحجوزات القادمة</button>
            <button class="tab-btn" data-tab="past">📆 الحجوزات الماضية</button>
        </div>

        <div id="upcoming" class="tab-content active">
            <?php if (count($upcomingAppointments) == 0): ?>
                <div class="empty-state">لا توجد حجوزات قادمة</div>
            <?php else: ?>
                <?php foreach ($upcomingAppointments as $apt): ?>
                    <div class="appointment-card">
                        <div class="appointment-info">
                            <?php if ($role == 'doctor'): ?>
                                <strong>👤 المريض:</strong> <?= htmlspecialchars($apt['first_name'] . ' ' . $apt['last_name']) ?><br>
                            <?php else: ?>
                                <strong>👨‍⚕️ الطبيب:</strong> د. <?= htmlspecialchars($apt['doctor_name']) ?><br>
                            <?php endif; ?>
                            <strong>📅 التاريخ:</strong> <?= htmlspecialchars($apt['date']) ?> |
                            <strong>🕐 الوقت:</strong> <?= htmlspecialchars($apt['time']) ?> |
                            <strong>📆 اليوم:</strong> <?= htmlspecialchars($apt['day']) ?>
                        </div>
                        
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div id="past" class="tab-content">
            <?php if (count($pastAppointments) == 0): ?>
                <div class="empty-state">لا توجد حجوزات ماضية</div>
            <?php else: ?>
                <?php foreach ($pastAppointments as $apt): ?>
                    <div class="appointment-card past">
                        <div class="appointment-info">
                            <?php if ($role == 'doctor'): ?>
                                <strong>👤 المريض:</strong> <?= htmlspecialchars($apt['first_name'] . ' ' . $apt['last_name']) ?><br>
                            <?php else: ?>
                                <strong>👨‍⚕️ الطبيب:</strong> د. <?= htmlspecialchars($apt['doctor_name']) ?><br>
                            <?php endif; ?>
                            <strong>📅 التاريخ:</strong> <?= htmlspecialchars($apt['date']) ?> |
                            <strong>🕐 الوقت:</strong> <?= htmlspecialchars($apt['time']) ?> |
                            <strong>📆 اليوم:</strong> <?= htmlspecialchars($apt['day']) ?>
                        </div>
                       
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.appointments-container {
    max-width: 1000px;
    margin: 20px auto;
    padding: 0 20px;
    direction: rtl;
}
h2 {
    font-size: 28px;
    margin-bottom: 20px;
    color: #2d3748;
}
.tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 5px;
}
.tab-btn {
    background: none;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    border-radius: 30px;
    transition: 0.3s;
    color: #718096;
}
.tab-btn.active {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 2px 8px rgba(102,126,234,0.3);
}
.tab-content {
    display: none;
}
.tab-content.active {
    display: block;
}
.appointment-card {
    background: white;
    border-radius: 16px;
    padding: 18px;
    margin-bottom: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    transition: 0.2s;
}
.appointment-card:hover {
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}
.appointment-card.past {
    opacity: 0.8;
    background: #f8fafc;
}
.appointment-info {
    flex: 1;
    line-height: 1.6;
}
.status-badge {
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: bold;
}
.status-pending {
    background: #fed7aa;
    color: #f59e0b;
}
.status-approved {
    background: #d1fae5;
    color: #10b981;
}
.status-cancelled {
    background: #fee2e2;
    color: #ef4444;
}
.empty-state {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 20px;
    color: #718096;
}
@media (max-width: 640px) {
    .appointment-card {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<script>
// فقط إذا كانت التبويبات موجودة
<?php if ($showTabs): ?>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const tabId = this.getAttribute('data-tab');
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
    });
});
<?php endif; ?>
</script>

<?php
endSection('content');
extend('layout/main.php');
?>