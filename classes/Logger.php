<?php

// كلاس تسجيل أحداث فتح وإغلاق التذاكر في ملف نصي خارجي
class Logger {
    private static string $logPath = __DIR__ . '/../logs/ticket_activity.log';

    // دالة تسجيل الحدث بصيغة نصية محددة وبدون بيانات حساسة
    public static function log(string $action, int $ticketId, int $userId): void {
        $timestamp = date("Y-m-d H:i");
        $action = strtoupper(trim($action));

        $logLine = sprintf("%s | %s | ticket=%d | user=%d" . PHP_EOL, $timestamp, $action, $ticketId, $userId);

        $directory = dirname(self::$logPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        file_put_contents(self::$logPath, $logLine, FILE_APPEND | LOCK_EX);
    }
}