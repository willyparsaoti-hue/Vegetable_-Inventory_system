<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Stock</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Stock Management</h2>

<a href="add_stock.php" class="btn">+ Add Product</a>

<table>
<tr>
<th>Name</th>
<th>Quantity</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM stock");
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>Ksh <?php echo $row['price']; ?></td>
<td>
<a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>
</body>
</html>