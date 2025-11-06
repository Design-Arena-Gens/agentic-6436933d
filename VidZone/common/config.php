<?php
// VidZone common configuration
declare(strict_types=1);

// Error reporting
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// App constants
$APP_NAME = 'VidZone';

// Database credentials
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'vidzone_db');

// Paths
define('ROOT_DIR', realpath(__DIR__ . '/..'));
define('UPLOADS_DIR', ROOT_DIR . '/uploads');

// Ensure uploads directory exists
if (!is_dir(UPLOADS_DIR)) {
    @mkdir(UPLOADS_DIR, 0777, true);
}

// Connect to MySQL
$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$DB_READY = true;
if ($mysqli->connect_errno) {
    // If database is missing, mark as not ready so install.php can run
    if ($mysqli->connect_errno === 1049 /* Unknown database */) {
        $DB_READY = false;
        // Try connecting without database to allow installer to run
        $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS);
    } else {
        die('Database connection failed: ' . $mysqli->connect_error);
    }
}

$mysqli->set_charset('utf8mb4');

function db(): mysqli {
    global $mysqli;
    return $mysqli;
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function current_url_path(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $uri  = $_SERVER['REQUEST_URI'] ?? '/';
    return $scheme . '://' . $host . $uri;
}

?>