<?php
// بدء الجلسة للتحقق من هوية الزائر
session_start();

// توجيه المستخدم حسب دوره أو إرساله لصفحة الدخول
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        header("Location: student_dashboard.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
