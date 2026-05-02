<?php
class Assignment {
    public static function create($profId, $courseId, $semId) {
        $stmt = getDB()->prepare("INSERT INTO assignments (professor_id, course_id, semester_id) VALUES (?, ?, ?)");
        return $stmt->execute(array($profId, $courseId, $semId));
    }
    
    public static function exists($profId, $courseId, $semId) {
        $stmt = getDB()->prepare("SELECT 1 FROM assignments WHERE professor_id = ? AND course_id = ? AND semester_id = ?");
        $stmt->execute(array($profId, $courseId, $semId));
        return $stmt->fetch() !== false;
    }
    
    public static function courseAlreadyAssigned($courseId, $semId) {
        $stmt = getDB()->prepare("SELECT 1 FROM assignments WHERE course_id = ? AND semester_id = ?");
        $stmt->execute(array($courseId, $semId));
        return $stmt->fetch() !== false;
    }
    
    public static function getByProfessor($profId) {
        $stmt = getDB()->prepare("SELECT a.*, c.name as course_name, s.label, s.academic_year 
                                  FROM assignments a 
                                  JOIN courses c ON a.course_id = c.id 
                                  JOIN semesters s ON a.semester_id = s.id 
                                  WHERE a.professor_id = ? ORDER BY s.created_at DESC");
        $stmt->execute(array($profId));
        return $stmt->fetchAll();
    }
    
    public static function getSemestersByProfessor($profId) {
        $stmt = getDB()->prepare("SELECT DISTINCT s.* FROM semesters s 
                                  JOIN assignments a ON s.id = a.semester_id 
                                  WHERE a.professor_id = ? ORDER BY s.created_at DESC");
        $stmt->execute(array($profId));
        return $stmt->fetchAll();
    }
    
    public static function getCoursesByProfessorAndSemester($profId, $semId) {
        $stmt = getDB()->prepare("SELECT c.* FROM courses c 
                                  JOIN assignments a ON c.id = a.course_id 
                                  WHERE a.professor_id = ? AND a.semester_id = ? ORDER BY c.name");
        $stmt->execute(array($profId, $semId));
        return $stmt->fetchAll();
    }
}