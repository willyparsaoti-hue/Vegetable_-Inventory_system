<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vegetable Inventory System</title>
<link rel="stylesheet" href="style.css">

<style>
/* HERO SECTION */
.hero {
    height: 100vh;
    background: linear-gradient(rgba(81, 10, 175, 0.6), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1542838132-92c53300491e');
    background-size: cover;
    background-position: center;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

/* HERO CONTENT */
.hero-content h1 {
    font-size: 48px;
    margin-bottom: 10px;
}

.hero-content p {
    font-size: 18px;
    margin-bottom: 20px;
}

/* BUTTONS */
.btn {
    padding: 12px 25px;
    margin: 10px;
    border-radius: 30px;
    border: none;
    text-decoration: none;
    color: white;
    background: #1abc9c;
    transition: 0.3s;
}

.btn:hover {
    background: #16a085;
}

/* FEATURES */
.features {
    padding: 50px 20px;
    text-align: center;
}

.features h2 {
    margin-bottom: 30px;
}

.feature-box {
    display: inline-block;
    width: 250px;
    margin: 15px;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 20px;
    background: #2c3e50;
    color: white;
}
</style>

</head>
<body>

<!-- HERO SECTION -->
<div class="hero">
    <div class="hero-content">
        <h1>Vegetable Inventory </h1>
        <p>Mboga Halisi, mapato kwa wingi</p>

        <a href="login.php" class="btn">Login</a>
        <a href="register.php" class="btn">Get Started</a>
    </div>
</div>

<!-- FEATURES SECTION -->
<div class="features">
    <h2>System Features</h2>

    <div class="feature-box">
        <h3>Stock Management</h3>
        <p>Easily add and track vegetable stock in real time.</p>
    </div>

    <div class="feature-box">
        <h3>Sales Tracking</h3>
        <p>Record sales and monitor daily transactions.</p>
    </div>

    <div class="feature-box">
        <h3>Reports</h3>
        <p>Generate reports to analyze your business performance.</p>
    </div>

    <div class="feature-box">
        <h3>Alerts</h3>
        <p>Get notified when stock levels are low.</p>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 Vegetable Inventory System | Designed by Godwill Ndeti</p>
</div>

</body>
</html>