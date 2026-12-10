<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

// حماية لوحة التحكم للمسؤول فقط
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$database    = new Database();
$db          = $database->getConnection();
$ticketModel = new Ticket($db);

// استقبال باراميترات الفلترة للبونص
$statusFilter   = $_GET['status'] ?? null;
$categoryFilter = $_GET['category'] ?? null;

// جلب التذاكر بناءً على الفلاتر
$tickets = $ticketModel->getAll($statusFilter, $categoryFilter);

require_once __DIR__ . '/includes/header.php';
?>

<!-- بانر ترحيبي بالمسؤول -->
<div class="welcome-banner">
    👋 <strong>Admissions Office Administration Panel.</strong> متابعة وإدارة استفسارات كافة الطلبة وتغيير الحالات.
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2>All Student Tickets</h2>
            <p class="card-subtitle">جميع تذاكر طلبة الجامعة</p>
        </div>
        <span class="badge-count">
            Total Tickets: <?= count($tickets) ?>
        </span>
    </div>

    <!-- شريط الفلترة لميزة البونص المنسق بالكامل في الـ CSS -->
    <form method="GET" action="" class="filter-box">
        <div class="filter-item">
            <label>Filter by Status (Bonus):</label>
            <select name="status">
                <option value="">-- All Statuses (كافة الحالات) --</option>
                <option value="Open" <?= $statusFilter === 'Open' ? 'selected' : '' ?>>Open (مفتوحة)</option>
                <option value="In Progress" <?= $statusFilter === 'In Progress' ? 'selected' : '' ?>>In Progress (قيد المتابعة)</option>
                <option value="Closed" <?= $statusFilter === 'Closed' ? 'selected' : '' ?>>Closed (مغلقة)</option>
            </select>
        </div>

        <div class="filter-item">
            <label>Filter by Category (Bonus):</label>
            <select name="category">
                <option value="">-- All Categories (كافة التصنيفات) --</option>
                <option value="registration" <?= $categoryFilter === 'registration' ? 'selected' : '' ?>>Registration (تسجيل)</option>
                <option value="documents" <?= $categoryFilter === 'documents' ? 'selected' : '' ?>>Documents (وثائق)</option>
                <option value="general" <?= $categoryFilter === 'general' ? 'selected' : '' ?>>General Inquiry (استفسار عام)</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Apply Filters</button>
            <?php if (!empty($statusFilter) || !empty($categoryFilter)): ?>
                <a href="admin_dashboard.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">No student tickets found matching the selected criteria.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student (الطالب)</th>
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
                                <a href="view_ticket.php?id=<?= $ticket['id'] ?>" class="btn btn-primary btn-sm">
                                    Manage Thread &rarr;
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