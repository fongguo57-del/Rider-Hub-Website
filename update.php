<?php
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new PDO('mysql:host=localhost;dbname=shop;charset=utf8mb4', 'root', '');

    $query = $db->prepare('UPDATE bikes SET quantity = ? WHERE id = ?');
    $query->execute([$_POST['quantity'], $_POST['id']]);
}
header('Location: index.php');
exit;