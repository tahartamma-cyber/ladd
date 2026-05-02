<?php
require_once '../config.php';

// Auto-load models
function loadModel($class) {
    $file = '../models/' . $class . '.php';
    if (file_exists($file)) require_once $file;
}
spl_autoload_register('loadModel');

$action = isset($_GET['action']) ? $_GET['action'] : '';
requireRole('student');
$studentId = $_SESSION['user_id'];

switch ($action) {
    case 'current':
        header('Content-Type: application/json');
        $semester = Semester::getActive();
        if (!$semester) {
            echo json_encode(array('error' => 'No active semester'));
            exit;
        }
        if (!Enrollment::exists($studentId, $semester['id'])) {
            echo json_encode(array('error' => 'Not enrolled'));
            exit;
        }
        
        $courses = Course::getBySemester($semester['id']);
        foreach ($courses as $key => $c) {
            $grade = Grade::get($studentId, $c['id'], $semester['id']);
            $courses[$key]['grade'] = $grade;
            $courses[$key]['grade_points'] = ($grade !== null ? $grade : 0) * $c['credits'];
        }
        
        $gpa = GPA::get($studentId, $semester['id']);
        echo json_encode(array('semester' => $semester, 'courses' => $courses, 'gpa' => $gpa));
        break;
        
    case 'history':
        header('Content-Type: application/json');
        $semesters = Enrollment::getSemestersByStudent($studentId);
        foreach ($semesters as $key => $s) {
            $courses = Course::getBySemester($s['id']);
            foreach ($courses as $ckey => $c) {
                $grade = Grade::get($studentId, $c['id'], $s['id']);
                $courses[$ckey]['grade'] = $grade;
                $courses[$ckey]['grade_points'] = ($grade !== null ? $grade : 0) * $c['credits'];
            }
            $semesters[$key]['courses'] = $courses;
            $semesters[$key]['gpa'] = GPA::get($studentId, $s['id']);
        }
        echo json_encode($semesters);
        break;
        
    case 'export':
        $rows = Grade::getAllWithDetailsByStudent($studentId);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="gpa_history.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, array('Semester', 'Academic Year', 'Course', 'Credits', 'Grade', 'Grade Points'));
        foreach ($rows as $r) {
            fputcsv($out, array($r['semester_label'], $r['academic_year'], $r['course_name'], $r['credits'], $r['grade'], $r['grade'] * $r['credits']));
        }
        fclose($out);
        exit;
        
    default:
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid action'));
}