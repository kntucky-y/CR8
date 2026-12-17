<?php
// The storefront sets its own PHPSESSID cookie for every dcism.org subdomain, so this site receives both.
// PHP uses the first one, and browsers send the longest path first, so this path makes the admin cookie
// win. Otherwise the new session ID set at login could be ignored and the admin would look signed out.
session_set_cookie_params(['path' => '/api/', 'secure' => true, 'httponly' => true]);
session_start();
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

// Login
if ($method === 'POST' && !isset($_GET['action'])) {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = trim($data['username'] ?? '');
    $password = trim($data['password'] ?? '');

    if (empty($username) || empty($password)) {
        sendError('Username and password are required', 400);
    }

    $conn = getDbConnection();
    $stmt = $conn->prepare("SELECT id, username, password, is_superadmin FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    // Rows saved before hashing was added hold plain text, so those are compared directly. A hash must
    // never be compared that way, or a leaked hash would work as a password. Remove the plain-text case
    // once this returns no rows: SELECT id FROM admins WHERE password NOT LIKE '$2y$%'
    $stored = $admin['password'] ?? '';
    $is_hashed = password_get_info($stored)['algoName'] !== 'unknown';
    $password_matches = $is_hashed ? password_verify($password, $stored) : hash_equals($stored, $password);

    if ($admin && $password_matches) {
        // Replace plain text or an outdated hash. Strict mode makes MySQL reject a hash that does not fit
        // the column instead of cutting it short, which would lock the admin out. If saving fails, the
        // old value still works, so the login goes on.
        if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $conn->query("SET SESSION sql_mode = 'STRICT_ALL_TABLES'");
                $hash_stmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
                $hash_stmt->bind_param("si", $new_hash, $admin['id']);
                $hash_saved = $hash_stmt->execute();
                $hash_stmt->close();
            } catch (mysqli_sql_exception $e) {
                $hash_saved = false;
            }
            if (!$hash_saved) {
                error_log('Could not save the password hash for admin ' . $admin['id'] . '. Is admins.password VARCHAR(255)?');
            }
        }

        // Update last_signed_in
        $update_stmt = $conn->prepare("UPDATE admins SET last_signed_in = NOW() WHERE id = ?");
        $update_stmt->bind_param("i", $admin['id']);
        $update_stmt->execute();
        $update_stmt->close();

        // A new ID at login stops anyone who planted or saw the old one from using this session.
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['is_superadmin'] = $admin['is_superadmin'];
        $_SESSION['LAST_ACTIVITY'] = time();

        sendResponse([
            'success' => true,
            'admin' => [
                'id' => $admin['id'],
                'username' => $admin['username'],
                'is_superadmin' => $admin['is_superadmin']
            ]
        ]);
    } else {
        sendError('Invalid username or password', 401);
    }
}

// Logout
if ($method === 'POST' && isset($_GET['action']) && $_GET['action'] === 'logout') {
    if (isset($_SESSION['admin_id'])) {
        $conn = getDbConnection();
        $stmt = $conn->prepare("UPDATE admins SET last_signed_out = NOW() WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['admin_id']);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
    session_unset();
    session_destroy();
    sendResponse(['success' => true]);
}

// Check session
if ($method === 'GET' && isset($_GET['action']) && $_GET['action'] === 'check') {
    // Check inactivity timeout (10 minutes)
    if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 600)) {
        session_unset();
        session_destroy();
        sendResponse(['authenticated' => false]);
    }
    $_SESSION['LAST_ACTIVITY'] = time();

    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        sendResponse([
            'authenticated' => true,
            'admin' => [
                'id' => $_SESSION['admin_id'],
                'username' => $_SESSION['admin_username'],
                'is_superadmin' => $_SESSION['is_superadmin']
            ]
        ]);
    } else {
        sendResponse(['authenticated' => false]);
    }
}

sendError('Invalid request', 400);
