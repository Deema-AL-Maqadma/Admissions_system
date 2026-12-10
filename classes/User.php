<?php

// كلاس إدارة حسابات الطلاب والمسؤولين والعمليات الشخصية
class User {
    private PDO $db;
    private string $table = "users";

    // دالة البناء لتهيئة كائن الاتصال
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // دالة تسجيل حساب طالب جديد وتشفير كلمة المرور
    public function register(string $firstName, string $lastName, string $email, string $password): bool {
        if ($this->emailExists($email)) {
            throw new Exception("البريد الإلكتروني مسجل مسبقاً!");
        }

        $query = "INSERT INTO {$this->table} (first_name, last_name, email, password, role) 
                  VALUES (:first_name, :last_name, :email, :password, 'student')";
        $stmt = $this->db->prepare($query);

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        return $stmt->execute([
            ':first_name' => $firstName,
            ':last_name'  => $lastName,
            ':email'      => $email,
            ':password'   => $hashedPassword,
        ]);
    }

    // دالة التحقق من بيانات تسجيل الدخول وتطابق كلمة المرور
    public function authenticate(string $email, string $password): array|false {
        $query = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // دالة فحص وجود البريد الإلكتروني في قاعدة البيانات مسبقاً
    public function emailExists(string $email, ?int $excludeId = null): bool {
        $query = "SELECT id FROM {$this->table} WHERE email = :email";
        if ($excludeId !== null) {
            $query .= " AND id != :excludeId";
        }
        $stmt = $this->db->prepare($query);
        $params = [':email' => $email];
        if ($excludeId !== null) {
            $params[':excludeId'] = $excludeId;
        }
        $stmt->execute($params);
        return (bool) $stmt->fetch();
    }

    // دالة جلب بيانات المستخدم بواسطة المعرف الرقمي
    public function getById(int $id): array|false {
        $query = "SELECT id, first_name, last_name, email, role, created_at FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // دالة تحديث بيانات الملف الشخصي وكلمة المرور الاختيارية
    public function updateProfile(int $id, string $firstName, string $lastName, string $email, ?string $newPassword = null): bool {
        if ($this->emailExists($email, $id)) {
            throw new Exception("البريد الإلكتروني مستخدم من قبل حساب آخر!");
        }

        if (!empty($newPassword)) {
            $query = "UPDATE {$this->table} SET first_name = :first_name, last_name = :last_name, email = :email, password = :password WHERE id = :id";
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $params = [':first_name' => $firstName, ':last_name' => $lastName, ':email' => $email, ':password' => $hashedPassword, ':id' => $id];
        } else {
            $query = "UPDATE {$this->table} SET first_name = :first_name, last_name = :last_name, email = :email WHERE id = :id";
            $params = [':first_name' => $firstName, ':last_name' => $lastName, ':email' => $email, ':id' => $id];
        }

        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }
}
