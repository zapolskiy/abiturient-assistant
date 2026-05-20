<?php
session_start();

define('DATA_DIR', __DIR__ . '/data/');
define('USERS_FILE', DATA_DIR . 'users.json');

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}

function getUsers(): array {
    if (!file_exists(USERS_FILE)) {
        file_put_contents(USERS_FILE, json_encode([], JSON_UNESCAPED_UNICODE));
        return [];
    }
    $data = file_get_contents(USERS_FILE);
    return json_decode($data, true) ?: [];
}

function saveUsers(array $users): void {
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function findUserByEmail(string $email): ?array {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            return $user;
        }
    }
    return null;
}

function registerUser(string $email, string $password): array {
    $users = getUsers();
    if (findUserByEmail($email)) {
        return ['success' => false, 'error' => 'Пользователь с таким email уже существует'];
    }
    
    $newUser = [
        'id' => uniqid('user_', true),
        'email' => trim($email),
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s'),
        'scores' => []
    ];
    
    $users[] = $newUser;
    saveUsers($users);
    return ['success' => true, 'user' => $newUser];
}

function loginUser(string $email, string $password): array {
    $user = findUserByEmail(trim($email));
    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'error' => 'Неверный email или пароль'];
    }
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    return ['success' => true, 'user' => $user];
}

function getCurrentUser(): ?array {
    if (!isset($_SESSION['user_id'])) return null;
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['id'] === $_SESSION['user_id']) return $user;
    }
    return null;
}

function requireAuth(): void {
    if (!getCurrentUser()) {
        header('Location: login.php');
        exit;
    }
}

function saveUserScores(string $userId, array $scores): void {
    $users = getUsers();
    foreach ($users as &$user) {
        if ($user['id'] === $userId) {
            $user['scores'] = $scores;
            break;
        }
    }
    saveUsers($users);
}

function getUserScores(string $userId): array {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['id'] === $userId) return $user['scores'] ?? [];
    }
    return [];
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}