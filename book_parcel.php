<?php
include 'db_config.php';

if(isset($_POST['book_now'])){
    $sender = $_POST['s_name'];
    $s_addr = $_POST['s_addr'];
    $receiver = $_POST['r_name'];
    $r_addr = $_POST['r_addr'];
    $weight = $_POST['weight'];
    
    $tracking_id = "TRK" . rand(100000, 999999);
    $price_per_kg = 50; 
    $total_price = $weight * $price_per_kg;

    $sql = "INSERT INTO couriers (tracking_id, sender_name, sender_address, receiver_name, receiver_address, weight, price, status) 
            VALUES ('$tracking_id', '$sender', '$s_addr', '$receiver', '$r_addr', '$weight', '$total_price', 'dispatched')";

    if(mysqli_query($conn, $sql)){
        // Booking ke baad seedhe receipt page par bhej rahe hain
        header("Location: receipt.php?id=$tracking_id&msg=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Your Parcel - Courier Express</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="home.css">
    <style>
        .booking-form { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .booking-form input, .booking-form textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        .booking-form button { width: 100%; padding: 15px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">G_Courier<span>Express</span></div>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="book_parcel.php">Book Now</a></li>
            <li><a href="index.php">Track Parcel</a></li>
            <li><a href="login.php">Staff Login</a></li>
        </ul>
    </nav>

    <div class="booking-form">
        <h2 style="text-align:center; color:#2c3e50;">Send a Parcel</h2>
        <p style="text-align:center; color:#777; font-size:14px;">Fill details and get your Tracking ID instantly.</p>
        <form method="POST">
            <input type="text" name="s_name" placeholder="Your Name (Sender)" required>
            <textarea name="s_addr" placeholder="Your Full Address" rows="2" required></textarea>
            <hr>
            <input type="text" name="r_name" placeholder="Receiver's Name" required>
            <textarea name="r_addr" placeholder="Receiver's Delivery Address" rows="2" required></textarea>
            <input type="number" step="0.01" name="weight" placeholder="Estimated Weight (KG)" required>
            <button type="submit" name="book_now">Book & Pay on Delivery</button>
        </form>
    </div>

</body>
</html>