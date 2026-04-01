<?php
include 'db.php';
$message = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(120deg, #2ecc71, #1abc9c);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* CARD */
.box {
    background: white;
    padding: 30px;
    border-radius: 12px;
    width: 350px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.8s ease;
}

.box h2 {
    text-align: center;
}

/* INPUT */
.box input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* BUTTON */
.box button {
    width: 100%;
    padding: 12px;
    background: #1abc9c;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
}

.box button:hover {
    background: #16a085;
}

/* MESSAGE */
.success {
    color: green;
    text-align: center;
}
.error {
    color: red;
    text-align: center;
}

/* ANIMATION */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-30px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>

</head>
<body>

<div class="box">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        
        <input type="password" name="password" id="password" placeholder="Password" required>
        
        <input type="password" name="confirm" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($password !== $confirm){
        echo "<p class='error'>Passwords do not match!</p>";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(username,email,password) 
                VALUES('$username','$email','$hashed')";

        if($conn->query($sql)){
            echo "<p class='success'>Registration successful!</p>";
        } else {
            echo "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }
}
?>

</div>

</body>
</html>