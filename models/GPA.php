<?php
class GPA {
    public static function recompute($studentId, $semId) {
        $rows = Grade::getAllWithCredits($studentId, $semId);
        $totalCredits = 0;
        $totalPoints = 0;
        
        foreach ($rows as $row) {
            $totalPoints += $row['grade'] * $row['credits'];
            $totalCredits += $row['credits'];
        }
        
        if ($totalCredits > 0) {
            $gpa = round($totalPoints / $totalCredits, 2);
            $stmt = getDB()->prepare("INSERT INTO gpa_records (student_id, semester_id, gpa) 
                                      VALUES (?, ?, ?) 
                                      ON DUPLICATE KEY UPDATE gpa = ?");
            $stmt->execute(array($studentId, $semId, $gpa, $gpa));
        }
    }
    
    public static function get($studentId, $semId) {
        $stmt = getDB()->prepare("SELECT gpa FROM gpa_records WHERE student_id = ? AND semester_id = ?");
        $stmt->execute(array($studentId, $semId));
        $row = $stmt->fetch();
        return $row ? $row['gpa'] : null;
    }
    
    public static function getAverageBySemester() {
        return getDB()->query("SELECT s.label, s.academic_year, AVG(g.gpa) as avg_gpa 
                              FROM gpa_records g 
                              JOIN semesters s ON g.semester_id = s.id 
                              GROUP BY g.semester_id ORDER BY s.created_at")->fetchAll();
    }
}