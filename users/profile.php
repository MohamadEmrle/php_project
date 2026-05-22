<?php
session_start();
require_once '../connect.php';

// التحقق من وجود الجلسة
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// بيانات المستخدم من الجلسة
$userId = $_SESSION['id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$role = $_SESSION['role'];
$specialty = ($role == 'admin') ? null : ($_SESSION['specialty'] ?? '');

require_once 'layout/functions.php';

startSection('content');
?>

<div class="profile-container" style="max-width: 800px; margin: 30px auto;">
    <!-- بطاقة البروفايل الرئيسية -->
    <div class="profile-card">
        <!-- رأس البطاقة مع الصورة الرمزية -->
        <div class="profile-header">
            <div class="avatar-wrapper">
                <div class="avatar">
                    <?php
                    $initial = mb_substr($name, 0, 1, 'UTF-8');
                    echo strtoupper($initial);
                    ?>
                </div>
                <div class="avatar-badge">
                    <?= $role == 'admin' ? '👑' : ($role == 'doctor' ? '⚕️' : '👤') ?>
                </div>
            </div>
            <h2><?= htmlspecialchars($name) ?></h2>
            <p class="role-badge"><?= $role == 'admin' ? 'مدير النظام' : ($role == 'doctor' ? 'طبيب' : 'مريض') ?></p>
        </div>

        <!-- معلومات الحساب -->
        <div class="profile-info">
            <div class="info-item">
                <div class="info-icon">📧</div>
                <div class="info-details">
                    <span class="info-label">البريد الإلكتروني</span>
                    <span class="info-value"><?= htmlspecialchars($email) ?></span>
                </div>
            </div>

            <?php if ($role == 'doctor' && !empty($specialty)): ?>
                <div class="info-item">
                    <div class="info-icon">🔬</div>
                    <div class="info-details">
                        <span class="info-label">التخصص</span>
                        <span class="info-value"><?= htmlspecialchars($specialty) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="info-item">
                <div class="info-icon">🆔</div>
                <div class="info-details">
                    <span class="info-label">
                        <?php if ($role == 'admin'): ?>
                            رقم المدير
                        <?php elseif ($role == 'doctor'): ?>
                            رقم الطبيب
                        <?php endif; ?>
                    </span>
                    <span class="info-value">#<?= htmlspecialchars($userId) ?></span>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">👤</div>
                <div class="info-details">
                    <span class="info-label">الاسم الكامل</span>
                    <span class="info-value"><?= htmlspecialchars($name) ?></span>
                </div>
            </div>
        </div>

        <!-- أزرار الإجراءات -->
        <div class="profile-actions">
            <a href="dashboard.php" class="btn btn-secondary">
                ← العودة إلى لوحة التحكم
            </a>
        </div>
    </div>
</div>

<style>
    .profile-container {
        direction: rtl;
        font-family: 'Cairo', 'Segoe UI', sans-serif;
    }

    .profile-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 32px;
        box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.2);
    }

    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 40px 20px 30px;
        text-align: center;
        color: white;
    }

    .avatar-wrapper {
        position: relative;
        display: inline-block;
    }

    .avatar {
        width: 110px;
        height: 110px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: bold;
        color: #764ba2;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        border: 4px solid rgba(255, 255, 255, 0.6);
        transition: transform 0.3s;
    }

    .avatar:hover {
        transform: scale(1.02);
    }

    .avatar-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #f59e0b;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        border: 2px solid white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .profile-header h2 {
        margin: 15px 0 5px;
        font-size: 26px;
        font-weight: 700;
    }

    .role-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 500;
    }

    .profile-info {
        padding: 25px 30px;
        background: white;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 15px 0;
        border-bottom: 1px solid #eef2f6;
        transition: background 0.2s;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #f0f4ff, #e9eefc);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #667eea;
    }

    .info-details {
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 10px;
    }

    .info-label {
        font-weight: 600;
        color: #4a5568;
        font-size: 14px;
    }

    .info-value {
        color: #1e293b;
        font-weight: 500;
        background: #f1f5f9;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 14px;
    }

    .profile-actions {
        padding: 20px 30px 30px;
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
        background: white;
        border-top: 1px solid #eef2f6;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 40px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        box-shadow: 0 5px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #1e293b;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }

    /* استجابة للشاشات الصغيرة */
    @media (max-width: 640px) {
        .profile-info {
            padding: 20px;
        }

        .info-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .info-details {
            width: 100%;
            justify-content: space-between;
        }

        .profile-actions {
            flex-direction: column;
        }

        .btn {
            justify-content: center;
        }
    }
</style>

<?php
endSection('content');
extend('layout/main.php');
?>