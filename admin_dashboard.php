<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Ticket.php';

session_start();

// حماية الصفحة: مخصصة لموظف القبول والتسجيل فقط (Admin)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$ticketModel = new Ticket($db);

// استقبال قيم الفلترة (ميزة البونص الإضافية)
$statusFilter   = $_GET['status'] ?? '';
$categoryFilter = $_GET['category'] ?? '';

// جلب التذاكر بناءً على الفلاتر المحددة
$tickets = $ticketModel->getAll($statusFilter, $categoryFilter);

require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div>
            <h2>Admissions Staff Dashboard</h2>
            <p style="color: #6c757d; font-size: 0.9rem; margin-top: 4px;">Review and manage student academic inquiries and requests.</p>
        </div>
        <span class="user-badge" style="background:#0b3c5d; font-size: 0.95rem; padding: 6px 14px;">
            Total Tickets: <?php echo count($tickets); ?>
        </span>
    </div>

    <!-- ميزة البونص: شريط الفلترة بحسب الحالة والتصنيف -->
    <form method="GET" action="" style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 22px; display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; border: 1px solid #e2e8f0;">
        <div style="flex: 1; min-width: 170px;">
            <label style="font-size: 0.85rem; font-weight: 600;">Filter by Status (Bonus):</label>
            <select name="status">
                <option value="">-- All Statuses --</option>
                <option value="Open" <?php if ($statusFilter === 'Open') echo 'selected'; ?>>Open</option>
                <option value="In Progress" <?php if ($statusFilter === 'In Progress') echo 'selected'; ?>>In Progress</option>
                <option value="Closed" <?php if ($statusFilter === 'Closed') echo 'selected'; ?>>Closed</option>
            </select>
        </div>

        <div style="flex: 1; min-width: 170px;">
            <label style="font-size: 0.85rem; font-weight: 600;">Filter by Category (Bonus):</label>
            <select name="category">
                <option value="">-- All Categories --</option>
                <option value="registration" <?php if ($categoryFilter === 'registration') echo 'selected'; ?>>Registration</option>
                <option value="documents" <?php if ($categoryFilter === 'documents') echo 'selected'; ?>>Documents</option>
                <option value="general" <?php if ($categoryFilter === 'general') echo 'selected'; ?>>General Inquiry</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="padding: 10px 18px;">Apply Filters</button>
            <?php if (!empty($statusFilter) || !empty($categoryFilter)): ?>
                <a href="admin_dashboard.php" class="btn btn-secondary" style="padding: 10px 14px;">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- جدول عرض التذاكر -->
    <?php if (empty($tickets)): ?>
        <div class="alert alert-info">No student tickets found matching the selected criteria.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Ticket ID</th>
                    <th>Student Name</th>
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
                        <td><?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?></td>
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
                            <a href="view_ticket.php?id=<?php echo $t['id']; ?>" class="btn btn-primary" style="padding: 5px 12px; font-size: 0.85rem;">View Thread</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
