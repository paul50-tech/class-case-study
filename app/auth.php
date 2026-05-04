<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function register_user(string $fullName, string $email, string $password): void
{
    $stmt = db()->prepare(
        'INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, "student")'
    );
    $stmt->execute([
        trim($fullName),
        strtolower(trim($email)),
        password_hash($password, PASSWORD_DEFAULT),
    ]);
}

function login_user(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    return true;
}

function logout_user(): void
{
    unset($_SESSION['user']);
}
