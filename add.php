<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new PDO('mysql:host=localhost;dbname=shop;charset=utf8mb4', 'root', '');

    $query = $db->prepare('INSERT INTO bikes (model, price, quantity) VALUES (?, ?, ?)');
    $query->execute([$_POST['model'], $_POST['price'], $_POST['quantity']]);
}

header('Location: index.php');
exit;