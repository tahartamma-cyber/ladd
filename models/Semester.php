<?php
class Semester {
    public static function getAll() {
        return getDB()->query("SELECT * FROM semesters ORDER BY created_at DESC")->fetchAll();
    }
    
    public static function find($id) {
        $stmt = getDB()->prepare("SELECT * FROM semesters WHERE id = ?");
        $stmt->execute(array($id));
        return $stmt->fetch();
    }
    
    public static function getActive() {
        $stmt = getDB()->query("SELECT * FROM semesters WHERE is_active = 1 LIMIT 1");
        $row = $stmt->fetch();
        return $row ? $row : null;
    }
    
    public static function create($label, $year) {
        $stmt = getDB()->prepare("INSERT INTO semesters (label, academic_year) VALUES (?, ?)");
        return $stmt->execute(array($label, $year));
    }
    
    public static function update($id, $label, $year) {
        $stmt = getDB()->prepare("UPDATE semesters SET label = ?, academic_year = ? WHERE id = ?");
        return $stmt->execute(array($label, $year, $id));
    }
    
    public static function delete($id) {
        $stmt = getDB()->prepare("DELETE FROM semesters WHERE id = ?");
        return $stmt->execute(array($id));
    }
    
    public static function setAllInactive() {
        return getDB()->exec("UPDATE semesters SET is_active = 0");
    }
    
    public static function setActive($id) {
        $stmt = getDB()->prepare("UPDATE semesters SET is_active = 1 WHERE id = ?");
        return $stmt->execute(array($id));
    }
    
    public static function count() {
        return getDB()->query("SELECT COUNT(*) FROM semesters")->fetchColumn();
    }
}