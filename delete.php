<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}
require_once '../includes/db.php';
if ($_GET['id']) {
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($post['image'] && file_exists('../uploads/' . basename($post['image']))) {
        unlink('../uploads/' . basename($post['image']));
    }
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header('Location: edit.php');
exit;