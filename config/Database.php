
<?php
/**
 * =========================================================================
 * Project: Student Admissions Inquiry System
 * Course: Web Programming II (ITCS3316) - First Semester 2026/2027
 * University: Al-Aqsa University - Gaza
 * Instructor: Eng. Khaled M. Almunirawi
 * Student: Deema Mohammed AL-Maqadma (2320230766)
 * =========================================================================
 */

// كلاس إدارة الاتصال بقاعدة البيانات عبر PDO
class Database {
    private string $host = "localhost";
    private string $dbName = "admissions_db";
    private string $username = "root";
    private string $password = "";
    private ?PDO $connection = null;

    // دالة إنشاء وإرجاع كائن الاتصال الآمن بقاعدة البيانات
    public function getConnection(): PDO {
        if ($this->connection === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            } catch (PDOException $e) {
                die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
            }
        }
        return $this->connection;
    }
}