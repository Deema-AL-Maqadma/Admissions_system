<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

// التحقق من تسجيل الدخول ومنع موظف القبول من دخول لوحة الطالب
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

$database    = new Database();
$db          = $database->getConnection();
$ticketModel = new Ticket($db);

// جلب تذاكر الطالب المسجل حالياً فقط
$tickets = $ticketModel->getByStudentId((int) $_SESSION['user_id']);

require_once __DIR__ . '/includes/header.php';
?>

<!-- رسالة الترحيب الخاصة بالطالب -->
<div class="welcome-banner">
    👋 <strong>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</strong> Here you can submit and follow up on your academic inquiries.
</div>

<!-- بطاقة جدول التذاكر الخاصة بالطالب -->
<div class="card">
    <div class="card-header">
        <div>
            <h2>My Inquiries & Tickets</h2>
        </div>
        <a href="create_ticket.php" class="btn btn-success">+ Open New Ticket</a>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">
            You have no tickets yet. Click <strong>"+ Open New Ticket"</strong> to send an inquiry to Admissions.
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><strong>#<?= $ticket['id'] ?></strong></td>
                            <td><?= htmlspecialchars($ticket['subject']) ?></td>
                            <td><?= ucfirst(htmlspecialchars($ticket['category'])) ?></td>
                            <td>
                                <?php if ($ticket['status'] === 'Open'): ?>
                                    <span class="badge badge-open">Open</span>
                                <?php elseif ($ticket['status'] === 'In Progress'): ?>
                                    <span class="badge badge-in-progress">In Progress</span>
                                <?php else: ?>
                                    <span class="badge badge-closed">Closed</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('Y-m-d H:i', strtotime($ticket['created_at'])) ?></td>
                            <td>
                                <a href="view_ticket.php?id=<?= $ticket['id'] ?>" class="btn btn-primary" style="padding: 4px 10px; font-size: 0.8rem;">
                                    View &rarr;
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>