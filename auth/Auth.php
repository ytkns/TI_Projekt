<?php

namespace auth;

use appl\{View, Controller};

class Auth extends Controller
{
    protected $layout;
    protected $model;

    function __construct()
    {
        parent::__construct();
        $this->layout = new View('main');
        $this->layout->css   = $this->css;
        $this->layout->menu  = $this->menu;
        $this->layout->title = 'Kino';
        $this->model = new Model();
    }

    protected function page($header, $view)
    {
        if (isset($_GET['partial'])) {
            return '<h1>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</h1>' . $view;
        }
        $this->layout->header  = $header;
        $this->layout->content = $view;
        return $this->layout;
    }

    function register()
    {
        $errors = [];
        $email  = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email     = trim($_POST['email'] ?? '');
            $password  = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Podaj poprawny adres e-mail.';
            }
            if (strlen($password) < 8) {
                $errors[] = 'Hasło musi mieć co najmniej 8 znaków.';
            }
            if ($password !== $password2) {
                $errors[] = 'Hasła nie są takie same.';
            }
            if (!$errors && $this->model->findByEmail($email)) {
                $errors[] = 'Konto z takim adresem e-mail już istnieje.';
            }

            if (!$errors) {
                $user = $this->model->createUser($email, $password);
                $this->startUserSession($user);
                header('Location: index.php');
                exit;
            }
        }

        $view = new View('register');
        $view->errors = $errors;
        $view->email  = $email;
        return $this->page('Rejestracja', $view);
    }

    function login()
    {
        $errors = [];
        $email  = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->model->findByEmail($email);
            if ($user && password_verify($password, $user['password_hash'])) {
                $this->startUserSession($user);
                header('Location: index.php');
                exit;
            }
            $errors[] = 'Nieprawidłowy e-mail lub hasło.';
        }

        $view = new View('login');
        $view->errors = $errors;
        $view->email  = $email;
        return $this->page('Logowanie', $view);
    }

    function logout()
    {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }

    protected function startUserSession($user)
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
    }
}