<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'gpa_system');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    return $pdo;
}

function requireRole($role) {
    if (!isset($_SESSION['role']) || !isset($_SESSION['last_activity']) || (time() - $_SESSION['last_activity']) > 1800) {
        session_destroy();
        header("Location: ?page=login");
        exit;
    }
    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        echo "Access Denied";
        exit;
    }
    $_SESSION['last_activity'] = time();
}

function flash($type, $msg) {
    $_SESSION['flash'] = array('type' => $type, 'msg' => $msg);
}

function showFlash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert alert-' . $f['type'] . ' alert-dismissible fade show">' . $f['msg'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['flash']);
    }
}

function h($str) {
    if ($str === null) $str = '';
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}