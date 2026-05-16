<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

$id = $_GET['id'] ?? 0;
$pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);

header('Location: dashboard.php');
exit();
?>