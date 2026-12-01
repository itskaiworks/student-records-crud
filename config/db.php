<?php
// Shared database connection.
// 'localhost' fails inside Docker ("No such file or directory"), so try
// network hosts instead. The first one that connects is used.
$hosts = ['127.0.0.1', 'db', 'mysql', 'mariadb', 'host.docker.internal'];
$dbname = 'student_records';
$user = 'root';
$pass = 'rootpassword';

header('Content-Type: application/json');

$pdo = null;
foreach ($hosts as $host) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 2,
        ]);
        break;
    } catch (PDOException $e) {
        $pdo = null;
    }
}

if ($pdo === null) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Send a JSON response and stop.
function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Read the JSON body sent by fetch().
function getJsonInput() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}