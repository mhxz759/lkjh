<?php

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    if (!$date) return '';
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d ? $d->format('d/m/Y') : $date;
}

function formatTime($time) {
    if (!$time) return '';
    return substr($time, 0, 5);
}

function formatPrice($price) {
    return 'R$ ' . number_format((float)$price, 2, ',', '.');
}

function dayName($num) {
    $days = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
    return $days[$num] ?? '';
}

function dayNameFull($num) {
    $days = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
    return $days[$num] ?? '';
}

function statusLabel($status) {
    $labels = [
        'pending' => ['label' => 'Pendente', 'class' => 'badge-pending'],
        'confirmed' => ['label' => 'Confirmado', 'class' => 'badge-confirmed'],
        'completed' => ['label' => 'Concluído', 'class' => 'badge-completed'],
        'cancelled' => ['label' => 'Cancelado', 'class' => 'badge-cancelled'],
    ];
    return $labels[$status] ?? ['label' => $status, 'class' => ''];
}

function generateTimeSlots($openTime, $closeTime, $slotDuration = 30) {
    $slots = [];
    $start = strtotime($openTime);
    $end = strtotime($closeTime);
    while ($start < $end) {
        $slots[] = date('H:i', $start);
        $start += $slotDuration * 60;
    }
    return $slots;
}

function getSettings() {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->query("SELECT * FROM settings LIMIT 1");
    return $stmt->fetch();
}

function url($path = '') {
    $base = '';
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $base = rtrim(dirname($script), '/');
    return $base . '/' . ltrim($path, '/');
}

function asset($path) {
    return url('assets/' . ltrim($path, '/'));
}

function publicUrl($path) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . url($path);
}

function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return trim(strip_tags((string)$input));
}

function uploadPhoto($file, $subfolder = 'barbers') {
    $uploadDir = __DIR__ . '/../../public/uploads/' . $subfolder . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed)) {
        return false;
    }
    $filename = uniqid() . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        return 'uploads/' . $subfolder . '/' . $filename;
    }
    return false;
}
