<?php
/**
 * Authentication Functions
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Register a new user
 */
function registerUser($name, $email, $password) {
    $db = getDbConnection();

    // Check if email exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'error' => 'E-Mail-Adresse bereits registriert'];
    }

    // Validate password strength
    if (strlen($password) < 8) {
        return ['success' => false, 'error' => 'Passwort muss mindestens 8 Zeichen lang sein'];
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");

    try {
        $stmt->execute([$name, $email, $hashedPassword]);
        return ['success' => true, 'user_id' => $db->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'error' => 'Registrierung fehlgeschlagen'];
    }
}

/**
 * Login user
 */
function loginUser($email, $password) {
    $db = getDbConnection();
    startSession();

    // Check login attempts (rate limiting)
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if (isRateLimited($ip)) {
        return ['success' => false, 'error' => 'Zu viele Anmeldeversuche. Bitte warten Sie 15 Minuten.'];
    }

    // Find user by email
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        // Log failed attempt
        logLoginAttempt($ip, $email, false);
        return ['success' => false, 'error' => 'Ungültige Anmeldedaten'];
    }

    if (!$user['is_active']) {
        logLoginAttempt($ip, $email, false);
        return ['success' => false, 'error' => 'Konto ist deaktiviert'];
    }

    // Log successful login
    logLoginAttempt($ip, $email, true);

    // Update last login
    $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);

    // Create session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['logged_in'] = true;

    // Regenerate session ID for security
    session_regenerate_id(true);

    return ['success' => true, 'user' => $user];
}

/**
 * Logout user
 */
function logoutUser() {
    startSession();

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();
    return true;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    startSession();
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    startSession();
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Get current user data
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }

    $db = getDbConnection();
    $stmt = $db->prepare("SELECT id, name, email, role, created_at, last_login FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

/**
 * Require login - redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login');
        exit;
    }
}

/**
 * Require admin - redirect if not admin
 */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /login');
        exit;
    }
}

/**
 * Log a rate-limited action
 *
 * @param string $action Action type (e.g., 'login', 'password_reset', 'registration')
 * @param string $identifier Identifier for the action (e.g., username, email)
 * @param bool $successful Whether the action was successful
 * @param array|null $metadata Optional additional data to store
 */
function logRateLimitedAction($action, $identifier, $successful = false, $metadata = null) {
    try {
        $db = getDbConnection();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $metadataJson = $metadata ? json_encode($metadata) : null;

        $stmt = $db->prepare("INSERT INTO rate_limits (action_type, identifier, ip_address, successful, metadata) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$action, $identifier, $ip, $successful, $metadataJson]);
    } catch (PDOException $e) {
        // Silently fail if rate_limits table doesn't exist
        // This allows the app to work before running schema.sql
    }
}

/**
 * Check if an action is rate limited
 *
 * @param string $action Action type to check
 * @param int $maxAttempts Maximum failed attempts allowed
 * @param int $windowMinutes Time window in minutes
 * @param string|null $identifier Optional identifier (if null, checks by IP only)
 * @return bool True if rate limited
 */
function isActionRateLimited($action, $maxAttempts = 5, $windowMinutes = 15, $identifier = null) {
    try {
        $db = getDbConnection();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        if ($identifier) {
            $stmt = $db->prepare("SELECT COUNT(*) as attempts FROM rate_limits WHERE action_type = ? AND (ip_address = ? OR identifier = ?) AND successful = FALSE AND created_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)");
            $stmt->execute([$action, $ip, $identifier, $windowMinutes]);
        } else {
            $stmt = $db->prepare("SELECT COUNT(*) as attempts FROM rate_limits WHERE action_type = ? AND ip_address = ? AND successful = FALSE AND created_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)");
            $stmt->execute([$action, $ip, $windowMinutes]);
        }

        $result = $stmt->fetch();
        return $result['attempts'] >= $maxAttempts;
    } catch (PDOException $e) {
        // If table doesn't exist, don't rate limit
        return false;
    }
}

/**
 * Log login attempt (convenience wrapper)
 */
function logLoginAttempt($ip, $username, $successful) {
    logRateLimitedAction('login', $username, $successful, ['ip' => $ip]);
}

/**
 * Check if IP is rate limited for login
 */
function isRateLimited($ip) {
    return isActionRateLimited('login', 5, 15);
}

/**
 * Update user password
 */
function updatePassword($userId, $currentPassword, $newPassword) {
    $db = getDbConnection();

    // Get current password
    $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'error' => 'Aktuelles Passwort ist falsch'];
    }

    if (strlen($newPassword) < 8) {
        return ['success' => false, 'error' => 'Neues Passwort muss mindestens 8 Zeichen lang sein'];
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashedPassword, $userId]);

    return ['success' => true];
}

/**
 * Update user profile
 */
function updateProfile($userId, $name, $email) {
    $db = getDbConnection();

    // Check if email is taken by another user
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $userId]);
    if ($stmt->fetch()) {
        return ['success' => false, 'error' => 'E-Mail-Adresse bereits vergeben'];
    }

    $stmt = $db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $stmt->execute([$name, $email, $userId]);

    // Update session
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;

    return ['success' => true];
}
