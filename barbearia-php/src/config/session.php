<?php

function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    startSession();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isBarber() {
    startSession();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'barber';
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/login');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('/login');
    }
}

function requireBarber() {
    if (!isLoggedIn()) {
        redirect('/login');
    }
}

function redirect($path) {
    $base = getBasePath();
    header('Location: ' . $base . $path);
    exit;
}

function getBasePath() {
    $script = $_SERVER['SCRIPT_NAME'];
    return rtrim(dirname($script), '/');
}

function flash($type, $message) {
    startSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    startSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function csrf() {
    startSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf() {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== csrf()) {
        http_response_code(403);
        die('Invalid CSRF token');
    }
}
