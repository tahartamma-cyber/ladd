<?php
class Grade {
    public static function get($studentId, $courseId, $semId) {
        $stmt = getDB()->prepare("SELECT grade FROM grades WHERE student_id = ? AND course_id = ? AND semester_id = ?");
        $stmt->execute(array($studentId, $courseId, $semId));
        $row = $stmt->fetch();
        return $row ? $row['grade'] : null;
    }
    
    public static function upsert($studentId, $courseId, $semId, $profId, $grade) {
        $stmt = getDB()->prepare("INSERT INTO grades (student_id, course_id, semester_id, professor_id, grade) 
                                  VALUES (?, ?, ?, ?, ?) 
                                  ON DUPLICATE KEY UPDATE grade = ?, professor_id = ?");
        return $stmt->execute(array($studentId, $courseId, $semId, $profId, $grade, $grade, $profId));
    }
    
    public static function getAllWithCredits($studentId, $semId) {
        $stmt = getDB()->prepare("SELECT g.grade, c.credits FROM grades g 
                                  JOIN courses c ON g.course_id = c.id 
                                  WHERE g.student_id = ? AND g.semester_id = ?");
        $stmt->execute(array($studentId, $semId));
        return $stmt->fetchAll();
    }
    
    public static function getAllWithDetailsByStudent($studentId) {
        $stmt = getDB()->prepare("SELECT s.label as semester_label, s.academic_year, 
                                  c.name as course_name, c.credits, g.grade 
                                  FROM grades g 
                                  JOIN courses c ON g.course_id = c.id 
                                  JOIN semesters s ON g.semester_id = s.id 
                                  WHERE g.student_id = ? ORDER BY s.created_at, c.name");
        $stmt->execute(array($studentId));
        return $stmt->fetchAll();
    }
    
    public static function countByCourse($courseId) {
        $stmt = getDB()->prepare("SELECT COUNT(*) FROM grades WHERE course_id = ?");
        $stmt->execute(array($courseId));
        return $stmt->fetchColumn();
    }
    
    public static function countByStudentSemester($studentId, $semId) {
        $stmt = getDB()->prepare("SELECT COUNT(*) FROM grades WHERE student_id = ? AND semester_id = ?");
        $stmt->execute(array($studentId, $semId));
        return $stmt->fetchColumn();
    }
}