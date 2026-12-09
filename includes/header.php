<?php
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
<nav class="navbar">
    <div class="container">
        <div class="brand">
            <a href="index.php">🎓 Al-Aqsa Admissions Portal</a>
        </div>
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php">Admin Dashboard</a>
                <?php else: ?>
                    <a href="student_dashboard.php">My Tickets</a>
                    <a href="create_ticket.php" style="color: #48bb78; font-weight: bold;">+ New Ticket</a>
                <?php endif; ?>
                <a href="profile.php">Profile</a>
                <span class="user-pill">
                    <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?> (<?= ucfirst($_SESSION['role'] ?? '') ?>)
                </span>
                <a href="logout.php" style="color: #fca5a5;">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container">