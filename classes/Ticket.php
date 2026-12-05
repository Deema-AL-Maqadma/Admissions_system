<?php
require_once __DIR__ . '/Logger.php';

/**
 * Ticket Class
 * Responsible for opening, closing, and querying tickets.
 */
class Ticket {
    private $conn;
    private $table = "tickets";

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. فتح تذكرة جديدة وتسجيل الحدث في ملف Log
    public function create($userId, $subject, $category, $question) {
        $query = "INSERT INTO " . $this->table . " (user_id, subject, category, question, status) 
                  VALUES (:user_id, :subject, :category, :question, 'Open')";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':question', $question);

        if ($stmt->execute()) {
            $ticketId = $this->conn->lastInsertId();
            // تسجيل الحدث في ملف ticket_activity.log
            Logger::log('OPENED', $ticketId, $userId);
            return $ticketId;
        }
        return false;
    }

    // 2. إغلاق التذكرة من قبل موظف القبول فقط وتسجيل الحدث في Log
    public function close($ticketId, $adminId) {
        $query = "UPDATE " . $this->table . " SET status = 'Closed' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $ticketId);

        if ($stmt->execute()) {
            // تسجيل الإغلاق في Log
            Logger::log('CLOSED', $ticketId, $adminId);
            return true;
        }
        return false;
    }

    // 3. جلب تفاصيل تذكرة محددة مع اسم صاحبها
    public function findById($ticketId) {
        $query = "SELECT t.*, u.first_name, u.last_name, u.email 
                  FROM " . $this->table . " t 
                  JOIN users u ON t.user_id = u.id 
                  WHERE t.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $ticketId);
        $stmt->execute();
        return $stmt->fetch();
    }

    // 4. جلب تذاكر الطالب فقط (Student Dashboard)
    public function getByUserId($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // 5. جلب كل التذاكر للآدمن مع خاصية الفلترة (يشمل كود البونص Bonus!)
    public function getAll($statusFilter = null, $categoryFilter = null) {
        $query = "SELECT t.*, u.first_name, u.last_name 
                  FROM " . $this->table . " t 
                  JOIN users u ON t.user_id = u.id WHERE 1=1";

        if (!empty($statusFilter)) {
            $query .= " AND t.status = :status";
        }
        if (!empty($categoryFilter)) {
            $query .= " AND t.category = :category";
        }

        $query .= " ORDER BY t.created_at DESC";
        $stmt = $this->conn->prepare($query);

        if (!empty($statusFilter)) {
            $stmt->bindParam(':status', $statusFilter);
        }
        if (!empty($categoryFilter)) {
            $stmt->bindParam(':category', $categoryFilter);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    // 6. التحقق هل التذكرة مغلقة؟
    public function isClosed($ticketId) {
        $ticket = $this->findById($ticketId);
        return ($ticket && $ticket['status'] === 'Closed');
    }

    // 7. تحديث حالة التذكرة (مثلاً إلى In Progress)
    public function setStatus($ticketId, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $ticketId);
        return $stmt->execute();
    }
}