<?php
declare(strict_types=1);

// Member 4: Update feature
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();

// getJsonInput() only falls back to [] for null, so a body like "abc" or 5 arrives as a string or number.
if (!is_array($input)) {
    respond(['success' => false, 'message' => 'Request body must be a JSON object.'], 400);
}

// Validate on the server even though the form already checks these.
$rawId = $input['id'] ?? null;
$id = is_bool($rawId) ? false : filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    respond(['success' => false, 'message' => 'A valid student id is required.'], 400);
}

$name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
if ($name === '') {
    respond(['success' => false, 'message' => 'Name is required.'], 400);
}
if (mb_strlen($name, 'UTF-8') > 100) {
    respond(['success' => false, 'message' => 'Name must be 100 characters or fewer.'], 400);
}

$course = is_string($input['course'] ?? null) ? trim($input['course']) : '';
if ($course === '') {
    respond(['success' => false, 'message' => 'Course is required.'], 400);
}
if (mb_strlen($course, 'UTF-8') > 50) {
    respond(['success' => false, 'message' => 'Course must be 50 characters or fewer.'], 400);
}

$rawYear = $input['year_level'] ?? null;
$yearLevel = is_bool($rawYear) ? false : filter_var($rawYear, FILTER_VALIDATE_INT);
if ($yearLevel === false || $yearLevel < 1 || $yearLevel > 5) {
    respond(['success' => false, 'message' => 'Year level must be a whole number between 1 and 5.'], 400);
}

try {
    // Look the id up first: MySQL reports 0 changed rows when a record is saved without changes,
    // so the UPDATE's row count alone can't tell "not found" apart from "nothing changed".
    $find = $pdo->prepare('SELECT id FROM students WHERE id = ?');
    $find->execute([$id]);
    if ($find->fetch() === false) {
        respond(['success' => false, 'message' => 'Student not found.'], 404);
    }

    $stmt = $pdo->prepare('UPDATE students SET name = ?, course = ?, year_level = ? WHERE id = ?');
    $stmt->execute([$name, $course, $yearLevel, $id]);
    respond(['success' => true]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Failed to update student record.'], 500);
}
