<?php
session_start();
require_once '../connect.php';
require_once 'layout/functions.php';


$error = '';
$success = '';
$patient_id = $_SESSION['user_id'];
$doctor_id  = intval($_GET['doctor_id']);
// معالجة إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $symptoms  = trim($_POST['symptoms'] ?? '');
    $notes     = trim($_POST['notes'] ?? '');

    if (empty($diagnosis) || empty($symptoms)) {
        $error = 'التشخيص والأعراض مطلوبة.';
    } else {
        // إدراج الإضبارة الطبية
        $stmt = $pdo->prepare("INSERT INTO dossier (patient_id, user_id, diagnosis, symptoms, notes) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$patient_id, $doctor_id, $diagnosis, $symptoms, $notes])) {
            $_SESSION['success_message'] = 'تم إضافة الإضبارة الطبية بنجاح';
            header('Location: dashboard.php');
            $_POST = [];
        } else {
            $error = 'حدث خطأ أثناء حفظ الإضبارة. حاول مرة أخرى.';
        }
    }
}

startSection('content');
?>

<div class="form-container">
    <h2>📋 إضافة إضبارة طبية</h2>
    <div class="patient-info">
        <strong>👤 المريض:</strong> <?= htmlspecialchars($_SESSION['user_name']) ?>
    </div>

    <?php if ($error): ?>
        <div class="message error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="message success">✅ <?= htmlspecialchars($success) ?></div>
        <a href="patients_list.php" class="back-link">← العودة إلى قائمة المرضى</a>
    <?php endif; ?>

    <?php if (!$success): ?>
        <form method="post">
            <input type="hidden" name="patient_id" value="<?= $_SESSION['user_id'] ?>">
            <div class="form-group">
                <label>🩺 التشخيص *</label>
                <textarea name="diagnosis" rows="3" placeholder="مثال: التهاب الحلق، ارتفاع ضغط الدم..." required><?= htmlspecialchars($_POST['diagnosis'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>🤒 الأعراض *</label>
                <textarea name="symptoms" rows="3" placeholder="مثال: حرارة، كحة، صداع..." required><?= htmlspecialchars($_POST['symptoms'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>📝 ملاحظات (اختياري)</label>
                <textarea name="notes" rows="2" placeholder="أي ملاحظات إضافية..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
            </div>
            <button type="submit">💾 حفظ الإضبارة</button>
        </form>
    <?php endif; ?>
</div>
<?php
endSection('content');

extend('layout/main.php');
?>