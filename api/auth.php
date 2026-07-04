<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

function handleRegister(array $input): void {
    $name = trim($input['name'] ?? '');
    $email = filter_var($input['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $input['password'] ?? '';

    if (empty($name) || empty($email) || strlen($password) < 6) {
        jsonError('اطلاعات ناقص است');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonError('فرمت ایمیل معتبر نیست');
    }

    $users = loadJson('users.json');

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            jsonError('این ایمیل قبلاً ثبت شده');
        }
    }

    $newUser = [
        'id'         => generateId(),
        'name'       => $name,
        'email'      => $email,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $users[] = $newUser;
    saveJson('users.json', $users);

    jsonResponse(['success' => true, 'message' => 'ثبت‌نام موفق']);
}

function handleLogin(array $input): void {
    $email    = filter_var($input['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $input['password'] ?? '';

    $users     = loadJson('users.json');
    $foundUser = null;

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            $foundUser = $user;
            break;
        }
    }

    if (!$foundUser || !password_verify($password, $foundUser['password'])) {
        jsonError('ایمیل یا رمز عبور اشتباه است', 401);
    }

    session_regenerate_id(true);
    $_SESSION['user_id']   = $foundUser['id'];
    $_SESSION['user_name'] = $foundUser['name'];

    jsonResponse([
        'success' => true,
        'user'    => [
            'id'   => $foundUser['id'],
            'name' => $foundUser['name'],
        ],
    ]);
}

function handleLogout(): void {
    $_SESSION = [];
    session_destroy();
    jsonResponse(['success' => true, 'message' => 'خروج موفق']);
}

function handleCheck(): void {
    if (isset($_SESSION['user_id'])) {
        jsonResponse([
            'loggedIn' => true,
            'user'     => [
                'id'   => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
            ],
        ]);
    }
    jsonResponse(['loggedIn' => false]);
}

// Route requests
if ($action === 'check') {
    handleCheck();
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    if ($action === 'register') {
        handleRegister($input);
    } elseif ($action === 'login') {
        handleLogin($input);
    } elseif ($action === 'logout') {
        handleLogout();
    }
}

jsonError('Invalid request', 400);
