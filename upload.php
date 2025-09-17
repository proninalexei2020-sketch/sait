<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    http_response_code(403);
    exit('Доступ запрещен');
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    exit('Некорректный файл');
}

$upload_dir = '../uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($_FILES['image']['type'], $allowed_types)) {
    http_response_code(400);
    exit('Недопустимый тип файла');
}

// Генерируем уникальное имя файла
$filename = uniqid('img_') . '_' . preg_replace('/[^a-zA-Z0-9.-]/', '_', basename($_FILES['image']['name']));
$filepath = $upload_dir . $filename;

if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
    echo '/sait/uploads/' . $filename;
} else {
    http_response_code(500);
    exit('Ошибка при сохранении файла');
}