<?php
/**
 * Admin Controller
 */

require_once APP_PATH . '/includes/admin.php';

class AdminController
{
    public function __construct()
    {
        requireAdmin();
    }

    public function index(): void
    {
        $stats = getDashboardStats();
        $recentUsers = getRecentUsers(5);

        view('admin/index', compact('stats', 'recentUsers'));
    }

    public function users(): void
    {
        $success = $_SESSION['flash_success'] ?? '';
        $error = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $page = max(1, intval($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');

        if ($search) {
            $users = searchUsers($search);
            $totalPages = 1;
        } else {
            $data = getAllUsers($page);
            $users = $data['users'];
            $totalPages = $data['pages'];
        }

        view('admin/users', compact('users', 'totalPages', 'page', 'search', 'success', 'error'));
    }

    public function deleteUser(): void
    {
        $userId = $_POST['user_id'] ?? 0;

        $result = deleteUser($userId);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Benutzer erfolgreich gelöscht';
        } else {
            $_SESSION['flash_error'] = $result['error'];
        }

        redirect('/admin/users');
    }

    public function toggleUserStatus(): void
    {
        $userId = $_POST['user_id'] ?? 0;
        $user = getUserById($userId);

        if ($user) {
            adminUpdateUser($userId, ['is_active' => !$user['is_active']]);
            $_SESSION['flash_success'] = 'Benutzerstatus aktualisiert';
        }

        redirect('/admin/users');
    }

    public function changeRole(): void
    {
        $userId = $_POST['user_id'] ?? 0;
        $newRole = $_POST['role'] ?? 'user';

        adminUpdateUser($userId, ['role' => $newRole]);
        $_SESSION['flash_success'] = 'Benutzerrolle aktualisiert';

        redirect('/admin/users');
    }

    public function resetPassword(): void
    {
        $userId = $_POST['user_id'] ?? 0;
        $newPassword = $_POST['new_password'] ?? '';

        $result = adminResetPassword($userId, $newPassword);

        if ($result['success']) {
            $_SESSION['flash_success'] = 'Passwort erfolgreich zurückgesetzt';
        } else {
            $_SESSION['flash_error'] = $result['error'];
        }

        redirect('/admin/users');
    }
}
