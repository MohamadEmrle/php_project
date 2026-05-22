<?php

if ($_SESSION['role'] == 'admin') {
    echo '
        <div class="top-bar">
        <div class="top-bar-title">
            <h1 class="page-title">المدير ' . $_SESSION['name'] . '</h1>
        </div>
        <div style="display: flex; align-items: center; gap: 15px;">
            <a href="profile.php" style="text-decoration: none;" title="الملف الشخصي">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s;">
                    <span style="font-size: 20px;">👤</span>
                </div>
            </a>
        </div>
    </div>
    ';
} elseif ($_SESSION['role'] == 'doctor') {
    echo '
        <div class="top-bar">
        <div class="top-bar-title">
            <h1 class="page-title">📅 مرضى اليوم</h1>
        </div>
        <div style="display: flex; align-items: center; gap: 15px;">
            <a href="profile.php" style="text-decoration: none;" title="الملف الشخصي">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s;">
                    <span style="font-size: 20px;">👤</span>
                </div>
            </a>
        </div>
    </div>
    ';
}
