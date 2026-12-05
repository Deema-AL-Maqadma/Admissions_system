<?php
/**
 * Activity Logger Class
 * Appends actions (OPENED / CLOSED) to ticket_activity.log
 */
class Logger {
    private static $logFile = __DIR__ . '/../logs/ticket_activity.log';

    public static function log($action, $ticketId, $userId) {
        // توقيت دقيق بالتنسيق المطلوب: YYYY-MM-DD HH:MM
        $timestamp = date("Y-m-d H:i");
        $action = strtoupper(trim($action)); // OPENED أو CLOSED

        // بناء السطر تماماً كما هو مطلوب في وثيقة المشروع
        // مثال: 2026-12-02 09:10 | OPENED | ticket=27 | user=14
        $logEntry = sprintf(
            "%s | %s | ticket=%d | user=%d" . PHP_EOL,
            $timestamp,
            $action,
            (int)$ticketId,
            (int)$userId
        );

        // التأكد من وجود مجلد logs
        $logDir = dirname(self::$logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        // الكتابة بنمط الإضافة (Append-only) مع قفل الملف أثناء الكتابة لمنع التداخل
        file_put_contents(self::$logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
}