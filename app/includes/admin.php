<?php
/**
 * Admin Functions
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

/**
 * Get all users (admin only)
 */
function getAllUsers($page = 1, $perPage = 20) {
    $db = getDbConnection();
    $offset = ($page - 1) * $perPage;

    $stmt = $db->prepare("SELECT id, name, email, role, is_active, created_at, last_login FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute([$perPage, $offset]);
    $users = $stmt->fetchAll();

    // Get total count
    $stmt = $db->query("SELECT COUNT(*) as total FROM users");
    $total = $stmt->fetch()['total'];

    return [
        'users' => $users,
        'total' => $total,
        'pages' => ceil($total / $perPage),
        'current_page' => $page
    ];
}

/**
 * Get user by ID (admin only)
 */
function getUserById($userId) {
    $db = getDbConnection();
    $stmt = $db->prepare("SELECT id, name, email, role, is_active, created_at, last_login FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

/**
 * Update user (admin only)
 */
function adminUpdateUser($userId, $data) {
    $db = getDbConnection();

    $allowedFields = ['name', 'email', 'role', 'is_active'];
    $updates = [];
    $values = [];

    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updates[] = "$field = ?";
            $values[] = $data[$field];
        }
    }

    if (empty($updates)) {
        return ['success' => false, 'error' => 'Keine Änderungen'];
    }

    $values[] = $userId;
    $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute($values);

    return ['success' => true];
}

/**
 * Delete user (admin only)
 */
function deleteUser($userId) {
    $db = getDbConnection();

    // Prevent deleting own account
    startSession();
    if ($_SESSION['user_id'] == $userId) {
        return ['success' => false, 'error' => 'Sie können Ihr eigenes Konto nicht löschen'];
    }

    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$userId]);

    return ['success' => true];
}

/**
 * Reset user password (admin only)
 */
function adminResetPassword($userId, $newPassword) {
    $db = getDbConnection();

    if (strlen($newPassword) < 8) {
        return ['success' => false, 'error' => 'Passwort muss mindestens 8 Zeichen lang sein'];
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashedPassword, $userId]);

    return ['success' => true];
}

/**
 * Get dashboard statistics (admin only)
 */
function getDashboardStats() {
    $db = getDbConnection();

    $stats = [];

    // Total users
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $stats['total_users'] = $stmt->fetch()['count'];

    // Active users
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE is_active = TRUE");
    $stats['active_users'] = $stmt->fetch()['count'];

    // Admin count
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $stats['admin_count'] = $stmt->fetch()['count'];

    // Users registered this month
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')");
    $stats['new_users_month'] = $stmt->fetch()['count'];

    // Recent logins (last 24 hours)
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE last_login >= DATE_SUB(NOW(), INTERVAL 24 HOUR)");
    $stats['recent_logins'] = $stmt->fetch()['count'];

    // Failed login attempts (last 24 hours)
    $stmt = $db->query("SELECT COUNT(*) as count FROM rate_limits WHERE action_type = 'login' AND successful = FALSE AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)");
    $stats['failed_logins'] = $stmt->fetch()['count'];

    return $stats;
}

/**
 * Get recent users (admin only)
 */
function getRecentUsers($limit = 5) {
    $db = getDbConnection();
    $stmt = $db->prepare("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/**
 * Search users (admin only)
 */
function searchUsers($query) {
    $db = getDbConnection();
    $searchTerm = "%$query%";
    $stmt = $db->prepare("SELECT id, name, email, role, is_active, created_at FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC LIMIT 50");
    $stmt->execute([$searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}
