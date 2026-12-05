<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();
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
        $error = 'Please fill out all fields.';
    } else {
        $database = new Database();
        $db = $database->getConnection();
        $ticketModel = new Ticket($db);

        $newTicketId = $ticketModel->create($_SESSION['user_id'], $subject, $category, $question);
        if ($newTicketId) {
            header("Location: view_ticket.php?id=" . $newTicketId . "&created=1");
            exit();
        } else {
            $error = 'An error occurred while creating the ticket.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div style="max-width: 680px; margin: 30px auto;" class="card">
    <div class="card-header">
        <h2>Submit an Admissions Inquiry</h2>
        <a href="student_dashboard.php" class="btn btn-secondary" style="font-size: 0.85rem;">Back to Tickets</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-gr