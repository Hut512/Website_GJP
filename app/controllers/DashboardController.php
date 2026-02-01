<?php
/**
 * Dashboard Controller
 */

class DashboardController
{
    public function __construct()
    {
        requireLogin();
    }

    public function index(): void
    {
        $user = getCurrentUser();
        $success = $_SESSION['flash_success'] ?? '';
        $error = $_SESSION['flash_error'] ?? '';

        // Clear flash messages
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        view('dashboard/index', compact('user', 'success', 'error'));
    }

    public function updateProfile(): void
    {
        $user = getCurrentUser();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        $result = updateProfile($user['id'], $name, $email);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Profil erfolgreich aktualisiert';
        } else {
            $_SESSION['flash_error'] = $result['error'];
        }

        redirect('/dashboard');
    }

    public function updatePassword(): void
    {
        $user = getCurrentUser();

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($newPassword !== $confirmPassword) {
            $_SESSION['flash_error'] = 'Passwörter stimmen nicht überein';
            redirect('/dashboard');
            return;
        }

        $result = updatePassword($user['id'], $currentPassword, $newPassword);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Passwort erfolgreich geändert';
        } else {
            $_SESSION['flash_error'] = $result['error'];
        }

        redirect('/dashboard');
    }
}
