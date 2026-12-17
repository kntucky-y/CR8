<?php
// Cross-origin access is opt-in; same-origin deployments do not need CORS.
$allowed_origins = array_filter(array_map(
    'trim',
    explode(',', configValue('CR8_ALLOWED_ORIGINS'))
));
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($origin !== '' && in_array($origin, $allowed_origins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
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
    $conn->set_charset("utf8mb4");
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
