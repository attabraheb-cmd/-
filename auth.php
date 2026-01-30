<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function loginAdmin(array $admin): void
{
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
}

function logoutAdmin(): void
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }
    session_destroy();
}

function requireAdmin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: admin_login.php');
        exit;
    }
}

function loginUser(array $user): void
{
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
}

function logoutUser(): void
{
    unset($_SESSION['user_id'], $_SESSION['user_name']);
}

function requireUser(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: user_login.php');
        exit;
    }
}

function isUserLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function currentUserName(): ?string
{
    return $_SESSION['user_name'] ?? null;
}
