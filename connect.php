<?php
// db.php - اتصال PDO بقاعدة بيانات نظام العيادة

// إعدادات الاتصال بقاعدة البيانات
$host = 'localhost';        // خادم قاعدة البيانات (غالباً localhost)
$dbname = 'clinicsystem';   // اسم قاعدة البيانات الخاصة بنظام العيادة
$username = 'root';         // اسم المستخدم (في XAMPP/WAMP عادةً root)
$password = '';             // كلمة المرور (في XAMPP/WAMP فارغة)

// محاولة إنشاء الاتصال
try {
    // إنشاء كائن PDO مع تعيين charset=utf8mb4 لدعم العربية والرموز التعبيرية
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // ضبط وضع الإبلاغ عن الأخطاء: استثناءات (مفيد أثناء التطوير)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // جلب البيانات كمصفوفة ترابطية (associative) افتراضياً
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // تعطيل المحاكاة للمساعدة في منع SQL Injection (اختياري، لكن مفيد)
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
    // (اختياري) تعيين ترميز الاتصال لضمان التعامل العربي
    $pdo->exec("SET NAMES utf8mb4");
    
    // echo "تم الاتصال بنجاح."; // يمكنك تفعيل هذا للاختبار
} catch (PDOException $e) {
    // في حال فشل الاتصال: إيقاف التنفيذ وعرض رسالة خطأ (غير آمن في الإنتاج)
    // يمكنك تسجيل الخطأ في ملف logs بدلاً من العرض المباشر
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>