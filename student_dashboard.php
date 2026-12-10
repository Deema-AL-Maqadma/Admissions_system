<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

// حماية الصفحة: تمنع غير المسجلين والمسؤولين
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

// جلب تذاكر الطالب المسجل فقط
$tickets = $ticketModel->getByStudentId((int) $_SESSION['user_id']);

require_once __DIR__ . '/includes/header.php';
?>

<!-- بانر ترحيبي شخصي -->
<div class="welcome-banner">
    👋 <strong>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</strong> متابعة الاستفسارات الموجهة لعمادة القبول والتسجيل.
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2>My Inquiries & Tickets</h2>
            <p class="card-subtitle">قائمة تذاكري واستفساراتي</p>
        </div>
        <a href="create_ticket.php" class="btn btn-primary">+ Open New Ticket / تذكرة جديدة</a>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">
            You have not submitted any inquiries yet. Click <strong>"+ Open New Ticket"</strong> to contact Admissions.
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID (الرقم)</th>
                        <th>Subject (الموضوع)</th>
                        <th>Category (التصنيف)</th>
                        <th>Status (الحالة)</th>
                        <th>Date (التاريخ)</th>
                        <th>Action (الإجراء)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><strong>#<?= $ticket['id'] ?></strong></td>
                            <td style="font-weight: 600;"><?= htmlspecialchars($ticket['subject']) ?></td>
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
                                <a href="view_ticket.php?id=<?= $ticket['id'] ?>" class="btn btn-primary btn-sm">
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