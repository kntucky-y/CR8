<?php
// Handle CORS for development and production
$allowed_origins = [
    'http://localhost:5173',
    'http://localhost:5174',
    'https://cr8admin.dcism.org'
];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowed_origins)) {
    header('Access-Control-Allow-Origin: ' . $origin);
}

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Browsers attach the admin's session cookie to requests that other pages send, and SameSite does not
// stop pages on other dcism.org subdomains, so only the sites listed above may change data. Pages
// cannot fake either header. Browsers send Origin with every write; Referer covers a proxy that drops
// it. With neither, the sender is unknown and the request is refused.
function isFromAllowedSite($allowed_origins) {
    if (isset($_SERVER['HTTP_ORIGIN'])) {
        return in_array($_SERVER['HTTP_ORIGIN'], $allowed_origins, true);
    }

    foreach ($allowed_origins as $allowed) {
        // The slash keeps https://cr8admin.dcism.org.example.com from matching.
        if (strpos($_SERVER['HTTP_REFERER'] ?? '', $allowed . '/') === 0) {
            return true;
        }
    }
    return false;
}

// GET and HEAD are let through, so no endpoint may change data on them.
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true) && !isFromAllowedSite($allowed_origins)) {
    sendError('This request did not come from the admin site', 403);
}

// Settings come from the server environment or, on hosts that cannot set it, from config.local.php.
// That file holds passwords, so git ignores it. See config.local.example.php.
function configValue($name) {
    static $local = null;
    if ($local === null) {
        $file = __DIR__ . '/config.local.php';
        $local = is_file($file) ? require $file : [];
    }

    $value = getenv($name);
    return $value === false || $value === '' ? ($local[$name] ?? '') : $value;
}

function getDbConnection() {
    $credentials = [
        configValue('CR8_DB_HOST'),
        configValue('CR8_DB_USER'),
        configValue('CR8_DB_PASSWORD'),
        configValue('CR8_DB_NAME')
    ];

    if (in_array('', $credentials, true)) {
        http_response_code(500);
        echo json_encode(['error' => 'Database configuration is missing']);
        exit();
    }

    // PHP 8.1+ throws on a failed connection; uncaught, the trace can leak the credentials.
    try {
        $conn = new mysqli(...$credentials);
    } catch (mysqli_sql_exception $e) {
        $conn = null;
    }

    if ($conn === null || $conn->connect_error) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        exit();
    }
    return $conn;
}

function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

function sendError($message, $statusCode = 400) {
    http_response_code($statusCode);
    echo json_encode(['error' => $message]);
    exit();
}
