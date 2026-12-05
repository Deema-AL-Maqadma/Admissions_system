<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $database = new Database();
            $db = $database->getConnection();
            $user = new User($db);

            if ($user->register($firstName, $lastName, $email, $password)) {
                $success = 'Account created successfully! You can now <a href="login.php">Login here</a>.';
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div style="max-width: 480px; margin: 40px auto;" class="card">
    <div class="card-header">
        <h2>Student Registration</h2>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php else: ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" required value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" required value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Create Student Account</button>
        </form>
    <?php endif; ?>

    <p style="margin-top: 15px; text-align: center; font-size: 0.9rem;">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>