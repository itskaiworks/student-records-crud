<?php
// Member 3: Read feature
require_once '../config/db.php';

// TODO: allow GET only, read optional search parameter,
// SELECT students from the database, sort by name,
// then respond([...], 200).
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';

try {
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare(
            'SELECT id, name, course, year_level, created_at
             FROM students
             WHERE name LIKE ? OR course LIKE ?
             ORDER BY name ASC'
        );
        $stmt->execute([$like, $like]);
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, name, course, year_level, created_at
             FROM students
             ORDER BY name ASC'
        );
        $stmt->execute();
    }

    $rows = $stmt->fetchAll();

    respond([
        'success' => true,
        'data' => $rows,
    ], 200);
} catch (PDOException $e) {
    respond([
        'success' => false,
        'message' => 'Failed to fetch student records',
    ], 500);
}