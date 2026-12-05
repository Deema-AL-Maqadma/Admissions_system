<?php
require_once __DIR__ . '/Ticket.php';

/**
 * TicketReply Class
 * Handles threaded replies and enforces reply-rejection on closed tickets.
 */
class TicketReply {
    private $conn;
    private $table = "ticket_replies";

    public function __construct($db) {
        $this->conn = $db;
    }

    // إضافة رد مع التحقق من حالة التذكرة
    public function addReply($ticketId, $userId, $userRole, $replyText) {
        $ticketModel = new Ticket($this->conn);
        $ticket = $ticketModel->findById($ticketId);

        if (!$ticket) {
            throw new Exception("التذكرة غير موجودة!");
        }

        // شرط المشروع: السيرفر يرفض أي رد إذا كانت التذكرة مغلقة
        if ($ticket['status'] === 'Closed') {
            throw new Exception("عذراً، هذه التذكرة مغلقة نهائياً ولا يمكن إضافة ردود جديدة إليها.");
        }

        // إدراج الرد في قاعدة البيانات
        $query = "INSERT INTO " . $this->table . " (ticket_id, user_id, reply_text) 
                  VALUES (:ticket_id, :user_id, :reply_text)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ticket_id', $ticketId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':reply_text', $replyText);

        if ($stmt->execute()) {
            // شرط المشروع: أول رد من موظف القبول يحول الحالة تلقائياً إلى In Progress
            if ($userRole === 'admin' && $ticket['status'] === 'Open') {
                $ticketModel->setStatus($ticketId, 'In Progress');
            }
            return true;
        }
        return false;
    }

    // جلب كل الردود مرتبة زمنياً مع بيانات صاحب الرد
    public function getRepliesByTicket($ticketId) {
        $query = "SELECT r.*, u.first_name, u.last_name, u.role 
                  FROM " . $this->table . " r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.ticket_id = :ticket_id 
                  ORDER BY r.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':ticket_id', $ticketId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}