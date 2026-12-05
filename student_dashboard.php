<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// إذا كان المسؤول دخل بالخطأ يوجه للوحة الآدمن
if ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$ticketModel = new Ticket($db);

$tickets = $ticketModel->getByUserId($_SESSION['user_id']);

require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>My Inquiries & Tickets</h2>
        <a href="create_ticket.php" class="btn btn-success">+ Open New Ticket</a>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">You have not submitted any inquiries yet. Click "+ Open New Ticket" to ask Admissions.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Ticket ID</th>
                    <th>Subject</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td><strong>#<?php echo $t['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($t['subject']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($t['category'])); ?></td>
                        <td>
                            <?php if ($t['status'] === 'Open'): ?>
                                <span class="badge badge-open">Open</span>
                            <?php elseif ($t['status'] === 'In Progress'): ?>
                                <span class="badge badge-in-progress">In Progress</span>
                            <?php else: ?>
                                <span class="badge badge-closed">Closed</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('Y-m-d H:i', strtotime($t['created_at'])); ?></td>
                        <td>
                            <a href="view_ticket.php?id=<?php echo $t['id']; ?>" class="btn btn-primary" style="padding: 4px 10px; font-size: 0.85rem;">View Thread</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>