<?php
class AdminController {
    private function redirect($page) {
        header("Location: ?page=admin." . $page);
        exit;
    }
    
    public function dashboard() {
        $stats = array(
            'students' => User::countByRole('student'),
            'professors' => User::countByRole('professor'),
            'semesters' => Semester::count(),
            'avg_gpa' => GPA::getAverageBySemester()
        );
        include 'views/admin/dashboard.php';
    }
    
    public function semesters() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : null;
            $label = isset($_POST['label']) ? trim($_POST['label']) : '';
            $year = isset($_POST['academic_year']) ? trim($_POST['academic_year']) : '';
            
            if ($id) {
                Semester::update($id, $label, $year);
                flash('success', 'Semester updated');
            } else {
                Semester::create($label, $year);
                flash('success', 'Semester created');
            }
            $this->redirect('semesters');
        }
        
        if (isset($_GET['toggle'])) {
            Semester::setAllInactive();
            Semester::setActive((int)$_GET['toggle']);
            flash('success', 'Active semester updated');
            $this->redirect('semesters');
        }
        
        if (isset($_GET['delete'])) {
            $id = (int)$_GET['delete'];
            if (Course::countBySemester($id) > 0) {
                flash('danger', 'Cannot delete: semester has linked courses');
            } else {
                Semester::delete($id);
                flash('success', 'Semester deleted');
            }
            $this->redirect('semesters');
        }
        
        $semesters = Semester::getAll();
        include 'views/admin/semesters.php';
    }
    
    public function courses() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : null;
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $credits = isset($_POST['credits']) ? (int)$_POST['credits'] : 0;
            $semId = isset($_POST['semester_id']) ? (int)$_POST['semester_id'] : 0;
            
            if ($credits <= 0) {
                flash('danger', 'Credits must be positive');
                $this->redirect('courses');
            }
            
            if ($id) {
                Course::update($id, $name, $credits, $semId);
                flash('success', 'Course updated');
            } else {
                Course::create($name, $credits, $semId);
                flash('success', 'Course created');
            }
            $this->redirect('courses');
        }
        
        if (isset($_GET['delete'])) {
            $id = (int)$_GET['delete'];
            if (Grade::countByCourse($id) > 0) {
                flash('danger', 'Cannot delete: grades exist for this course');
            } else {
                Course::delete($id);
                flash('success', 'Course deleted');
            }
            $this->redirect('courses');
        }
        
        $courses = Course::getAll();
        $semesters = Semester::getAll();
        include 'views/admin/courses.php';
    }
    
    public function professors() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : null;
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $pass = isset($_POST['password']) ? $_POST['password'] : '';
            
            if (User::emailExists($email, $id)) {
                flash('danger', 'Email already in use');
                $this->redirect('professors');
            }
            
            if (!$id) {
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                User::create($name, $email, $hash, 'professor');
                flash('success', 'Professor created');
            } else {
                User::update($id, $name, $email);
                if ($pass) {
                    User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
                }
                flash('success', 'Professor updated');
            }
            $this->redirect('professors');
        }
        
        if (isset($_GET['delete'])) {
            User::delete((int)$_GET['delete']);
            flash('success', 'Professor deleted');
            $this->redirect('professors');
        }
        
        $professors = User::getAllByRole('professor');
        include 'views/admin/professors.php';
    }
    
    public function students() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : null;
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $pass = isset($_POST['password']) ? $_POST['password'] : '';
            
            if (User::emailExists($email, $id)) {
                flash('danger', 'Email already in use');
                $this->redirect('students');
            }
            
            if (!$id) {
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                User::create($name, $email, $hash, 'student');
                flash('success', 'Student created');
            } else {
                User::update($id, $name, $email);
                if ($pass) {
                    User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
                }
                flash('success', 'Student updated');
            }
            $this->redirect('students');
        }
        
        if (isset($_GET['delete'])) {
            User::delete((int)$_GET['delete']);
            flash('success', 'Student deleted');
            $this->redirect('students');
        }
        
        $students = User::getAllByRole('student');
        include 'views/admin/students.php';
    }
    
    public function enrollments() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentId = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 0;
            $newIds = isset($_POST['semester_ids']) ? $_POST['semester_ids'] : array();
            $currentIds = Enrollment::getSemesterIds($studentId);
            
            $toAdd = array_diff($newIds, $currentIds);
            $toRemove = array_diff($currentIds, $newIds);
            $warnings = array();
            
            foreach ($toAdd as $semId) {
                Enrollment::create($studentId, $semId);
            }
            
            foreach ($toRemove as $semId) {
                if (Grade::countByStudentSemester($studentId, $semId) > 0) {
                    $warnings[] = "Cannot remove semester with grades";
                } else {
                    Enrollment::delete($studentId, $semId);
                }
            }
            
            $msg = 'Enrollments updated';
            if (!empty($warnings)) $msg .= ' (some semesters skipped due to existing grades)';
            flash('success', $msg);
            $this->redirect('enrollments&student_id=' . $studentId);
        }
        
        $studentId = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
        $student = User::find($studentId);
        $semesters = Semester::getAll();
        $enrolledIds = Enrollment::getSemesterIds($studentId);
        include 'views/admin/enrollments.php';
    }
    
    public function assignments() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $profId = isset($_POST['professor_id']) ? (int)$_POST['professor_id'] : 0;
            $courseId = isset($_POST['course_id']) ? (int)$_POST['course_id'] : 0;
            $semId = isset($_POST['semester_id']) ? (int)$_POST['semester_id'] : 0;
            
            if (Assignment::courseAlreadyAssigned($courseId, $semId)) {
                flash('danger', 'Course already assigned for this semester');
                $this->redirect('assignments');
            }
            
            Assignment::create($profId, $courseId, $semId);
            flash('success', 'Assignment created');
            $this->redirect('assignments');
        }
        
        if (isset($_GET['delete'])) {
            $db = getDB();
            $db->prepare("DELETE FROM assignments WHERE id = ?")->execute(array((int)$_GET['delete']));
            flash('success', 'Assignment deleted');
            $this->redirect('assignments');
        }
        
        $assignments = getDB()->query("SELECT a.*, p.name as prof_name, c.name as course_name, 
                                      s.label, s.academic_year 
                                      FROM assignments a 
                                      JOIN users p ON a.professor_id = p.id 
                                      JOIN courses c ON a.course_id = c.id 
                                      JOIN semesters s ON a.semester_id = s.id 
                                      ORDER BY s.created_at DESC")->fetchAll();
        $professors = User::getAllByRole('professor');
        $courses = Course::getAll();
        $semesters = Semester::getAll();
        include 'views/admin/assignments.php';
    }
}