<?php
// register.php - تسجيل مريض جديد
session_start();
require_once '../connect.php'; // ملف الاتصال بقاعدة البيانات

$error = '';
$success = '';

// معالجة النموذج عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // التحقق من الحقول
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $error = 'جميع الحقول مطلوبة.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صالح.';
    } elseif ($password !== $confirm) {
        $error = 'كلمة المرور غير متطابقة.';
    } elseif (strlen($password) < 6) {
        $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
    } else {
        // التحقق من وجود البريد الإلكتروني مسبقاً
        $stmt = $pdo->prepare("SELECT id FROM patient WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'البريد الإلكتروني مسجل بالفعل.';
        } else {
            // تشفير كلمة المرور وإدراج المستخدم
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO patient (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
            try {
                $stmt->execute([$firstName, $lastName, $email, $hash]);
                // تسجيل نجاح وإعادة توجيه إلى index.php بعد 1 ثانية (اختياري)
                $_SESSION['register_success'] = 'تم إنشاء الحساب بنجاح. يمكنك تسجيل الدخول الآن.';
                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                $error = 'حدث خطأ في قاعدة البيانات. الرجاء المحاولة لاحقاً.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>إنشاء حساب جديد - نظام العيادة الذكية</title>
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

        .bubble1 { width: 300px; height: 300px; top: -100px; right: -100px; animation: float1 20s infinite ease-in-out; }
        .bubble2 { width: 400px; height: 400px; bottom: -150px; left: -150px; animation: float2 15s infinite ease-in-out; }
        .bubble3 { width: 150px; height: 150px; top: 50%; left: 10%; animation: float3 25s infinite ease-in-out; }
        .bubble4 { width: 200px; height: 200px; bottom: 20%; right: 5%; animation: float4 18s infinite ease-in-out; }

        .card {
            position: relative;
            z-index: 10;
            width: 520px;
            max-width: 90%;
            animation: fadeInUp 0.6s ease-out;
        }

        .card-inner {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .logo-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .logo-circle svg {
            width: 40px;
            height: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .title {
            font-size: 26px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 13px;
            color: #718096;
        }

        .form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
        }

        .label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #4a5568;
        }

        .label svg {
            width: 18px;
            height: 18px;
        }

        .input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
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

        .btn-register {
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

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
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

        /* رسائل الخطأ والنجاح */
        .alert {
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-error {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            color: #c53030;
        }
        .alert-success {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #2f855a;
        }

        /* الرسوم المتحركة */
        @keyframes float1 { 0%,100%{transform:translate(0,0)}50%{transform:translate(30px,30px)}}
        @keyframes float2 { 0%,100%{transform:translate(0,0)}50%{transform:translate(-40px,-20px)}}
        @keyframes float3 { 0%,100%{transform:translate(0,0)}50%{transform:translate(20px,-30px)}}
        @keyframes float4 { 0%,100%{transform:translate(0,0)}50%{transform:translate(-20px,40px)}}
        @keyframes fadeInUp { from{opacity:0;transform:translateY(40px)} to{opacity:1;transform:translateY(0)}}
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(102,126,234,0.7)}70%{box-shadow:0 0 0 15px rgba(102,126,234,0)}100%{box-shadow:0 0 0 0 rgba(102,126,234,0)}}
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
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M2 17L12 22L22 17" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M2 12L12 17L22 12" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <div class="header">
                <h1 class="title">إنشاء حساب جديد</h1>
                <p class="subtitle">انضم إلينا للاستفادة من خدمات العيادة</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <span>⚠️</span> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <span>✓</span> <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form class="form" method="post" action="">
                <div class="row">
                    <div class="input-group">
                        <label class="label">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21V19C20 16.8 18.2 15 16 15H8C5.8 15 4 16.8 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <span>الاسم الأول</span>
                        </label>
                        <input type="text" name="first_name" class="input" placeholder="أحمد" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
                    </div>
                    <div class="input-group">
                        <label class="label">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21V19C20 16.8 18.2 15 16 15H8C5.8 15 4 16.8 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <span>الاسم الأخير</span>
                        </label>
                        <input type="text" name="last_name" class="input" placeholder="محمد" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="input-group">
                    <label class="label">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span>البريد الإلكتروني</span>
                    </label>
                    <input type="email" name="email" class="input" placeholder="example@domain.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="input-group">
                    <label class="label">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="5" y="11" width="14" height="11" rx="2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M7 11V7C7 4.2 9.2 2 12 2C14.8 2 17 4.2 17 7V11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="12" cy="16" r="1" fill="currentColor"/>
                        </svg>
                        <span>كلمة المرور</span>
                    </label>
                    <input type="password" name="password" class="input" placeholder="••••••••" required>
                </div>

                <div class="input-group">
                    <label class="label">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="5" y="11" width="14" height="11" rx="2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M7 11V7C7 4.2 9.2 2 12 2C14.8 2 17 4.2 17 7V11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="12" cy="16" r="1" fill="currentColor"/>
                        </svg>
                        <span>تأكيد كلمة المرور</span>
                    </label>
                    <input type="password" name="confirm_password" class="input" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-register">إنشاء حساب</button>
            </form>

            <div class="footer">
                <a href="index.php" class="link">لديك حساب بالفعل؟ <strong>سجل دخول</strong></a>
            </div>
        </div>
    </div>
</body>
</html>