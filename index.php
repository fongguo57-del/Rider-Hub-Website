<?php
$db = new PDO('mysql:host=localhost;dbname=shop;charset=utf8mb4', 'root', '');
$bikes = $db->query('SELECT * FROM bikes');
?>
<!DOCTYPE html>
<html>
<head meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bike Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
            <h1>Bike Inventory</h1>
    </header>
    <main>
        <form id="bikeForm" action="add.php" method="post">
        <label>Model <input type="text" name="model" required></label>
        <label>Price <input type="number" name="price" required></label>
        <label>Quantity <input type="number" name="quantity" required></label>
        <button>Add Bike</button>
    </form>
    <p>Motorcycle In Stock</p>
   <table id="bikeTable">
    <tr>
        <th>Model</th>
        <th>Price (RM)</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>
    <?php foreach ($bikes as $bike): ?>
    <tr>
        <td><?= htmlspecialchars($bike['model']) ?></td>
        <td><?= $bike['price'] ?></td>
        <td>
            <form action="update.php" method="post">
               <input type="hidden" name="id" value="<?= $bike['id']?>">
               <input type="number" name="quantity" value="<?= $bike['quantity']?>">
                <button>Save</button>
            </form>
        </td>
        <td>
            <form action="delete.php" method="post">
                <input type="hidden" name="id" value="<?= $bike['id']?>">
                <button>Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
    </main>
</body>
</html>