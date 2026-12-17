<?php
// Cross-origin access is opt-in; same-origin deployments do not need CORS.
$allowed_origins = array_filter(array_map(
    'trim',
    explode(',', getenv('CR8_ALLOWED_ORIGINS') ?: '')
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

function getDbConnection() {
    $credentials = [
        getenv('CR8_DB_HOST'),
        getenv('CR8_DB_USER'),
        getenv('CR8_DB_PASSWORD'),
        getenv('CR8_DB_NAME')
    ];

    if (in_array(false, $credentials, true) || in_array('', $credentials, true)) {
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
