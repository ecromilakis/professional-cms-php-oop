<?php

class AuthController
{
    private User $userModel;

    public function __construct(?User $userModel = null)
    {
        $this->userModel = $userModel ?? new User();
    }

    public function login(): void
    {
        if (isset($_SESSION['user_id'])) {
            redirect('index.php?page=dashboard');
        }

        if (isPost()) {
            validateCsrf();

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                setFlash('danger', 'Completa ambos campos.');
                redirect('index.php?page=login');
            }

            $user = $this->userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role_id'] = $user['role_id'];
                redirect('index.php?page=dashboard');
            }

            setFlash('danger', 'Credenciales invalidas.');
            redirect('index.php?page=login');
        }

        $flash = getFlash();
        $user = null;
        include __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        redirect('index.php?page=login');
    }
}
