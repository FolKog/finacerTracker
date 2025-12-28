<?php
require_once __DIR__ . '/db.php';


function register_user($email, $password)
{
    global $pdo;

    // Валидация email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Неверный email.";
    }

    // Проверка сложности пароля (минимум 8 символов)
    if (strlen($password) < 8) {
        return "Пароль должен быть не менее 8 символов.";
    }

    // Хэширование пароля
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Проверка, существует ли email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return "Email уже зарегистрирован.";
    }

    // Вставка пользователя
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
    if ($stmt->execute([$email, $password_hash])) {
        return true;
    } else {
        return "Ошибка регистрации.";
    }
}

function login_user($email, $password)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        return true;
    } else {
        return "Неверный email или пароль.";
    }
}

function is_logged_in()
{
    session_start();
    return isset($_SESSION['user_id']);
}

function logout()
{
    session_start();
    session_destroy();
}

function get_current_user_id()
{
    return $_SESSION['user_id'] ?? null;
}
