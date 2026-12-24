<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new PDO('mysql:host=localhost;dbname=shop;charset=utf8mb4', 'root', '');

    $query = $db->prepare('DELETE FROM bikes WHERE id = ?');
    $query->execute([$_POST['id']]);
}

header('Location: index.php');
exit;