<?php
session_start();
require_once '../connect.php'; // يجب أن ينشئ $pdo

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'الرجاء تعبئة البريد الإلكتروني وكلمة المرور.';
    } else {
        // استعلام آمن باستخدام PDO (لاحظ جدول user وليس users)
        $stmt = $pdo->prepare("SELECT id, name, specialty, email, password, role FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // دعم كل من bcrypt و sha1 (مع ترقية تلقائية)
            $passwordValid = false;

            // التحقق من bcrypt أولاً (للمستخدمين الذين تم تحديثهم)
            if (password_verify($password, $user['password'])) {
                $passwordValid = true;
            }
            // إذا كانت كلمة المرور مشفرة بـ sha1 (طول 40 حرفاً سداسي عشري)
            elseif (strlen($user['password']) == 40 && ctype_xdigit($user['password']) && sha1($password) === $user['password']) {
                $passwordValid = true;
                // ترقية التشفير إلى bcrypt بعد نجاح تسجيل الدخول
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE user SET password = ? WHERE id = ?");
                $updateStmt->execute([$newHash, $user['id']]);
                // تحديث كلمة المرور في $user للجلسة (اختياري)
                $user['password'] = $newHash;
            }

            if ($passwordValid) {
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['specialty'] = $user['specialty'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
            }
        } else {
            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>تسجيل الدخول - نظام العيادة الذكية</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        .gradient-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 0;
        }

        .bubble {
            position: fixed;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .bubble1 {
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
            animation: float1 20s infinite ease-in-out;
        }

        .bubble2 {
            width: 400px;
            height: 400px;
            bottom: -150px;
            left: -150px;
            animation: float2 15s infinite ease-in-out;
        }

        .bubble3 {
            width: 150px;
            height: 150px;
            top: 50%;
            left: 10%;
            animation: float3 25s infinite ease-in-out;
        }

        .bubble4 {
            width: 200px;
            height: 200px;
            bottom: 20%;
            right: 5%;
            animation: float4 18s infinite ease-in-out;
        }

        .card {
            position: relative;
            z-index: 10;
            width: 460px;
            max-width: 90%;
            animation: fadeInUp 0.6s ease-out;
        }

        .card-inner {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            padding: 45px 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .logo-circle svg {
            width: 45px;
            height: 45px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .title {
            font-size: 28px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 14px;
            color: #718096;
        }

        /* رسالة الخطأ */
        .error-alert {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shake 0.5s ease;
        }

        .error-icon {
            font-size: 18px;
        }

        .error-text {
            color: #c53030;
            font-size: 14px;
            font-weight: 500;
        }

        .form {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #4a5568;
        }

        .label svg {
            width: 18px;
            height: 18px;
        }

        .input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f7fafc;
            font-family: inherit;
            outline: none;
        }

        .input:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            font-family: inherit;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #edf2f7;
        }

        .link {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .link:hover {
            color: #764ba2;
        }

        /* الرسوم المتحركة */
        @keyframes float1 {

            0%,
            100% {
                transform: translate(0, 0)
            }

            50% {
                transform: translate(30px, 30px)
            }
        }

        @keyframes float2 {

            0%,
            100% {
                transform: translate(0, 0)
            }

            50% {
                transform: translate(-40px, -20px)
            }
        }

        @keyframes float3 {

            0%,
            100% {
                transform: translate(0, 0)
            }

            50% {
                transform: translate(20px, -30px)
            }
        }

        @keyframes float4 {

            0%,
            100% {
                transform: translate(0, 0)
            }

            50% {
                transform: translate(-20px, 40px)
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7)
            }

            70% {
                box-shadow: 0 0 0 15px rgba(102, 126, 234, 0)
            }

            100% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0)
            }
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0)
            }

            25% {
                transform: translateX(-5px)
            }

            75% {
                transform: translateX(5px)
            }
        }
    </style>
</head>

<body>
    <div class="gradient-bg"></div>
    <div class="bubble bubble1"></div>
    <div class="bubble bubble2"></div>
    <div class="bubble bubble3"></div>
    <div class="bubble bubble4"></div>

    <div class="card">
        <div class="card-inner">
            <div class="logo-wrapper">
                <div class="logo-circle">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M2 17L12 22L22 17" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M2 12L12 17L22 12" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </div>
            </div>
            <div class="header">
                <h1 class="title">مرحباً بك</h1>
                <p class="subtitle">سجل الدخول للوصول إلى حسابك</p>
            </div>

            <?php if ($error): ?>
                <div class="error-alert">
                    <span class="error-icon">⚠️</span>
                    <span class="error-text"><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form class="form" method="post" action="">
                <div class="input-group">
                    <label class="label">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <span>البريد الإلكتروني</span>
                    </label>
                    <input type="email" name="email" class="input" placeholder="admin@admin.com" required autocomplete="new-email" value="">
                </div>
                <div class="input-group">
                    <label class="label">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="5" y="11" width="14" height="11" rx="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M7 11V7C7 4.2 9.2 2 12 2C14.8 2 17 4.2 17 7V11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <circle cx="12" cy="16" r="1" fill="currentColor" />
                        </svg>
                        <span>كلمة المرور</span>
                    </label>
                    <input type="password" name="password" class="input" placeholder="••••••••" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn-login">تسجيل الدخول</button>
            </form>

        </div>
    </div>
</body>

</html>