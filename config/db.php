
<?php

$databaseUrl = getenv("DATABASE_URL");

if (!$databaseUrl) {
    die("Database configuration is missing.");
}

$db = parse_url($databaseUrl);

if (!$db || empty($db["host"]) || empty($db["user"]) ||
    !isset($db["pass"]) || empty($db["path"])) {
    die("Invalid database configuration.");
}

$host = $db["host"];
$user = rawurldecode($db["user"]);
$password = rawurldecode($db["pass"]);
$database = ltrim($db["path"], "/");
$port = $db["port"] ?? 3306;

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Unable to connect to the database.");
}

$conn->set_charset("utf8mb4");

?>
