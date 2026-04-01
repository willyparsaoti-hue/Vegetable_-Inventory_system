<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    width: 220px;
    height: 100%;
    background: #2c3e50;
    padding-top: 20px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 15px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #1abc9c;
}

/* MAIN */
.main {
    margin-left: 220px;
    padding: 20px;
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* BUTTON */
.logout {
    background: red;
    color: white;
    padding: 10px 15px;
    border: none;
    text-decoration: none;
    border-radius: 5px;
}

/* TABLE */
table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

th {
    background: #1abc9c;
    color: white;
}
</style>

</head>
<body>

<div class="sidebar">
    <a href="#">Dashboard</a>
    <a href="stock.php">Stock</a>
    <a href="add_stock.php">Add Product</a>
    <a href="sales.php">Sales</a>
    <a href="reports.php">Reports</a>
</div>

<div class="main">

<div class="header">
    <h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- CARDS -->
<div class="cards">

<div class="card">
    <h3>Total Products</h3>
    <p>150</p>
</div>

<div class="card">
    <h3>Total Sales</h3>
    <p>Ksh 25,000</p>
</div>

<div class="card">
    <h3>Low Stock</h3>
    <p>5 Items</p>
</div>

<div class="card">
    <h3>Users</h3>
    <p>10</p>
</div>

</div>

<!-- SAMPLE TABLE -->
<h3>Recent Stock</h3>

<table>
<tr>
<th>Name</th>
<th>Quantity</th>
<th>Price</th>
</tr>

<tr>
<td>Tomatoes</td>
<td>50 kg</td>
<td>Ksh 100</td>
</tr>

<tr>
<td>Onions</td>
<td>30 kg</td>
<td>Ksh 80</td>
</tr>

</table>

</div>

</body>
</html>