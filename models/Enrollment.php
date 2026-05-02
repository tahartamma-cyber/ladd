<?php
class Enrollment {
    public static function getSemesterIds($studentId) {
        $stmt = getDB()->prepare("SELECT semester_id FROM enrollments WHERE student_id = ?");
        $stmt->execute(array($studentId));
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public static function getStudentsBySemester($semId) {
        $stmt = getDB()->prepare("SELECT u.id, u.name FROM users u 
                                  JOIN enrollments e ON u.id = e.student_id 
                                  WHERE e.semester_id = ? ORDER BY u.name");
        $stmt->execute(array($semId));
        return $stmt->fetchAll();
    }
    
    public static function getSemestersByStudent($studentId) {
        $stmt = getDB()->prepare("SELECT s.* FROM semesters s 
                                  JOIN enrollments e ON s.id = e.semester_id 
                                  WHERE e.student_id = ? ORDER BY s.created_at");
        $stmt->execute(array($studentId));
        return $stmt->fetchAll();
    }
    
    public static function exists($studentId, $semId) {
        $stmt = getDB()->prepare("SELECT 1 FROM enrollments WHERE student_id = ? AND semester_id = ?");
        $stmt->execute(array($studentId, $semId));
        return $stmt->fetch() !== false;
    }
    
    public static function create($studentId, $semId) {
        $stmt = getDB()->prepare("INSERT INTO enrollments (student_id, semester_id) VALUES (?, ?)");
        return $stmt->execute(array($studentId, $semId));
    }
    
    public static function delete($studentId, $semId) {
        $stmt = getDB()->prepare("DELETE FROM enrollments WHERE student_id = ? AND semester_id = ?");
        return $stmt->execute(array($studentId, $semId));
    }
}