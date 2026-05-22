<?php
session_start();
require_once '../connect.php'; // تأكد من المسار الصحيح

// التحقق من أن المستخدم مسجل الدخول ودوره admin
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// معالجة إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // التحقق من المدخلات
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'الرجاء تعبئة جميع الحقول المطلوبة.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صالح.';
    } elseif (strlen($password) < 6) {
        $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
    } else {
        // التحقق من عدم وجود البريد مسبقاً
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'البريد الإلكتروني مسجل بالفعل.';
        } else {
            // تشفير كلمة المرور وإدراج الطبيب
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO user (name, email, password, role, specialty) VALUES (?, ?, ?, 'doctor', ?)");
            try {
                $stmt->execute([$name, $email, $hashed, $specialty]);
                $_SESSION['success_message'] = 'تمت إضافة الطبيب بنجاح.';
                header('Location: doctors.php');
                exit; // منع تنفيذ باقي الكود

                $_POST = []; // تفريغ البيانات المعاد تعبئتها
            } catch (PDOException $e) {
                $error = 'حدث خطأ: ' . $e->getMessage();
            }
        }
    }
}

// تضمين دوال القالب
require_once 'layout/functions.php';


startSection('content');
?>
<div class="doctor-form-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin:0; color:#2d3748;">➕ إضافة طبيب جديد</h2>
        <a href="doctors.php" class="back-link">← العودة لقائمة الأطباء</a>
    </div>

    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="doctor-form-group">
            <label>الاسم كاملاً *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>
        <div class="doctor-form-group">
            <label>التخصص</label>
            <input type="text" name="specialty" value="<?= htmlspecialchars($_POST['specialty'] ?? '') ?>" placeholder="مثال: قلب وأوعية دموية">
        </div>
        <div class="doctor-form-group">
            <label>البريد الإلكتروني *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="doctor-form-group">
            <label>كلمة المرور *</label>
            <input type="password" name="password" required>
            <small style="color:#666;">يجب أن تكون 6 أحرف على الأقل</small>
        </div>
        <button type="submit" class="submit-btn">💾 حفظ الطبيب</button>
    </form>
</div>
<?php
endSection('content');

extend('layout/main.php');
?>