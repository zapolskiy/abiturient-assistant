<?php
require_once 'config.php';
$action = $_POST['action'] ?? '';
if ($action === 'register') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Некорректный email';
        header('Location: register.php');
        exit;
    }
    if (strlen($password) < 6) {
        $_SESSION['error'] = 'Пароль должен содержать минимум 6 символов';
        header('Location: register.php');
        exit;
    }
    $result = registerUser($email, $password);
    if ($result['success']) {
        $_SESSION['user_id'] = $result['user']['id'];
        $_SESSION['user_email'] = $result['user']['email'];
        header('Location: dashboard.php');
    } else {
        $_SESSION['error'] = $result['error'];
        header('Location: register.php');
    }
    exit;
}
if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $result = loginUser($email, $password);
    if ($result['success']) {
        header('Location: dashboard.php');
    } else {
        $_SESSION['error'] = $result['error'];
        header('Location: login.php');
    }
    exit;
}
header('Location: index.php');
exit;
?>