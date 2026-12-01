<?php
declare(strict_types=1);

// Member 2: Create feature
require_once '../config/db.php';

final class StudentInputValidator
{
    private const MIN_YEAR = 1;
    private const MAX_YEAR = 5;
    private const MAX_NAME_LENGTH = 100;
    private const MAX_COURSE_LENGTH = 50;

    /**
     * @param array<string, mixed> $input
     * @return array{name: string, course: string, year_level: int}
     */
    public function validate(array $input): array
    {
        $rawName = $input['name'] ?? null;
        $rawCourse = $input['course'] ?? null;
        $rawYear = $input['year_level'] ?? null;

        $name = is_string($rawName) ? trim($rawName) : '';
        if ($name === '') {
            throw new InvalidArgumentException('Name is required.');
        }
        if (mb_strlen($name, 'UTF-8') > self::MAX_NAME_LENGTH) {
            throw new InvalidArgumentException('Name must be 100 characters or fewer.');
        }

        $course = is_string($rawCourse) ? trim($rawCourse) : '';
        if ($course === '') {
            throw new InvalidArgumentException('Course is required.');
        }
        if (mb_strlen($course, 'UTF-8') > self::MAX_COURSE_LENGTH) {
            throw new InvalidArgumentException('Course must be 50 characters or fewer.');
        }

        if (is_bool($rawYear) || filter_var($rawYear, FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException('Year level must be a whole number between 1 and 5.');
        }

        $yearLevel = (int) $rawYear;
        if ($yearLevel < self::MIN_YEAR || $yearLevel > self::MAX_YEAR) {
            throw new InvalidArgumentException('Year level must be between 1 and 5.');
        }

        return [
            'name' => $name,
            'course' => $course,
            'year_level' => $yearLevel,
        ];
    }
}

final class StudentCreator
{
    public function __construct(
        private PDO $pdo,
        private StudentInputValidator $validator,
    ) {}

    /** @param array<string, mixed> $input */
    public function create(array $input): int
    {
        $data = $this->validator->validate($input);

        $stmt = $this->pdo->prepare(
            'INSERT INTO students (name, course, year_level) VALUES (?, ?, ?)'
        );
        $stmt->execute([$data['name'], $data['course'], $data['year_level']]);

        return (int) $this->pdo->lastInsertId();
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

try {
    $creator = new StudentCreator($pdo, new StudentInputValidator());
    $id = $creator->create(getJsonInput());
    respond(['success' => true, 'id' => $id], 201);
} catch (InvalidArgumentException $e) {
    respond(['success' => false, 'message' => $e->getMessage()], 400);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Failed to create student record'], 500);
}
