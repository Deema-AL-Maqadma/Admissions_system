<?php
// بدء جلسة العمل في حال لم تكن مبدوءة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admissions Inquiry System | Al-Aqsa University</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- شريط التنقل العلوي الموحد -->
<nav class="navbar">
    <div class="container">
        <div class="brand">
            <a href="index.php">🏛️ Al-Aqsa Admissions Portal</a>
        </div>
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php">Dashboard (لوحة التحكم)</a>
                <?php else: ?>
                    <a href="student_dashboard.php">My Tickets (تذاكري)</a>
                    <a href="create_ticket.php" class="nav-link-highlight">+ New Ticket (تذكرة جديدة)</a>
                <?php endif; ?>
                <a href="profile.php">Profile (الملف)</a>
                <span class="user-pill">
                    <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?> (<?= ucfirst($_SESSION['role'] ?? '') ?>)
                </span>
                <a href="logout.php" class="nav-link-logout">Logout (خروج)</a>
            <?php else: ?>
                <a href="login.php">Login (دخول)</a>
                <a href="register.php">Register (تسجيل)</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container">