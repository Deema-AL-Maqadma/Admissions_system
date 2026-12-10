<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';
require_once __DIR__ . '/classes/TicketReply.php';

session_start();

// فحص تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$ticketId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$database    = new Database();
$db          = $database->getConnection();
$ticketModel = new Ticket($db);
$replyModel  = new TicketReply($db);

$ticket = $ticketModel->getById($ticketId);

// التحقق من وجود التذكرة
if (!$ticket) {
    die("<div class='container'><div class='alert alert-danger'>Ticket not found! <a href='index.php'>Return Home</a></div></div>");
}

// فحص الملكية: منع الطالب من الاطلاع على تذاكر غيره
if ($_SESSION['role'] === 'student' && (int)$ticket['user_id'] !== (int)$_SESSION['user_id']) {
    die("<div class='container'><div class='alert alert-danger'>403 Forbidden: You are not authorized to view this ticket. <a href='student_dashboard.php'>Back to My Tickets</a></div></div>");
}

$errorMessage   = '';
$successMessage = '';

// معالجة إغلاق التذكرة من قبل موظف القبول
if (isset($_POST['close_ticket'])) {
    if ($_SESSION['role'] === 'admin') {
        if ($ticketModel->close($ticketId, (int) $_SESSION['user_id'])) {
            $ticket = $ticketModel->getById($ticketId);
            $successMessage = 'Ticket has been resolved and CLOSED. Log entry recorded.';
        }
    } else {
        $errorMessage = 'Only Admissions staff are authorized to close tickets.';
    }
}

// معالجة إضافة رد جديد
if (isset($_POST['add_reply'])) {
    $replyText = trim($_POST['reply_text'] ?? '');
    if (empty($replyText)) {
        $errorMessage = 'Reply message cannot be empty.';
    } else {
        try {
            $replyModel->add($ticketId, (int) $_SESSION['user_id'], $_SESSION['role'], $replyText);
            $ticket = $ticketModel->getById($ticketId);
            $successMessage = 'Your reply has been posted successfully.';
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
        }
    }
}

// جلب سلسلة الردود مرتبة زمنياً
$replies = $replyModel->getThread($ticketId);

require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div>
            <h2>Ticket #<?= $ticket['id'] ?>: <?= htmlspecialchars($ticket['subject']) ?></h2>
            <p class="card-subtitle">
                Category: <strong><?= ucfirst(htmlspecialchars($ticket['category'])) ?></strong> | 
                Student: <strong><?= htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']) ?></strong> | 
                Date: <strong><?= date('Y-m-d H:i', strtotime($ticket['created_at'])) ?></strong>
            </p>
        </div>
        <div>
            <?php if ($ticket['status'] === 'Open'): ?>
                <span class="badge badge-open">Open</span>
            <?php elseif ($ticket['status'] === 'In Progress'): ?>
                <span class="badge badge-in-progress">In Progress</span>
            <?php else: ?>
                <span class="badge badge-closed">Closed</span>
            <?php endif; ?>

            <!-- زر إغلاق التذكرة للآدمن فقط -->
            <?php if ($_SESSION['role'] === 'admin' && $ticket['status'] !== 'Closed'): ?>
                <form method="POST" action="" style="display:inline-block; margin-left: 8px;" onsubmit="return confirm('Close this inquiry ticket? No further replies will be accepted.');">
                    <button type="submit" name="close_ticket" class="btn btn-danger btn-sm">Close Ticket</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success">Your ticket has been opened successfully. Admissions staff will answer you soon.</div>
    <?php endif; ?>
    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>
    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>

    <!-- نص الاستفسار الأصلي المنسق بالكامل في CSS -->
    <div class="inquiry-box">
        <div class="inquiry-title">Original Inquiry (الاستفسار الأصلي):</div>
        <div class="inquiry-text"><?= htmlspecialchars($ticket['question']) ?></div>
    </div>

    <!-- سلسلة الردود المتبادلة -->
    <h3 style="font-size: 1.05rem; margin-bottom: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 6px; color: var(--crimson-deep);">
        Conversation Thread (سلسلة الردود)
    </h3>

    <?php if (empty($replies)): ?>
        <p style="color: var(--text-muted); font-style: italic; margin-bottom: 16px;">No replies in this conversation yet.</p>
    <?php else: ?>
        <?php foreach ($replies as $reply): ?>
            <div class="thread-card <?= $reply['role'] === 'admin' ? 'thread-admin' : '' ?>">
                <div class="thread-meta">
                    <strong>
                        <?= htmlspecialchars($reply['first_name'] . ' ' . $reply['last_name']) ?>
                        <span class="badge <?= $reply['role'] === 'admin' ? 'badge-open' : 'badge-in-progress' ?>">
                            <?= ucfirst($reply['role']) ?>
                        </span>
                    </strong>
                    <span><?= date('Y-m-d H:i', strtotime($reply['created_at'])) ?></span>
                </div>
                <div style="white-space: pre-wrap; font-size: 0.9rem;"><?= htmlspecialchars($reply['reply_text']) ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- نموذج كتابة الرد أو تنبيه الإغلاق -->
    <?php if ($ticket['status'] === 'Closed'): ?>
        <div class="alert alert-danger" style="margin-top: 18px; text-align: center; font-weight: 600;">
            🔒 This ticket is CLOSED. Further replies are rejected by the server / التذكرة مغلقة ولا يمكن إضافة ردود.
        </div>
    <?php else: ?>
        <div style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 14px;">
            <h4 style="font-size: 0.95rem; margin-bottom: 8px; color: var(--crimson-deep);">Post a Reply (كتابة رد)</h4>
            <form method="POST" action="">
                <div class="form-group">
                    <textarea name="reply_text" placeholder="Write your response here..." required></textarea>
                </div>
                <button type="submit" name="add_reply" class="btn btn-primary">Send Reply / إرسال الرد</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>