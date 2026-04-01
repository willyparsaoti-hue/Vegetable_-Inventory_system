<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(120deg, #1abc9c, #2c3e50);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* LOGIN CARD */
.login-box {
    background: white;
    padding: 30px;
    border-radius: 12px;
    width: 320px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.8s ease;
}

.login-box h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* INPUTS */
.login-box input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* BUTTON */
.login-box button {
    width: 100%;
    padding: 12px;
    background: #1abc9c;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
}

.login-box button:hover {
    background: #16a085;
}

/* SHOW PASSWORD */
.show-pass {
    font-size: 12px;
    cursor: pointer;
    color: #555;
}

/* ERROR */
.error {
    color: red;
    text-align: center;
}

/* ANIMATION */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        
        <input type="password" name="password" id="password" placeholder="Password" required>
        
        <label class="show-pass">
            <input type="checkbox" onclick="togglePassword()"> Show Password
        </label>

        <button type="submit">Login</button>
    </form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if($user == "admin" && $pass == "1234") {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "<p class='error'>Invalid username or password</p>";
    }
}
?>

</div>

<script>
function togglePassword() {
    var x = document.getElementById("password");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</body>
</html>