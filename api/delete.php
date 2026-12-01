<?php
// Member 5: Delete feature
require_once '../config/db.php';

// Allow DELETE requests only
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    respond([
        'success' => false,
        'message' => 'Method not allowed'
    ], 405);
}

// Read JSON input
$data = getJsonInput();

// Validate student ID
$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    respond([
        'success' => false,
        'message' => 'Invalid student ID'
    ], 400);
}

try {
    // Delete student using prepared statement
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);

    // Check if a student was deleted
    if ($stmt->rowCount() === 0) {
        respond([
            'success' => false,
            'message' => 'Student not found'
        ], 404);
    }

    respond([
        'success' => true,
        'message' => 'Student deleted successfully'
    ], 200);

} catch (PDOException $e) {
    respond([
        'success' => false,
        'message' => 'Failed to delete student'
    ], 500);
}