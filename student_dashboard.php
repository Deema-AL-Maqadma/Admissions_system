<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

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

<!-- بانر ترحيبي شخصي أنيق -->
<div class="welcome-banner">
    👋 <strong>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</strong>
    Here you can monitor your academic inquiries and communicate with the Admissions Department.
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2>My Inquiries & Tickets</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 4px;">Track all questions you have submitted and their live statuses.</p>
        </div>
        <a href="create_ticket.php" class="btn btn-success">+ Open New Ticket</a>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">
            You have not submitted any inquiries yet. Click <strong>"+ Open New Ticket"</strong> above to contact Admissions.
        </div>
    <?php else: ?>
        <div class="table-wrap">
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
                            <td><strong>#<?= $t['id'] ?></strong></td>
                            <td style="font-weight: 500;"><?= htmlspecialchars($t['subject']) ?></td>
                            <td><?= ucfirst(htmlspecialchars($t['category'])) ?></td>
                            <td>
                                <?php if ($t['status'] === 'Open'): ?>
                                    <span class="badge badge-open">Open</span>
                                <?php elseif ($t['status'] === 'In Progress'): ?>
                                    <span class="badge badge-in-progress">In Progress</span>
                                <?php else: ?>
                                    <span class="badge badge-closed">Closed</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('Y-m-d H:i', strtotime($t['created_at'])) ?></td>
                            <td>
                                <a href="view_ticket.php?id=<?= $t['id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.85rem;">
                                    View Thread &rarr;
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