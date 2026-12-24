<?php
$db = new PDO('mysql:host=localhost;dbname=shop;charset=utf8mb4', 'root', '');
$bikes = $db->query('SELECT * FROM bikes');

echo '<h1>Bikes from Database</h1>';

foreach ($bikes as $bike) {
    $model = htmlspecialchars($bike['model']);
    echo "<p>$model: RM {$bike['price']}, quantity {$bike['quantity']}</p>";
}