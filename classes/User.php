<?php
/**
 * User Class
 * Handles Student & Admin authentication, registration, and profile management.
 */
class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // تسجيل حساب طالب جديد (الدور الافتراضي: student)
    public function register($firstName, $lastName, $email, $password) {
        if ($this->emailExists($email)) {
            throw new Exception("البريد الإلكتروني مسجل مسبقاً في النظام!");
        }

        $query = "INSERT INTO " . $this->table . " (first_name, last_name, email, password, role) 
                  VALUES (:first_name, :last_name, :email, :password, 'student')";
        $stmt = $this->conn->prepare($query);

        // تشفير كلمة المرور بأقوى معايير التشفير (Bcrypt)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(':first_name', $firstName);
        $stmt->bindParam(':last_name', $lastName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);

        return $stmt->execute();
    }

    // تسجيل الدخول والتحقق من الحساب وكلمة المرور
    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            // فحص كلمة المرور المدخلة مع المشفرة في قاعدة البيانات
            if (password_verify($password, $user['password'])) {
                return $user; // نجاح الدخول وإرجاع بيانات المستخدم
            }
        }
        return false; // بيانات خاطئة
    }

    // التحقق من وجود البريد الإلكتروني
    public function emailExists($email, $excludeId = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
        }
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        if ($excludeId) {
            $stmt->bindParam(':exclude_id', $excludeId);
        }
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // جلب بيانات مستخدم عبر الـ ID
    public function findById($id) {
        $query = "SELECT id, first_name, last_name, email, role, created_at FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // تعديل الملف الشخصي (Profile Editing)
    public function updateProfile($id, $firstName, $lastName, $email, $newPassword = null) {
        if ($this->emailExists($email, $id)) {
            throw new Exception("البريد الإلكتروني مستخدم بالفعل من قبل شخص آخر!");
        }

        if (!empty($newPassword)) {
            $query = "UPDATE " . $this->table . " 
                      SET first_name = :first_name, last_name = :last_name, email = :email, password = :password 
                      WHERE id = :id";
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET first_name = :first_name, last_name = :last_name, email = :email 
                      WHERE id = :id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':first_name', $firstName);
        $stmt->bindParam(':last_name', $lastName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);

        if (!empty($newPassword)) {
            $stmt->bindParam(':password', $hashedPassword);
        }

        return $stmt->execute();
    }
}