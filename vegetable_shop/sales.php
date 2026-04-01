<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Sales</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Sales Page</h2>

<form method="POST" class="form">
<input type="text" name="product" placeholder="Product Name" required>
<input type="number" name="quantity" placeholder="Quantity Sold" required>
<input type="number" name="amount" placeholder="Total Amount" required>
<button type="submit">Record Sale</button>
</form>

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $product = $_POST['product'];
    $qty = $_POST['quantity'];
    $amount = $_POST['amount'];

    $conn->query("INSERT INTO sales(product,quantity,amount) 
    VALUES('$product','$qty','$amount')");
}
?>

<h3>Sales Records</h3>

<table>
<tr>
<th>Product</th>
<th>Quantity</th>
<th>Amount</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM sales");
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['product']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>Ksh <?php echo $row['amount']; ?></td>
</tr>

<?php } ?>

</table>

</div>
</body>
</html>