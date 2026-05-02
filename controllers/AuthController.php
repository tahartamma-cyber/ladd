<?php
class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ?trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            
            $user = User::findByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['last_activity'] = time();
                
                header("Location: ?page=" . $user['role'] . ".dashboard");
                exit;
            } else {
                flash('danger', 'Invalid email or password');
                header("Location: ?page=login");
                exit;
            }
        }
        include 'views/login.php';
    }
    
    public function logout() {
        session_destroy();
        header("Location: ?page=login");
        exit;
    }
}