<?php

define('APP_ROOT', dirname(__DIR__));

require_once APP_ROOT . '/src/config/database.php';
require_once APP_ROOT . '/src/config/session.php';
require_once APP_ROOT . '/src/helpers/functions.php';
require_once APP_ROOT . '/src/controllers/AuthController.php';
require_once APP_ROOT . '/src/controllers/AdminController.php';
require_once APP_ROOT . '/src/controllers/BarberController.php';
require_once APP_ROOT . '/src/controllers/ClientController.php';

startSession();

// Parse URL
$requestUri = $_SERVER['REQUEST_URI'];
// Strip query string
$path = parse_url($requestUri, PHP_URL_PATH);
// Strip base path (subdir support)
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($scriptDir && strpos($path, $scriptDir) === 0) {
    $path = substr($path, strlen($scriptDir));
}
$path = '/' . ltrim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];

// Route matching helper
function matchRoute($pattern, $path, &$params = []) {
    $pattern = preg_replace('#\{(\w+)\}#', '([^/]+)', $pattern);
    if (preg_match('#^' . $pattern . '/?$#', $path, $m)) {
        array_shift($m);
        $params = $m;
        return true;
    }
    return false;
}

$params = [];

// ============ CLIENT ROUTES ============
if ($path === '/' || $path === '') {
    (new ClientController())->home();
    exit;
}

if ($path === '/services' && $method === 'GET') {
    (new ClientController())->getServices();
    exit;
}

if ($path === '/slots' && $method === 'GET') {
    (new ClientController())->getAvailableSlots();
    exit;
}

if ($path === '/book' && $method === 'POST') {
    (new ClientController())->book();
    exit;
}

// ============ AUTH ROUTES ============
if ($path === '/login') {
    if ($method === 'POST') {
        (new AuthController())->login();
    } else {
        (new AuthController())->loginPage();
    }
    exit;
}

if ($path === '/logout') {
    (new AuthController())->logout();
    exit;
}

// ============ ADMIN ROUTES ============
if (matchRoute('/admin/dashboard', $path)) {
    (new AdminController())->dashboard();
    exit;
}

if (matchRoute('/admin/barbers', $path) && $method === 'GET') {
    (new AdminController())->barbers();
    exit;
}

if (matchRoute('/admin/barbers/create', $path) && $method === 'GET') {
    (new AdminController())->barberCreate();
    exit;
}

if (matchRoute('/admin/barbers', $path) && $method === 'POST') {
    (new AdminController())->barberStore();
    exit;
}

if (matchRoute('/admin/barbers/{id}/edit', $path, $params) && $method === 'GET') {
    (new AdminController())->barberEdit($params[0]);
    exit;
}

if (matchRoute('/admin/barbers/{id}/update', $path, $params) && $method === 'POST') {
    (new AdminController())->barberUpdate($params[0]);
    exit;
}

if (matchRoute('/admin/barbers/{id}/delete', $path, $params) && $method === 'POST') {
    (new AdminController())->barberDelete($params[0]);
    exit;
}

if (matchRoute('/admin/services', $path) && $method === 'GET') {
    (new AdminController())->services();
    exit;
}

if (matchRoute('/admin/services/create', $path) && $method === 'GET') {
    (new AdminController())->serviceCreate();
    exit;
}

if (matchRoute('/admin/services', $path) && $method === 'POST') {
    (new AdminController())->serviceStore();
    exit;
}

if (matchRoute('/admin/services/{id}/edit', $path, $params) && $method === 'GET') {
    (new AdminController())->serviceEdit($params[0]);
    exit;
}

if (matchRoute('/admin/services/{id}/update', $path, $params) && $method === 'POST') {
    (new AdminController())->serviceUpdate($params[0]);
    exit;
}

if (matchRoute('/admin/services/{id}/delete', $path, $params) && $method === 'POST') {
    (new AdminController())->serviceDelete($params[0]);
    exit;
}

if (matchRoute('/admin/appointments', $path) && $method === 'GET') {
    (new AdminController())->appointments();
    exit;
}

if (matchRoute('/admin/appointments/{id}/status', $path, $params) && $method === 'POST') {
    (new AdminController())->appointmentUpdateStatus($params[0]);
    exit;
}

if (matchRoute('/admin/settings', $path) && $method === 'GET') {
    (new AdminController())->settings();
    exit;
}

if (matchRoute('/admin/settings', $path) && $method === 'POST') {
    (new AdminController())->settingsUpdate();
    exit;
}

// Redirect /admin to /admin/dashboard
if ($path === '/admin' || $path === '/admin/') {
    redirect('/admin/dashboard');
    exit;
}

// ============ BARBER ROUTES ============
if (matchRoute('/barber/dashboard', $path)) {
    (new BarberController())->dashboard();
    exit;
}

if (matchRoute('/barber/appointments', $path) && $method === 'GET') {
    (new BarberController())->appointments();
    exit;
}

if (matchRoute('/barber/appointments/{id}/status', $path, $params) && $method === 'POST') {
    (new BarberController())->updateStatus($params[0]);
    exit;
}

if (matchRoute('/barber/services', $path) && $method === 'GET') {
    (new BarberController())->services();
    exit;
}

if (matchRoute('/barber/services', $path) && $method === 'POST') {
    (new BarberController())->servicesUpdate();
    exit;
}

if (matchRoute('/barber/profile', $path) && $method === 'GET') {
    (new BarberController())->profile();
    exit;
}

if (matchRoute('/barber/profile', $path) && $method === 'POST') {
    (new BarberController())->profileUpdate();
    exit;
}

if (matchRoute('/barber/notifications', $path) && $method === 'GET') {
    (new BarberController())->notifications();
    exit;
}

if (matchRoute('/barber/notifications/json', $path) && $method === 'GET') {
    (new BarberController())->getNotificationsJson();
    exit;
}

if ($path === '/barber' || $path === '/barber/') {
    redirect('/barber/dashboard');
    exit;
}

// ============ 404 ============
http_response_code(404);
echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>404</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>body{background:#0a0a0a;color:#fff;font-family:Inter,sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;flex-direction:column;gap:16px;text-align:center}
h1{font-family:"Playfair Display",serif;font-size:80px;color:#c9a84c;margin:0}
p{color:#707070}a{color:#c9a84c}</style></head><body>
<h1>404</h1><p>Página não encontrada</p><a href="' . url('') . '">← Voltar ao início</a></body></html>';
exit;
