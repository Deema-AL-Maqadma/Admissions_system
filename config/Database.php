<?php
/**
 * Database Connection Class using PDO
 * Project: Student Admissions Inquiry System - Al-Aqsa University
 */
class Database {
    private $host = "localhost";
    private $db_name = "admissions_db";
    private $username = "root";
    private $password = "";
    private $conn = null;

    public function getConnection() {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                
                // إعدادات PDO لضمان أقصى حماية واستعلامات مجهزة
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false, // حماية كاملة من SQL Injection
                ];

                $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            } catch (PDOException $e) {
                // إيقاف البرنامج مع رسالة خطأ آمنة
                die("Database Connection Error: " . $e->getMessage());
            }
        }
        return $this->conn;
    }
}