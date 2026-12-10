<?php
/**
 * =========================================================================
 * Project: Student Admissions Inquiry System (Capstone Project)
 * Course: Web Programming II (ITCS3316) - First Semester 2026/2027
 * University: Al-Aqsa University – Gaza
 * Faculty: Faculty of Computers and Information Technology
 * Instructor: Eng. Khaled M. Almunirawi
 * Student: Deema Mohammed AL-Maqadma (2320230766)
 * =========================================================================
 */

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';

// التحقق من بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إذا كان المستخدم مسجل دخول مسبقاً يتم توجيهه للرئيسية
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$errorMessage = '';

// معالجة طلب تسجيل الدخول عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errorMessage = 'Please enter both email and password.';
    } else {
        $database  = new Database();
        $db        = $database->getConnection();
        $userModel = new User($db);

        // التحقق من صحة بيانات الدخول عبر دالة authenticate
        $user = $userModel->authenticate($email, $password);
        if ($user) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email']= $user['email'];
            $_SESSION['role']      = $user['role'];

            header("Location: " . ($user['role'] === 'admin' ? 'admin_dashboard.php' : 'student_dashboard.php'));
            exit();
        } else {
            $errorMessage = 'Invalid email or password.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- واجهة تسجيل الدخول المصغرة والأنيقة -->
<div class="card card-form">
    <div class="card-header">
        <h2>Portal Login</h2>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <!-- نموذج إدخال البريد وكلمة ال-->
    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
    </form>

    <!-- صندوق الحسابات التجريبية للمناقشة والفحص -->
    <div class="alert alert-info" style="margin-top: 18px; font-size: 0.82rem;">
        <strong>Demo Accounts for Evaluation:</strong><br>
        • <b>Admin:</b> <code>admin@aqsa.edu.ps</code> | Pass: <code>password</code><br>
        • <b>Student:</b> <code>student@aqsa.edu.ps</code> | Pass: <code>password</code>
    </div>

    <p style="text-align: center; font-size: 0.85rem; margin-top: 10px;">
        New student? <a href="register.php">Register here</a>
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
