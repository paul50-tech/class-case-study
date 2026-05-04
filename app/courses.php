<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function all_courses(string $search = '', string $department = ''): array
{
    $sql = 'SELECT c.*,
              (SELECT COUNT(*) FROM registrations r WHERE r.course_id = c.id) AS enrolled
            FROM courses c
            WHERE 1 = 1';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (c.code LIKE ? OR c.title LIKE ? OR c.instructor LIKE ?)';
        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term);
    }

    if ($department !== '') {
        $sql .= ' AND c.department = ?';
        $params[] = $department;
    }

    $sql .= ' ORDER BY c.code';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function departments(): array
{
    return db()->query('SELECT DISTINCT department FROM courses ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);
}

function student_courses(int $userId): array
{
    $stmt = db()->prepare(
        'SELECT c.*, r.registered_at
         FROM registrations r
         JOIN courses c ON c.id = r.course_id
         WHERE r.user_id = ?
         ORDER BY r.registered_at DESC'
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function registration_summary(): array
{
    return db()->query(
        'SELECT c.code, c.title, c.capacity,
          (SELECT COUNT(*) FROM registrations r WHERE r.course_id = c.id) AS enrolled
         FROM courses c
         ORDER BY c.code'
    )->fetchAll();
}

function register_for_course(int $userId, int $courseId): string
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            'SELECT c.capacity,
              (SELECT COUNT(*) FROM registrations r WHERE r.course_id = c.id) AS enrolled
             FROM courses c
             WHERE c.id = ?
             FOR UPDATE'
        );
        $stmt->execute([$courseId]);
        $course = $stmt->fetch();

        if (!$course) {
            $pdo->rollBack();
            return 'Course not found.';
        }

        if ((int) $course['enrolled'] >= (int) $course['capacity']) {
            $pdo->rollBack();
            return 'This course is already full.';
        }

        $stmt = $pdo->prepare('INSERT INTO registrations (user_id, course_id) VALUES (?, ?)');
        $stmt->execute([$userId, $courseId]);
        $pdo->commit();
        return 'Registration successful.';
    } catch (PDOException $exception) {
        $pdo->rollBack();
        if ($exception->getCode() === '23000') {
            return 'You are already registered for this course.';
        }
        throw $exception;
    }
}

function drop_course(int $userId, int $courseId): void
{
    $stmt = db()->prepare('DELETE FROM registrations WHERE user_id = ? AND course_id = ?');
    $stmt->execute([$userId, $courseId]);
}

function save_course(array $data, ?int $courseId = null): void
{
    $values = [
        trim($data['code']),
        trim($data['title']),
        trim($data['department']),
        trim($data['instructor']),
        (int) $data['capacity'],
        trim($data['description']),
        trim($data['schedule']),
    ];

    if ($courseId) {
        $values[] = $courseId;
        $stmt = db()->prepare(
            'UPDATE courses
             SET code = ?, title = ?, department = ?, instructor = ?, capacity = ?, description = ?, schedule = ?
             WHERE id = ?'
        );
    } else {
        $stmt = db()->prepare(
            'INSERT INTO courses (code, title, department, instructor, capacity, description, schedule)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
    }

    $stmt->execute($values);
}

function find_course(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM courses WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function delete_course(int $id): void
{
    $stmt = db()->prepare('DELETE FROM courses WHERE id = ?');
    $stmt->execute([$id]);
}
