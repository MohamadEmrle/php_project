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
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$allAppointmentsCount = $stmt->fetchColumn();

?>
<?php
echo '
<div class="sidebar-content">
    <div class="sidebar-header">
        <h3>🏥 لوحة التحكم</h3>
        <button class="close-sidebar" id="closeSidebarBtn">✕</button>
    </div>
    <div class="user-profile">
        <div class="user-name">'.$_SESSION['user_name'].'</div>
        <div class="user-email">'.$_SESSION['email'].'</div>
    </div>
    <a href="dashboard.php" class="nav-btn active" data-tab="doctors">👨‍⚕️ الأطباء</a>
    <a href="patient_appointments.php" class="nav-btn" data-tab="appointments">📅 مواعيدي <span class="badge">'. $allAppointmentsCount .'</span></a>
    <a href="?logout=1" style="text-decoration: none;">
        <button class="nav-btn logout-btn">🚪 تسجيل خروج</button>
    </a>
</div>';