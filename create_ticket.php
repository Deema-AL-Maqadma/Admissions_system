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

// معالجة فتح تذكرة جديدة عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = trim($_POST['subject'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $question = trim($_POST['question'] ?? '');

    if (empty($subject) || empty($category) || empty($question)) {
        $errorMessage = 'Please complete all required fields.';
    } else {
        $database    = new Database();
        $db          = $database->getConnection();
        $ticketModel = new Ticket($db);

        // إنشاء التذكرة بحالة مفتوحة وتسجيل الحدث في السجل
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

<!-- واجهة تقديم التذكرة بحجم متناسق ومريح -->
<div class="card card-form">
    <div class="card-header">
        <h2>Submit Admissions Inquiry</h2>
        <a href="student_dashboard.php" class="btn btn-secondary" style="font-size: 0.8rem;">&larr; Back</a>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <!-- نموذج بيانات الاستفسار والتصنيف والسؤال -->
    <form method="POST" action="">
        <div class="form-group">
            <label for="subject">Subject / Summary *</label>
            <input type="text" id="subject" name="subject" placeholder="e.g., Missing Official Transcript" required value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="category">Category *</label>
            <select id="category" name="category" required>
                <option value="">Choose Category</option>
                <option value="registration" <?= (isset($_POST['category']) && $_POST['category'] === 'registration') ? 'selected' : '' ?>>Course / Registration</option>
                <option value="documents" <?= (isset($_POST['category']) && $_POST['category'] === 'documents') ? 'selected' : '' ?>>Documents & Certificates</option>
                <option value="general" <?= (isset($_POST['category']) && $_POST['category'] === 'general') ? 'selected' : '' ?>>General Inquiry</option>
            </select>
        </div>

        <div class="form-group">
            <label for="question">Inquiry Details *</label>
            <textarea id="question" name="question" placeholder="Explain your question clearly so staff can help you..." required><?= htmlspecialchars($_POST['question'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Inquiry &rarr;</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>