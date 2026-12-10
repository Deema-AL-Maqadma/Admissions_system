<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';

$errorMessage   = '';
$successMessage = '';

// معالجة تسجيل حساب طالب جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $errorMessage = 'All fields are required / جميع الحقول مطلوبة';
    } else {
        try {
            $database  = new Database();
            $db        = $database->getConnection();
            $userModel = new User($db);

            // إنشاء الحساب وتشفير كلمة المرور
            if ($userModel->register($firstName, $lastName, $email, $password)) {
                $successMessage = 'Account created successfully! You can now <a href="login.php">Login here</a>.';
            }
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- واجهة إنشاء حساب طالب جديد -->
<div class="card card-form">
    <div class="card-header">
        <div>
            <h2>Student Registration</h2>
            <p class="card-subtitle">إنشاء حساب طالب جديد</p>
        </div>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= $successMessage ?></div>
    <?php else: ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="first_name">First Name / الاسم الأول</label>
                <input type="text" id="first_name" name="first_name" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="last_name">Last Name / اسم العائلة</label>
                <input type="text" id="last_name" name="last_name" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email">Institutional Email / البريد الجامعي</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">Password / كلمة المرور (min 6 characters)</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Student Account / تسجيل الحساب</button>
        </form>
    <?php endif; ?>

    <p style="text-align: center; font-size: 0.85rem; margin-top: 14px;">
        Already have an account? <a href="login.php" style="color: var(--crimson-accent); font-weight: 600;">Login here / تسجيل الدخول</a>
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>