<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

// حماية الصفحة: مخصصة للطلاب فقط
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$errorMessage = '';

// معالجة إرسال التذكرة الجديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = trim($_POST['subject'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $question = trim($_POST['question'] ?? '');

    if (empty($subject) || empty($category) || empty($question)) {
        $errorMessage = 'Please complete all required fields / يرجى تعبئة جميع الحقول';
    } else {
        $database    = new Database();
        $db          = $database->getConnection();
        $ticketModel = new Ticket($db);

        // فتح التذكرة وتسجيل الحدث في Log
        $newTicketId = $ticketModel->open((int) $_SESSION['user_id'], $subject, $category, $question);
        if ($newTicketId) {
            header("Location: view_ticket.php?id=" . $newTicketId . "&created=1");
            exit();
        } else {
            $errorMessage = 'Failed to submit inquiry. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- واجهة إرسال استفسار جديد -->
<div class="card card-form">
    <div class="card-header">
        <div>
            <h2>Submit Admissions Inquiry</h2>
            <p class="card-subtitle">تقديم طلب واستفسار إلى عمادة القبول والتسجيل</p>
        </div>
        <a href="student_dashboard.php" class="btn btn-secondary btn-sm">&larr; Back / رجوع</a>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="subject">Subject / Summary * (عنوان الاستفسار)</label>
            <input type="text" id="subject" name="subject" placeholder="e.g., Missing Official High School Transcript" required value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="category">Inquiry Category * (تصنيف الاستفسار)</label>
            <select id="category" name="category" required>
                <option value="">-- Choose Category / اختر التصنيف --</option>
                <option value="registration" <?= (isset($_POST['category']) && $_POST['category'] === 'registration') ? 'selected' : '' ?>>Course / Registration (تسجيل الفصول والمواد)</option>
                <option value="documents" <?= (isset($_POST['category']) && $_POST['category'] === 'documents') ? 'selected' : '' ?>>Documents & Certificates (شهادات وأوراق ثبوتية)</option>
                <option value="general" <?= (isset($_POST['category']) && $_POST['category'] === 'general') ? 'selected' : '' ?>>General Inquiry (استفسار عام)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="question">Your Question Details * (تفاصيل السؤال والاستفسار)</label>
            <textarea id="question" name="question" placeholder="Describe your inquiry clearly so Admissions staff can assist you..." required><?= htmlspecialchars($_POST['question'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Submit Inquiry Ticket &rarr; / إرسال التذكرة</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>