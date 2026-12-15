<?php
$DB_HOST = getenv('DB_HOST') ?: 'db';
$DB_NAME = getenv('DB_NAME') ?: 'vulnlab';
$DB_USER = getenv('DB_USER') ?: 'webapp';
$DB_PASS = getenv('DB_PASS');

// mysqli used for the SQLi endpoint (so classic UNION injection works there).
$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    die('Database connection failed: ' . htmlspecialchars($mysqli->connect_error));
}

// PDO used for the login (so it can be a *secure*, prepared-statement query:
// SQLi "tested and not exploitable" negative finding).
$pdo = new PDO(
    "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
    $DB_USER,
    $DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
