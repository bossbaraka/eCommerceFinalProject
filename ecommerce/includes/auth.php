<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}


function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
}


function requireLogin(string $redirect = null): void {
    if ($redirect === null) {
        $redirect = BASE_URL . '/customer/login.php';
    }

    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: $redirect");
        exit;
    }
}


function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}


function getCurrentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}


function getCurrentUser(): array {
    return [
        'user_id'   => $_SESSION['user_id']   ?? null,
        'full_name' => $_SESSION['full_name']  ?? null,
        'role'      => $_SESSION['role']       ?? null,
        'email'     => $_SESSION['email']      ?? null,
    ];
}