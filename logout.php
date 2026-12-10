<?php
// بدء الجلسة للوصول إلى متغيراتها
session_start();

// تفريغ كافة متغيرات الجلسة من الذاكرة
$_SESSION = [];

// حذف ملف تعريف الارتباط الخاص بالجلسة من المتصفح
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// إنهاء وتدمير الجلسة تماماً وتوجيه الزائر لصفحة الدخول
session_destroy();
header("Location: login.php");
exit();