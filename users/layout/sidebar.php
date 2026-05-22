<?php
$host = 'localhost';
$dbname = 'clinicsystem';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("فشل الاتصال: " . $e->getMessage());
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// جلب عدد الأطباء
$stmt = $pdo->prepare("SELECT COUNT(*) FROM user WHERE role = 'doctor'");
$stmt->execute();
$doctorsCount = $stmt->fetchColumn();

// جلب عدد المرضى (من جدول patient)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM patient");
$stmt->execute();
$patientsCount = $stmt->fetchColumn();

// جلب عدد المواعيد (من جدول appointments)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments");
$stmt->execute();
$appointmentsCount = $stmt->fetchColumn();


$stmt = $pdo->prepare("SELECT COUNT(*) FROM dossier WHERE user_id = ?");
$stmt->execute([$_SESSION['id']]);
$medicalRecordsCount = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ?");
$stmt->execute([$_SESSION['id']]);
$allAppointmentsCount = $stmt->fetchColumn();

// التحقق من دور المستخدم (admin/doctor/patient) لعرض القائمة المناسبة
$role = $_SESSION['role'] ?? '';
if ($_SESSION['role'] == 'admin') {

    echo '
        
    <div class="sidebar-header">
        <div class="logo">
        
            <span class="logo-icon">🏥</span>
            <span class="logo-text">لوحة التحكم</span>
        </div>
        
    </div>

    <div class="nav">
        <a href="dashboard.php"> 
            <div class="nav-item active">
                <span class="nav-icon">📊</span>
                <span>الإحصائيات</span>
            </div>
        </a>
        <a href="doctors.php">
            <div class="nav-item ">
                <span class="nav-icon">👨‍⚕️</span>
                <span>الأطباء</span>
                <span class="badge">' . $doctorsCount . '</span>
            </div>
        </a>
        <a href="patients.php">
        <div class="nav-item">
            <span class="nav-icon">👤</span>
            <span>المرضى</span>
            <span class="badge">' . $patientsCount . '</span>
        </div>
        </a>
        <a href="appointments.php">
        <div class="nav-item">
            <span class="nav-icon">📅</span>
            <span>المواعيد</span>
            <span class="badge">' . $appointmentsCount . '</span>
        </div>
        </a>
    </div>
    <div class="logout-btn">
        <span>🚪</span>
        <a href="?logout=1" style="text-decoration: none;">
            <span>تسجيل خروج</span>
        </a>
    </div>
    ';
} elseif ($_SESSION['role'] == 'doctor') {
    echo '
        
    <div class="sidebar-header">
        <div class="logo">
            <span class="logo-icon">🏥</span>
            <span class="logo-text">لوحة التحكم</span>
        </div>
    </div>
    <div class="nav">
        <div class="nav-item active">
            <span class="nav-icon">🏥</span>
            <a href="dashboard.php"><span>لوحة التحكم</span></a>
        </div>
        <a href="medical_records.php" style="text-decoration: none;">
        <div class="nav-item">
            <span class="nav-icon">📋</span>
            <span>السجلات الطبية</span>
            <span class="badge">' . $medicalRecordsCount . '</span>
        </div>
        </a>
        <!--<div class="nav-item">
            <span class="nav-icon">📅</span>
            <span>مرضى اليوم</span>
            <span class="badge">2</span>
        </div>-->
        <a href="appointments.php">
        <div class="nav-item">
            <span class="nav-icon">📆</span>
            <span>الحجوزات</span>
            <span class="badge">' . $allAppointmentsCount . '</span>
        </div>
        </a>
    </div>
    <div class="logout-btn">
        <span>🚪</span>
        <a href="?logout=1" style="text-decoration: none;">
            <span>تسجيل خروج</span>
        </a>
    </div>
    ';
}
