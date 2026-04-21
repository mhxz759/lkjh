<?php

class AuthController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function loginPage() {
        if (isLoggedIn()) {
            if (isAdmin()) redirect('/admin/dashboard');
            else redirect('/barber/dashboard');
        }
        $settings = getSettings();
        $flash = getFlash();
        include __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        verifyCsrf();
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            flash('error', 'Preencha todos os campos.');
            redirect('/login');
        }

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'Email ou senha inválidos.');
            redirect('/login');
        }

        startSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            redirect('/admin/dashboard');
        } else {
            $stmt2 = $this->db->prepare("SELECT id FROM barbers WHERE user_id = ?");
            $stmt2->execute([$user['id']]);
            $barber = $stmt2->fetch();
            if ($barber) {
                $_SESSION['barber_id'] = $barber['id'];
            }
            redirect('/barber/dashboard');
        }
    }

    public function logout() {
        startSession();
        session_destroy();
        redirect('/login');
    }
}
