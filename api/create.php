<?php
declare(strict_types=1);

// Member 2: Create feature
require_once '../config/db.php';

final class StudentCreator
{
    public function __construct(private PDO $pdo) {}

    public function insert(string $name, string $course, int $yearLevel): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO students (name, course, year_level) VALUES (?, ?, ?)'
        );
        $stmt->execute([$name, $course, $yearLevel]);

        return (int) $this->pdo->lastInsertId();
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();
$name = (string) ($input['name'] ?? '');
$course = (string) ($input['course'] ?? '');
$yearLevel = (int) ($input['year_level'] ?? 0);

try {
    $creator = new StudentCreator($pdo);
    $id = $creator->insert($name, $course, $yearLevel);
    respond(['success' => true, 'id' => $id], 201);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Failed to create student record'], 500);
}
