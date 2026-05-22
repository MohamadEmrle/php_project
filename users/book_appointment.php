<?php
session_start();
require_once '../connect.php';

// التأكد من أن المستخدم طبيب
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'doctor') {
    header('Location: index.php');
    exit;
}

$doctor_id = $_SESSION['id'];
$dossier_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$dossier_id) {
    die('معرف الإضبارة غير صالح.');
}

// جلب patient_id من جدول dossier
$stmt = $pdo->prepare("SELECT patient_id FROM dossier WHERE id = ? AND user_id = ?");
$stmt->execute([$dossier_id, $doctor_id]);
$dossier = $stmt->fetch();
if (!$dossier) {
    die('الإضبارة غير موجودة أو لا تخصك.');
}
$patient_id = $dossier['patient_id'];

// جلب بيانات المريض
$stmt = $pdo->prepare("SELECT first_name, last_name FROM patient WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();
if (!$patient) {
    die('المريض غير موجود.');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day  = trim($_POST['day'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');

    if (empty($day) || empty($date)) {
        $error = 'الرجاء اختيار اليوم والتاريخ.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, user_id, day, date ,time, status) VALUES (?, ?, ?, ? ,?, 'pending')");
        if ($stmt->execute([$patient_id, $doctor_id, $day, $date , $time])) {
            $updateStmt = $pdo->prepare("UPDATE dossier SET status = 1 WHERE id = ?");
            $updateStmt->execute([$dossier_id]);
            $_SESSION['success_message'] = 'تم حجز الموعد بنجاح.';
            header('Location: medical_records.php');
            exit;
        } else {
            $error = 'حدث خطأ أثناء حجز الموعد. حاول مرة أخرى.';
        }
    }
}

require_once 'layout/functions.php';
startSection('content');
?>

<div class="form-container" style="max-width: 500px; margin: 30px auto; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
    <h2>📅 حجز موعد للمريض</h2>
    <div style="background: #f7fafc; padding: 12px; border-radius: 10px; margin-bottom: 20px;">
        <strong>👤 المريض:</strong> <?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?>
    </div>

    <?php if ($error): ?>
        <div class="message error" style="background: #fee2e2; color: #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 15px;">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group" style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">🕒 الساعة</label>
            <input type="text" name="time" placeholder="مثال: 10:30" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
        </div>
        <div class="form-group" style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">📆 اليوم</label>
            <select name="day" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                <option value="">-- اختر اليوم --</option>
                <option value="السبت" <?= (isset($_POST['day']) && $_POST['day'] == 'السبت') ? 'selected' : '' ?>>السبت</option>
                <option value="الأحد" <?= (isset($_POST['day']) && $_POST['day'] == 'الأحد') ? 'selected' : '' ?>>الأحد</option>
                <option value="الإثنين" <?= (isset($_POST['day']) && $_POST['day'] == 'الإثنين') ? 'selected' : '' ?>>الإثنين</option>
                <option value="الثلاثاء" <?= (isset($_POST['day']) && $_POST['day'] == 'الثلاثاء') ? 'selected' : '' ?>>الثلاثاء</option>
                <option value="الأربعاء" <?= (isset($_POST['day']) && $_POST['day'] == 'الأربعاء') ? 'selected' : '' ?>>الأربعاء</option>
                <option value="الخميس" <?= (isset($_POST['day']) && $_POST['day'] == 'الخميس') ? 'selected' : '' ?>>الخميس</option>
                <option value="الجمعة" <?= (isset($_POST['day']) && $_POST['day'] == 'الجمعة') ? 'selected' : '' ?>>الجمعة</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">📅 التاريخ</label>
            <input type="date" name="date" value="<?= htmlspecialchars($_POST['date'] ?? '') ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
        </div>
        <button type="submit" style="width: 100%; padding: 12px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;">💾 تأكيد الحجز</button>
    </form>
    <a href="medical_records.php" style="display: inline-block; margin-top: 15px; color: #667eea;">← العودة إلى قائمة الإضبارات</a>
</div>

<?php
endSection('content');
extend('layout/main.php');
?>