<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $database = new Database();
        $db = $database->getConnection();
        $userModel = new User($db);

        $user = $userModel->login($email, $password);
        if ($user) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email']= $user['email'];
            $_SESSION['role']      = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit();
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div style="max-width: 480px; margin: 40px auto;" class="card">
    <div class="card-header">
        <h2>Portal Login</h2>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
    </form>

    <div class="alert alert-info" style="margin-top: 20px; font-size: 0.85rem;">
        <strong>Demo Accounts for Evaluation:</strong><br>
        • <b>Admin:</b> <code>admin@aqsa.edu.ps</code> | Pass: <code>password</code><br>
        • <b>Student:</b> <code>student@aqsa.edu.ps</code> | Pass: <code>password</code>
    </div>

    <p style="text-align: center; font-size: 0.9rem;">
        New student? <a href="register.php">Register here</a>
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>