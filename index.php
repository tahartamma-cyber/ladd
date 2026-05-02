<?php
require_once 'config.php';

function loadModel($class) {
    $file = 'models/' . $class . '.php';
    if (file_exists($file)) require_once $file;
}
spl_autoload_register('loadModel');

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

if ($page == 'login') {
    require_once 'controllers/AuthController.php';
    $c = new AuthController();
    $c->login();
} elseif ($page == 'logout') {
    require_once 'controllers/AuthController.php';
    $c = new AuthController();
    $c->logout();
} elseif (substr($page, 0, 6) == 'admin.') {
    requireRole('admin');
    require_once 'controllers/AdminController.php';
    $c = new AdminController();
    $action = substr($page, 6);
    if (method_exists($c, $action)) $c->$action();
    else { header("Location: ?page=admin.dashboard"); exit; }
} elseif (substr($page, 0, 10) == 'professor.') {
    requireRole('professor');
    require_once 'controllers/ProfessorController.php';
    $c = new ProfessorController();
    $c->grades();
} elseif (substr($page, 0, 8) == 'student.') {
    requireRole('student');
    require_once 'controllers/StudentController.php';
    $c = new StudentController();
    $action = substr($page, 8);
    if (method_exists($c, $action)) $c->$action();
    else { header("Location: ?page=student.dashboard"); exit; }
} else {
    header("Location: ?page=login");
    exit;
}