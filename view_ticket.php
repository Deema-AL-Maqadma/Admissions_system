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

$ticketId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$database = new Database();
$db = $database->getConnection();
$ticketModel = new Ticket($db);
$replyModel = new TicketReply($db);

$ticket = $ticketModel->findById($ticketId);

// التحقق من وجود التذكرة
if (!$ticket) {
    die("<div style='font-family:sans-serif; margin:50px; color:red;'><h2>Error:</h2>Ticket not found! <a href='index.php'>Return Home</a></div>");
}

// حماية الأمان والملكية (Ownership Check): الطالب ممنوع من رؤية تذاكر غيره
if ($_SESSION['role'] === 'student' && (int)$ticket['user_id'] !== (int)$_SESSION['user_id']) {
    die("<div style='font-family:sans-serif; margin:50px; color:#721c24; background:#f8d7da; padding:20px; border-radius:6px;'><h2>403 Forbidden:</h2>You are not authorized to view this ticket. <a href='student_dashboard.php'>Back to My Tickets</a></div>");
}

$error = '';
$success = '';

// 1. معالجة إغلاق التذكرة (خاص بالآدمن فقط)
if (isset($_POST['close_ticket'])) {
    if ($_SESSION['role'] === 'admin') {
        if ($ticketModel->close($ticketId, $_SESSION['user_id'])) {
            $ticket = $ticketModel->findById($ticketId); // تحديث الحالة المعروضة
            $success = 'Ticket has been resolved and successfully CLOSED. Log recorded.';
        } else {
            $error = 'Failed to close ticket.';
        }
    } else {
        $error = 'Only Admissions staff can close tickets.';
    }
}

// 2. معالجة إضافة رد جديد
if (isset($_POST['add_reply'])) {
    $replyText = trim($_POST['reply_text'] ?? '');

    if (empty($replyText)) {
        $error = 'Reply text cannot be empty.';
    } else {
        try {
            $replyModel->addReply($ticketId, $_SESSION['user_id'], $_SESSION['role'], $replyText);
            $ticket = $ticketModel->findById($ticketId); // تحديث الحالة في حال تحولت إلى In Progress
            $success = 'Your reply has been posted successfully.';
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

// جلب سلسلة الردود مرتبة زمنياً
$replies = $replyModel->getRepliesByTicket($ticketId);

require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div>
            <h2>Ticket #<?php echo $ticket['id']; ?>: <?php echo htmlspecialchars($ticket['subject']); ?></h2>
            <p style="font-size: 0.9rem; color: #6c757d; margin-top: 5px;">
                Category: <strong><?php echo ucfirst(htmlspecialchars($ticket['category'])); ?></strong> | 
                Student: <strong><?php echo htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']); ?></strong> (<?php echo htmlspecialchars($ticket['email']); ?>) | 
                Opened on: <strong><?php echo date('Y-m-d H:i', strtotime($ticket['created_at'])); ?></strong>
            </p>
        </div>
        <div style="text-align: right;">
            <?php if ($ticket['status'] === 'Open'): ?>
                <span class="badge badge-open" style="font-size: 1rem; padding: 6px 14px;">Open</span>
            <?php elseif ($ticket['status'] === 'In Progress'): ?>
                <span class="badge badge-in-progress" style="font-size: 1rem; padding: 6px 14px;">In Progress</span>
            <?php else: ?>
                <span class="badge badge-closed" style="font-size: 1rem; padding: 6px 14px;">Closed</span>
            <?php endif; ?>

            <!-- زر إغلاق التذكرة للآدمن فقط -->
            <?php if ($_SESSION['role'] === 'admin' && $ticket['status'] !== 'Closed'): ?>
                <form method="POST" action="" style="margin-top: 10px;" onsubmit="return confirm('Confirm closing this ticket? Once closed, further replies will be rejected.');">
                    <button type="submit" name="close_ticket" class="btn btn-danger" style="font-size: 0.85rem; padding: 6px 14px;">Close Ticket</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success">Ticket #<?php echo $ticket['id']; ?> has been opened successfully. Admissions staff will respond shortly.</div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <!-- نص السؤال والاستفسار الأصلي للطالب -->
    <div style="background: #eef3f7; padding: 18px; border-radius: 6px; margin-bottom: 25px; border-left: 5px solid #0b3c5d;">
        <h4 style="margin-bottom: 8px; color: #0b3c5d;">Original Inquiry:</h4>
        <p style="white-space: pre-wrap; font-size: 1rem; line-height: 1.6;"><?php echo htmlspecialchars($ticket['question']); ?></p>
    </div>

    <!-- سلسلة الردود المتبادلة (Conversation Thread) -->
    <h3 style="margin-bottom: 15px; border-bottom: 1px solid #ddd; padding-bottom: 8px;">Conversation Thread</h3>

    <?php if (empty($replies)): ?>
        <p style="color: #777; font-style: italic; margin-bottom: 20px;">No replies in this thread yet.</p>
    <?php else: ?>
        <?php foreach ($replies as $r): ?>
            <div class="thread-msg <?php echo ($r['role'] === 'admin') ? 'admin-reply' : ''; ?>">
                <div class="msg-meta">
                    <strong>
                        <?php echo htmlspecialchars($r['first_name'] . ' ' . $r['last_name']); ?>
                        <?php if ($r['role'] === 'admin'): ?>
                            <span class="user-badge" style="background: #28a745;">Admissions Staff</span>
                        <?php else: ?>
                            <span class="user-badge" style="background: #0b3c5d;">Student</span>
                        <?php endif; ?>
                    </strong>
                    <span><?php echo date('Y-m-d H:i', strtotime($r['created_at'])); ?></span>
                </div>
                <div style="white-space: pre-wrap; font-size: 0.98rem;"><?php echo htmlspecialchars($r['reply_text']); ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- نموذج كتابة الرد أو رسالة الإغلاق -->
    <?php if ($ticket['status'] === 'Closed'): ?>
        <div class="alert alert-danger" style="margin-top: 25px; text-align: center; font-weight: 600;">
            🔒 This ticket has been CLOSED. Further replies are rejected by the server.
        </div>
    <?php else: ?>
        <div style="margin-top: 30px; border-top: 2px solid #f0f2f5; padding-top: 20px;">
            <h4 style="margin-bottom: 10px;">Post a Reply</h4>
            <form method="POST" action="">
                <div class="form-group">
                    <textarea name="reply_text" placeholder="Type your response here..." required></textarea>
                </div>
                <button type="submit" name="add_reply" class="btn btn-primary">Send Reply</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>