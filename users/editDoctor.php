<?php
session_start();
require_once '../connect.php';

// التحقق من أن المستخدم مسجل الدخول ودوره admin
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// الحصول على معرف الطبيب من الرابط
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: doctors.php');
    exit;
}

// جلب بيانات الطبيب الحالية
$stmt = $pdo->prepare("SELECT id, name, specialty, email FROM user WHERE id = ? AND role = 'doctor'");
$stmt->execute([$id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    header('Location: doctors.php');
    exit;
}

$error = '';

// معالجة تحديث البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // التحقق من المدخلات
    if (empty($name) || empty($email)) {
        $error = 'الاسم والبريد الإلكتروني مطلوبان.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صالح.';
    } else {
        // التحقق من عدم استخدام البريد من قبل طبيب آخر (باستثناء هذا الطبيب)
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $error = 'البريد الإلكتروني مسجل بالفعل لطبيب آخر.';
        } else {
            // تحديث البيانات (بدون تغيير كلمة المرور)
            $stmt = $pdo->prepare("UPDATE user SET name = ?, specialty = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $specialty, $email, $id]);
            
            $_SESSION['success_message'] = '✅ تم تعديل بيانات الطبيب بنجاح.';
            header('Location: doctors.php');
            exit;
        }
    }
}

// تضمين دوال القالب
require_once 'layout/functions.php';



startSection('content');
?>
<div class="doctor-form-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin:0; color:#2d3748;">✏️ تعديل بيانات الطبيب</h2>
        <a href="doctors.php" class="back-link">← العودة لقائمة الأطباء</a>
    </div>

    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="doctor-form-group">
            <label>الاسم كاملاً *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" required>
        </div>
        <div class="doctor-form-group">
            <label>التخصص</label>
            <input type="text" name="specialty" value="<?= htmlspecialchars($doctor['specialty'] ?? '') ?>" placeholder="مثال: قلب وأوعية دموية">
        </div>
        <div class="doctor-form-group">
            <label>البريد الإلكتروني *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($doctor['email']) ?>" required>
        </div>
        <button type="submit" class="submit-btn">💾 حفظ التغييرات</button>
    </form>
</div>
<?php
endSection('content');

extend('layout/main.php');
?>