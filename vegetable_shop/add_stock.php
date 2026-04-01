<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $qty = $_POST['quantity'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO stock(name, quantity, price) VALUES('$name','$qty','$price')");
}
?>

<form method="POST">
<input type="text" name="name" placeholder="Vegetable Name" required>
<input type="number" name="quantity" placeholder="Quantity" required>
<input type="number" name="price" placeholder="Price" required>
<button>Add</button>
</form>