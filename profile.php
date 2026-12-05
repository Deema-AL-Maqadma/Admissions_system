<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$userModel = new User($db);

$userId = $_SESSION['user_id'];
$user = $userModel->findById($userId);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName   = trim($_POST['first_name'] ?? '');
    $lastName    = trim($_POST['last_name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';

    if (empty($firstName) || empty($lastName) || empty($email)) {
        $error = 'First name, last name, and email are required.';
    } else {
        try {
            $userModel->updateProfile($userId, $firstName, $lastName, $email, $newPassword);
            $_SESSION['user_name'] = $firstName . ' ' . $lastName;
            $_SESSION['user_email']= $email;
            $user = $userModel->findById($userId);
            $success = 'Profile updated successfully!';
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div style="max-width: 600px; margin: 30px auto;" class="card">
    <div class="card-header">
        <h2>Edit Profile</h2>
        <span class="badge badge-in-progress"><?php echo ucfirst($_SESSION['role']); ?></span>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" required value="<?php echo htmlspecialchars($user['first_name']); ?>">
        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" required value="<?php echo htmlspecialchars($user['last_name']); ?>">
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>">
        </div>
        <div class="form-group">
            <label>New Password (Leave blank to keep current password)</label>
            <input type="password" name="new_password" placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>