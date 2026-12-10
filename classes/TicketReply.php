<?php
require_once __DIR__ . '/Ticket.php';

// كلاس إدارة ردود التذاكر والمحادثة وضوابط الإغلاق
class TicketReply {
    private PDO $db;
    private string $table = "ticket_replies";

    // دالة البناء لتهيئة كائن الاتصال
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // دالة إضافة رد جديد والتحقق من عدم إغلاق التذكرة وتحديث الحالة
    public function add(int $ticketId, int $userId, string $userRole, string $replyText): bool {
        $ticketModel = new Ticket($this->db);
        $ticket = $ticketModel->getById($ticketId);

        if (!$ticket) {
            throw new Exception("التذكرة المطلوبة غير موجودة!");
        }

        if ($ticket['status'] === 'Closed') {
            throw new Exception("التذكرة مغلقة نهائياً؛ لا يمكن إرسال ردود جديدة.");
        }

        $query = "INSERT INTO {$this->table} (ticket_id, user_id, reply_text) VALUES (:ticket_id, :user_id, :reply_text)";
        $stmt = $this->db->prepare($query);
        $success = $stmt->execute([
            ':ticket_id'  => $ticketId,
            ':user_id'    => $userId,
            ':reply_text' => $replyText,
        ]);

        if ($success) {
            if ($userRole === 'admin' && $ticket['status'] === 'Open') {
                $ticketModel->setStatus($ticketId, 'In Progress');
            }
            return true;
        }
        return false;
    }

    // دالة استرجاع المحادثة مرتبة زمنياً من الأقدم إلى الأحدث
    public function getThread(int $ticketId): array {
        $query = "SELECT r.*, u.first_name, u.last_name, u.role 
                  FROM {$this->table} r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.ticket_id = :ticket_id 
                  ORDER BY r.created_at ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':ticket_id' => $ticketId]);
        return $stmt->fetchAll();
    }
}