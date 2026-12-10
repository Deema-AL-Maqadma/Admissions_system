<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';
require_once __DIR__ . '/classes/TicketReply.php';

session_start();

// التحقق من تسجيل الدخول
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
    die("<div style='font-family:sans-serif; margin:40px; color:red;'><h2>Error:</h2>Ticket not found! <a href='index.php'>Go Home</a></div>");
}

// فحص الملكية: منع الطالب من الاطلاع على تذاكر غيره
if ($_SESSION['role'] === 'student' && (int)$ticket['user_id'] !== (int)$_SESSION['user_id']) {
    die("<div style='font-family:sans-serif; margin:40px; color:#721c24; background:#f8d7da; padding:18px; border-radius:6px;'><h2>403 Forbidden:</h2>You are not authorized to view this ticket. <a href='student_dashboard.php'>Back to My Tickets</a></div>");
}

$errorMessage   = '';
$successMessage = '';

// معالجة إغلاق التذكرة من قبل موظف القبول فقط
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

<!-- بطاقة تفاصيل التذكرة والمحادثة -->
<div class="card">
    <div class="card-header">
        <div>
            <h2>Ticket #<?= $ticket['id'] ?>: <?= htmlspecialchars($ticket['subject']) ?></h2>
            <p style="font-size: 0.85rem; color: #64748b; margin-top: 4px;">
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

            <!-- زر إغلاق التذكرة للمسؤول فقط -->
            <?php if ($_SESSION['role'] === 'admin' && $ticket['status'] !== 'Closed'): ?>
                <form method="POST" action="" style="display:inline-block; margin-left: 8px;" onsubmit="return confirm('Close this inquiry ticket? No further replies will be accepted.');">
                    <button type="submit" name="close_ticket" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;">Close Ticket</button>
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

    <!-- نص الاستفسار الأصلي للطالب -->
    <div style="background: #f1f5f9; padding: 14px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #0b3c5d;">
        <h4 style="color: #0b3c5d; margin-bottom: 6px; font-size: 0.95rem;">Original Question:</h4>
        <p style="white-space: pre-wrap; font-size: 0.92rem;"><?= htmlspecialchars($ticket['question']) ?></p>
    </div>

    <!-- سلسلة الردود المتبادلة -->
    <h3 style="font-size: 1.05rem; margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px;">Conversation Thread</h3>

    <?php if (empty($replies)): ?>
        <p style="color: #94a3b8; font-style: italic; margin-bottom: 16px;">No replies in this conversation yet.</p>
    <?php else: ?>
        <?php foreach ($replies as $reply): ?>
            <div style="background: <?= $reply['role'] === 'admin' ? '#f0fdf4' : '#ffffff' ?>; border: 1px solid <?= $reply['role'] === 'admin' ? '#bbf7d0' : '#e2e8f0' ?>; padding: 12px; border-radius: 6px; margin-bottom: 12px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 0.82rem; color: #64748b;">
                    <strong>
                        <?= htmlspecialchars($reply['first_name'] . ' ' . $reply['last_name']) ?>
                        <span class="badge <?= $reply['role'] === 'admin' ? 'badge-open' : 'badge-in-progress' ?>" style="margin-left: 4px;">
                            <?= ucfirst($reply['role']) ?>
                        </span>
                    </strong>
                    <span><?= date('Y-m-d H:i', strtotime($reply['created_at'])) ?></span>
                </div>
                <div style="white-space: pre-wrap; font-size: 0.9rem;"><?= htmlspecialchars($reply['reply_text']) ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- نموذج كتابة رد جديد أو تنبيه إغلاق التذكرة -->
    <?php if ($ticket['status'] === 'Closed'): ?>
        <div class="alert alert-danger" style="margin-top: 18px; text-align: center; font-weight: 600;">
            🔒 This ticket is CLOSED. Further replies are rejected by the server.
        </div>
    <?php else: ?>
        <div style="margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 14px;">
            <h4 style="font-size: 0.95rem; margin-bottom: 8px;">Post a Reply</h4>
            <form method="POST" action="">
                <div class="form-group">
                    <textarea name="reply_text" placeholder="Write your reply here..." required></textarea>
                </div>
                <button type="submit" name="add_reply" class="btn btn-primary">Send Reply</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
