<?php
require_once __DIR__ . '/Logger.php';

// كلاس إدارة التذاكر وفتحها وإغلاقها والفلترة
class Ticket {
    private PDO $db;
    private string $table = "tickets";

    // دالة البناء لتهيئة كائن الاتصال
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // دالة إنشاء تذكرة جديدة بحالة مفتوحة وتسجيل الحدث في السجل
    public function open(int $userId, string $subject, string $category, string $question): int|false {
        $query = "INSERT INTO {$this->table} (user_id, subject, category, question, status) 
                  VALUES (:user_id, :subject, :category, :question, 'Open')";
        $stmt = $this->db->prepare($query);
        $success = $stmt->execute([
            ':user_id'  => $userId,
            ':subject'  => $subject,
            ':category' => $category,
            ':question' => $question,
        ]);

        if ($success) {
            $ticketId = (int) $this->db->lastInsertId();
            Logger::log('OPENED', $ticketId, $userId);
            return $ticketId;
        }
        return false;
    }

    // دالة إغلاق التذكرة من قبل المسؤول وتسجيل عملية الإغلاق
    public function close(int $ticketId, int $adminId): bool {
        $query = "UPDATE {$this->table} SET status = 'Closed' WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $success = $stmt->execute([':id' => $ticketId]);

        if ($success) {
            Logger::log('CLOSED', $ticketId, $adminId);
            return true;
        }
        return false;
    }

    // دالة استرجاع بيانات تذكرة محددة مع اسم مقدمها
    public function getById(int $ticketId): array|false {
        $query = "SELECT t.*, u.first_name, u.last_name, u.email 
                  FROM {$this->table} t 
                  JOIN users u ON t.user_id = u.id 
                  WHERE t.id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $ticketId]);
        return $stmt->fetch();
    }

    // دالة جلب قائمة تذاكر الطالب المسجل فقط
    public function getByStudentId(int $userId): array {
        $query = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    // دالة جلب جميع التذاكر مع تطبيق فلاتر الحالة والتصنيف للبونص
    public function getAll(?string $status = null, ?string $category = null): array {
        $query = "SELECT t.*, u.first_name, u.last_name 
                  FROM {$this->table} t 
                  JOIN users u ON t.user_id = u.id WHERE 1=1";
        $params = [];

        if (!empty($status)) {
            $query .= " AND t.status = :status";
            $params[':status'] = $status;
        }
        if (!empty($category)) {
            $query .= " AND t.category = :category";
            $params[':category'] = $category;
        }

        $query .= " ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // دالة تغيير وتحديث حالة التذكرة
    public function setStatus(int $ticketId, string $status): bool {
        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':status' => $status, ':id' => $ticketId]);
    }
}