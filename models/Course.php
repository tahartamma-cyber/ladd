<?php
class Course {
    public static function getAll() {
        return getDB()->query("SELECT c.*, s.label as sem_label, s.academic_year 
                              FROM courses c JOIN semesters s ON c.semester_id = s.id 
                              ORDER BY s.created_at DESC, c.name")->fetchAll();
    }
    
    public static function getBySemester($semId) {
        $stmt = getDB()->prepare("SELECT * FROM courses WHERE semester_id = ? ORDER BY name");
        $stmt->execute(array($semId));
        return $stmt->fetchAll();
    }
    
    public static function find($id) {
        $stmt = getDB()->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute(array($id));
        return $stmt->fetch();
    }
    
    public static function create($name, $credits, $semId) {
        $stmt = getDB()->prepare("INSERT INTO courses (name, credits, semester_id) VALUES (?, ?, ?)");
        return $stmt->execute(array($name, $credits, $semId));
    }
    
    public static function update($id, $name, $credits, $semId) {
        $stmt = getDB()->prepare("UPDATE courses SET name = ?, credits = ?, semester_id = ? WHERE id = ?");
        return $stmt->execute(array($name, $credits, $semId, $id));
    }
    
    public static function delete($id) {
        $stmt = getDB()->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute(array($id));
    }
    
    public static function countBySemester($semId) {
        $stmt = getDB()->prepare("SELECT COUNT(*) FROM courses WHERE semester_id = ?");
        $stmt->execute(array($semId));
        return $stmt->fetchColumn();
    }
}