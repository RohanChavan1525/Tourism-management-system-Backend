<?php
// Removed declare(strict_types=1); for older PHP compatibility

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// CORS headers
header("Content-Type: application/json; charset=utf-8");
$allowedOrigin = isset($_ENV['CORS_ALLOWED']) ? $_ENV['CORS_ALLOWED'] : '*';
header("Access-Control-Allow-Origin: " . $allowedOrigin);
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Load DB bootstrap
require __DIR__ . '/../src/bootstrap.php';

// Parse URL
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
echo "<script>console.log('PHP value: " . addslashes($path) . "');</script>";
$segments = explode('/', trim($path, '/'));
echo "<script>console.log('PHP value: " . addslashes($path) . "');</script>";

// Check if first segment is "api"
if (!isset($segments[0]) || $segments[0] !== 'api') {   
    http_response_code(404);
    echo json_encode(['error'=>'Not Found']);
    exit;
}

// Get resource and optional ID
$resource = isset($segments[1]) ? $segments[1] : null;
echo "<script>console.log('PHP value: " . addslashes($resource) . "');</script>";
$id = isset($segments[2]) ? $segments[2] : null;

// Routing
switch ($resource) {
    case 'register':
        require __DIR__ . '/../src/controllers/registration.php';
        handle_register($_SERVER['REQUEST_METHOD']);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error'=>'Unknown resource']);
        break;
}
