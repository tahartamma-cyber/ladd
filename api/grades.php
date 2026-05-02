<?php
require_once '../config.php';

// Auto-load models
function loadModel($class) {
    $file = '../models/' . $class . '.php';
    if (file_exists($file)) require_once $file;
}
spl_autoload_register('loadModel');

header('Content-Type: application/json');

requireRole('professor');
$profId = $_SESSION['user_id'];

// Determine action
$action = '';
if (isset($_GET['action'])) {
    $action = $_GET['action'];
} elseif (isset($_POST['action'])) {
    $action = $_POST['action'];
}

switch ($action) {
    
    // Get courses for professor in semester
    case 'courses':
        $semId = isset($_GET['semester_id']) ? intval($_GET['semester_id']) : 0;
        
        if ($semId <= 0) {
            echo json_encode(array('error' => 'Invalid semester ID'));
            exit;
        }
        
        $courses = Assignment::getCoursesByProfessorAndSemester($profId, $semId);
        echo json_encode($courses);
        break;
    
    // Get students with grades for course
    case 'students':
        $semId = isset($_GET['semester_id']) ? intval($_GET['semester_id']) : 0;
        $courseId = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
        
        if ($semId <= 0 || $courseId <= 0) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid parameters'));
            exit;
        }
        
        // Verify professor is assigned to this course
        if (!Assignment::exists($profId, $courseId, $semId)) {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden: You are not assigned to this course'));
            exit;
        }
        
        $students = Enrollment::getStudentsBySemester($semId);
        
        // Add existing grades
        foreach ($students as $key => $s) {
            $students[$key]['grade'] = Grade::get($s['id'], $courseId, $semId);
        }
        
        echo json_encode($students);
        break;
    
    // Save grades
    case 'save':
        $semId = isset($_POST['semester_id']) ? intval($_POST['semester_id']) : 0;
        $courseId = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
        $entries = isset($_POST['grades']) ? $_POST['grades'] : array();
        
        if ($semId <= 0 || $courseId <= 0) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid parameters'));
            exit;
        }
        
        // Verify professor is assigned
        if (!Assignment::exists($profId, $courseId, $semId)) {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden'));
            exit;
        }
        
        $saved = 0;
        $validGrades = array('0.0', '1.0', '2.0', '3.0', '4.0');
        
        foreach ($entries as $entry) {
            $studentId = isset($entry['student_id']) ? intval($entry['student_id']) : 0;
            $grade = isset($entry['grade']) ? $entry['grade'] : '';
            
            // Skip empty or invalid grades
            if (empty($grade) || !in_array($grade, $validGrades)) {
                continue;
            }
            
            // Save grade
            Grade::upsert($studentId, $courseId, $semId, $profId, $grade);
            
            // Recalculate GPA
            GPA::recompute($studentId, $semId);
            
            $saved++;
        }
        
        echo json_encode(array(
            'success' => true, 
            'saved' => $saved,
            'message' => $saved . ' grade(s) saved successfully'
        ));
        break;
    
    default:
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid or missing action parameter'));
        break;
}