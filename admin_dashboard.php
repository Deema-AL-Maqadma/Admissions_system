<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

// حماية الصفحة: مخصصة للمسؤولين فقط
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$database    = new Database();
$db          = $database->getConnection();
$ticketModel = new Ticket($db);

// قراءة قيم التصفية لميزة البونص
$statusFilter   = $_GET['status'] ?? null;
$categoryFilter = $_GET['category'] ?? null;

// جلب التذاكر مع تطبيق الفلاتر
$tickets = $ticketModel->getAll($statusFilter, $categoryFilter);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ترحيب بمسؤول القبول -->
<div class="welcome-banner">
    👋 <strong>Admissions Office Management Panel.</strong> Review and answer student inquiries across all faculties.
</div>

<!-- بطاقة قائمة التذاكر وشريط الفلترة للبونص -->
<div class="card">
    <div class="card-header">
        <div>
            <h2>All Student Tickets</h2>
        </div>
        <span class="badge-count">
            Total Tickets: <?= count($tickets) ?>
        </span>
    </div>

    <!-- شريط تصفية التذاكر (Bonus Feature) -->
    <form method="GET" action="" style="background: #f8fafc; padding: 12px; border-radius: 6px; margin-bottom: 16px; display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; border: 1px solid #e2e8f0;">
        <div style="flex: 1; min-width: 150px;">
            <label style="font-size: 0.8rem; font-weight: 600;">Status (Bonus):</label>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="Open" <?= $statusFilter === 'Open' ? 'selected' : '' ?>>Open</option>
                <option value="In Progress" <?= $statusFilter === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="Closed" <?= $statusFilter === 'Closed' ? 'selected' : '' ?>>Closed</option>
            </select>
        </div>

        <div style="flex: 1; min-width: 150px;">
            <label style="font-size: 0.8rem; font-weight: 600;">Category (Bonus):</label>
            <select name="category">
                <option value="">All Categories</option>
                <option value="registration" <?= $categoryFilter === 'registration' ? 'selected' : '' ?>>Registration</option>
                <option value="documents" <?= $categoryFilter === 'documents' ? 'selected' : '' ?>>Documents</option>
                <option value="general" <?= $categoryFilter === 'general' ? 'selected' : '' ?>>General Inquiry</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="padding: 7px 14px;">Filter</button>
            <?php if (!empty($statusFilter) || !empty($categoryFilter)): ?>
                <a href="admin_dashboard.php" class="btn btn-secondary" style="padding: 7px 12px;">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- جدول عرض التذاكر للمسؤول -->
    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">No tickets match the selected filters.</div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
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
                            <td><?= htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']) ?></td>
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
                                    Manage &rarr;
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