<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

// فحص أمني: يجب أن يكون مسجلاً كطالب
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = trim($_POST['subject'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $question = trim($_POST['question'] ?? '');

    if (empty($subject) || empty($category) || empty($question)) {
        $error = 'Please fill out all required fields.';
    } else {
        try {
            $database = new Database();
            $db = $database->getConnection();
            $ticketModel = new Ticket($db);

            $newTicketId = $ticketModel->create($_SESSION['user_id'], $subject, $category, $question);
            if ($newTicketId) {
                header("Location: view_ticket.php?id=" . $newTicketId . "&created=1");
                exit();
            } else {
                $error = 'Failed to create the ticket. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div style="max-width: 720px; margin: 0 auto;" class="card">
    <div class="card-header">
        <div>
            <h2>Submit an Admissions Inquiry</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 4px;">Fill in the form below to send your request directly to Admissions staff.</p>
        </div>
        <a href="student_dashboard.php" class="btn btn-secondary" style="font-size: 0.85rem;">&larr; Back to Tickets</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="subject">Subject / Summary *</label>
            <input type="text" id="subject" name="subject" placeholder="e.g., Missing Official High School Transcript" required value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="category">Inquiry Category *</label>
            <select id="category" name="category" required>
                <option value="">-- Choose Category --</option>
                <option value="registration" <?= (isset($_POST['category']) && $_POST['category'] === 'registration') ? 'selected' : '' ?>>Course / Semester Registration</option>
                <option value="documents" <?= (isset($_POST['category']) && $_POST['category'] === 'documents') ? 'selected' : '' ?>>Documents & Certificates</option>
                <option value="general" <?= (isset($_POST['category']) && $_POST['category'] === 'general') ? 'selected' : '' ?>>General Inquiry</option>
            </select>
        </div>

        <div class="form-group">
            <label for="question">Your Question / Problem Details *</label>
            <textarea id="question" name="question" placeholder="Describe your issue in detail so Admissions staff can assist you effectively..." required><?= htmlspecialchars($_POST['question'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 1rem;">
            Submit Inquiry Ticket &rarr;
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>