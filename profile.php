<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';

session_start();

// حماية الصفحة للمسجلين فقط
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database  = new Database();
$db        = $database->getConnection();
$userModel = new User($db);

$userId = (int) $_SESSION['user_id'];
$user   = $userModel->getById($userId);

$errorMessage   = '';
$successMessage = '';

// معالجة تحديث الملف الشخصي
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName   = trim($_POST['first_name'] ?? '');
    $lastName    = trim($_POST['last_name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $newPassword = $_POST['new_password'] ?? null;

    if (empty($firstName) || empty($lastName) || empty($email)) {
        $errorMessage = 'First name, last name, and email are required.';
    } else {
        try {
            // تحديث بيانات المستخدم
            $userModel->updateProfile($userId, $firstName, $lastName, $email, $newPassword);
            $_SESSION['user_name']  = $firstName . ' ' . $lastName;
            $_SESSION['user_email'] = $email;
            $user = $userModel->getById($userId);
            $successMessage = 'Profile updated successfully / تم تحديث البيانات بنجاح';
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- واجهة تعديل الملف الشخصي -->
<div class="card card-form">
    <div class="card-header">
        <div>
            <h2>Edit Profile</h2>
            <p class="card-subtitle">تعديل الملف الشخصي</p>
        </div>
        <span class="badge badge-in-progress"><?= ucfirst($_SESSION['role']) ?></span>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>
    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="first_name">First Name / الاسم الأول</label>
            <input type="text" id="first_name" name="first_name" required value="<?= htmlspecialchars($user['first_name']) ?>">
        </div>
        <div class="form-group">
            <label for="last_name">Last Name / اسم العائلة</label>
            <input type="text" id="last_name" name="last_name" required value="<?= htmlspecialchars($user['last_name']) ?>">
        </div>
        <div class="form-group">
            <label for="email">Email Address / البريد الإلكتروني</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>">
        </div>
        <div class="form-group">
            <label for="new_password">New Password <span class="label-sub">(Leave blank to keep current / اتركها فارغة للإبقاء على الحالية)</span></label>
            <input type="password" id="new_password" name="new_password" placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Save Changes / حفظ التعديلات</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>