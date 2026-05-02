<?php
class ProfessorController {
    public function grades() {
        $semesters = Assignment::getSemestersByProfessor($_SESSION['user_id']);
        include 'views/professor/grades.php';
    }
}