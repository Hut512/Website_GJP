<?php
/**
 * Authentication Controller
 */

class AuthController
{
    public function loginForm(): void
    {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        $error = '';
        $success = '';

        if (isset($_GET['registered'])) {
            $success = 'Registrierung erfolgreich! Sie können sich jetzt anmelden.';
        }
        if (isset($_GET['logout'])) {
            $success = 'Sie wurden erfolgreich abgemeldet.';
        }

        view('auth/login', compact('error', 'success'));
    }

    public function login(): void
    {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = '';

        if (empty($email) || empty($password)) {
            $error = 'Bitte füllen Sie alle Felder aus.';
            view('auth/login', compact('error'));
            return;
        }

        $result = loginUser($email, $password);

        if ($result['success']) {
            redirect('/dashboard');
        } else {
            $error = $result['error'];
            view('auth/login', compact('error'));
        }
    }

    public function registerForm(): void
    {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        $errors = [];
        view('auth/register', compact('errors'));
    }

    public function register(): void
    {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $privacy = isset($_POST['privacy']);

        $errors = [];

        // Validation
        if (empty($name)) {
            $errors[] = 'Name ist erforderlich';
        }

        if (empty($email)) {
            $errors[] = 'E-Mail ist erforderlich';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Ungültige E-Mail-Adresse';
        }

        if (empty($password)) {
            $errors[] = 'Passwort ist erforderlich';
        } elseif (strlen($password) < 8) {
            $errors[] = 'Passwort muss mindestens 8 Zeichen lang sein';
        }

        if ($password !== $passwordConfirm) {
            $errors[] = 'Passwörter stimmen nicht überein';
        }

        if (!$privacy) {
            $errors[] = 'Sie müssen der Datenschutzerklärung zustimmen';
        }

        if (!empty($errors)) {
            view('auth/register', compact('errors', 'name', 'email'));
            return;
        }

        $result = registerUser($name, $email, $password);

        if ($result['success']) {
            redirect('/login?registered=1');
        } else {
            $errors[] = $result['error'];
            view('auth/register', compact('errors', 'name', 'email'));
        }
    }

    public function logout(): void
    {
        logoutUser();
        redirect('/login?logout=1');
    }
}
