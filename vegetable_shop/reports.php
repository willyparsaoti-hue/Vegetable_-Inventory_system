<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Reports</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Reports Dashboard</h2>

<div class="cards">

<div class="card">
<h3>Total Products</h3>
<p>
<?php
$res = $conn->query("SELECT COUNT(*) as total FROM stock");
$row = $res->fetch_assoc();
echo $row['total'];
?>
</p>
</div>

<div class="card">
<h3>Total Sales</h3>
<p>
<?php
$res = $conn->query("SELECT SUM(amount) as total FROM sales");
$row = $res->fetch_assoc();
echo "Ksh " . $row['total'];
?>
</p>
</div>

<div class="card">
<h3>Transactions</h3>
<p>
<?php
$res = $conn->query("SELECT COUNT(*) as total FROM sales");
$row = $res->fetch_assoc();
echo $row['total'];
?>
</p>
</div>

</div>

</div>
</body>
</html>