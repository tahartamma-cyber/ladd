<?php
class User {
    public static function findByEmail($email) {
        $stmt = getDB()->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute(array($email));
        return $stmt->fetch();
    }
    
    public static function find($id) {
        $stmt = getDB()->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute(array($id));
        return $stmt->fetch();
    }
    
    public static function emailExists($email, $excludeId = null) {
        $sql = "SELECT 1 FROM users WHERE email = ?";
        $params = array($email);
        if ($excludeId) { $sql .= " AND id != ?"; $params[] = $excludeId; }
        $stmt = getDB()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
    
    public static function create($name, $email, $password, $role) {
        $stmt = getDB()->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        return $stmt->execute(array($name, $email, $password, $role));
    }
    
    public static function update($id, $name, $email) {
        $stmt = getDB()->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        return $stmt->execute(array($name, $email, $id));
    }
    
    public static function updatePassword($id, $hash) {
        $stmt = getDB()->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute(array($hash, $id));
    }
    
    public static function delete($id) {
        $db = getDB();
        $db->prepare("DELETE FROM gpa_records WHERE student_id = ?")->execute(array($id));
        $db->prepare("DELETE FROM grades WHERE student_id = ?")->execute(array($id));
        $db->prepare("DELETE FROM enrollments WHERE student_id = ?")->execute(array($id));
        $db->prepare("DELETE FROM assignments WHERE professor_id = ?")->execute(array($id));
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute(array($id));
    }
    
    public static function getAllByRole($role) {
        $stmt = getDB()->prepare("SELECT * FROM users WHERE role = ? ORDER BY name");
        $stmt->execute(array($role));
        return $stmt->fetchAll();
    }
    
    public static function countByRole($role) {
        $stmt = getDB()->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
        $stmt->execute(array($role));
        return $stmt->fetchColumn();
    }
}