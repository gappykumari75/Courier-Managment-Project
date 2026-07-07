<?php
session_start();
include 'db_config.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) > 0){
        $_SESSION['user'] = $email;
        header("Location: manage_couriers.php");
    } else {
        echo "<script>alert('Invalid Credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <nav class="navbar">
    <div class="logo">G_Courier<span>Express</span></div>
    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>

        <li><a href="index.php">Track Parcel</a></li>
        <li><a href="book_parcel.php">Book Now</a></li>
        <li><a href="login.php">Staff Login</a></li>
    </ul>
</nav>
<div class="main">
    <div class="container" style="width:300px;">
        <h2>Staff Login</h2>
        <form method="POST">
            <input type="text" name="email" placeholder="Email" required><br><br>
            <input type="password" name="pass" placeholder="Password" required><br><br>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
    </div>
</body>
</html>