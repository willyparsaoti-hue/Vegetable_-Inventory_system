<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Alerts</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Low Stock Alerts</h2>

<table>
<tr>
<th>Product</th>
<th>Quantity</th>
<th>Status</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM stock");
while($row = $result->fetch_assoc()){

$status = ($row['quantity'] < 10) ? "LOW STOCK" : "OK";
$color = ($row['quantity'] < 10) ? "red" : "green";
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td style="color:<?php echo $color; ?>">
<?php echo $status; ?>
</td>
</tr>

<?php } ?>

</table>

</div>
</body>
</html>