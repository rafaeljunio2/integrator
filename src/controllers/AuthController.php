<?php

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_success']);
        require BASE_PATH . '/src/views/auth/login.php';
    }

    public function login(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['flash_error'] = 'Preencha todos os campos.';
            header('Location: /login');
            exit;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash_error'] = 'E-mail ou senha inválidos.';
            header('Location: /login');
            exit;
        }

        Auth::setSession($user);

        header($user['role'] === 'admin' ? 'Location: /admin' : 'Location: /');
        exit;
    }

    public function showRegister(): void
    {
        $error   = $_SESSION['flash_error'] ?? null;
        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
        require BASE_PATH . '/src/views/auth/register.php';
    }

    public function register(): void
    {
        $name            = trim($_POST['name'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['flash_error'] = 'Preencha todos os campos.';
            header('Location: /register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'E-mail inválido.';
            header('Location: /register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = 'A senha deve ter pelo menos 6 caracteres.';
            header('Location: /register');
            exit;
        }

        if ($password !== $confirmPassword) {
            $_SESSION['flash_error'] = 'As senhas não coincidem.';
            header('Location: /register');
            exit;
        }

        if ($this->userModel->emailExists($email)) {
            $_SESSION['flash_error'] = 'Este e-mail já está cadastrado.';
            header('Location: /register');
            exit;
        }

        $this->userModel->create($name, $email, $password);

        $_SESSION['flash_success'] = 'Cadastro realizado com sucesso! Faça login.';
        header('Location: /login');
        exit;
    }

    public function logout(): void
    {
        Auth::destroy();
        header('Location: /');
        exit;
    }
}
