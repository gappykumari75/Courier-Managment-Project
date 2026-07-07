<?php
include 'db_config.php';

if(isset($_POST['submit'])){
    $sender = $_POST['s_name'];
    $s_addr = $_POST['s_addr'];
    $receiver = $_POST['r_name'];
    $r_addr = $_POST['r_addr'];
    $weight = $_POST['weight'];
    
    // Logic: Tracking ID generate karna aur Price calculate karna
    $tracking_id = "TRK" . rand(100000, 999999);
    $price_per_kg = 50; // Aap isse change kar sakte hain
    $total_price = $weight * $price_per_kg;

    $sql = "INSERT INTO couriers (tracking_id, sender_name, sender_address, receiver_name, receiver_address, weight, price, status) 
            VALUES ('$tracking_id', '$sender', '$s_addr', '$receiver', '$r_addr', '$weight', '$total_price', 'dispatched')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Courier Added! Tracking ID: $tracking_id');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Courier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="width: 400px;">
        <h2>Add New Parcel</h2>
        <form method="POST">
            <input type="text" name="s_name" placeholder="Sender Name" required><br><br>
            <textarea name="s_addr" placeholder="Sender Address" required></textarea><br><br>
            <input type="text" name="r_name" placeholder="Receiver Name" required><br><br>
            <textarea name="r_addr" placeholder="Receiver Address" required></textarea><br><br>
            <input type="number" step="0.01" name="weight" placeholder="Weight in KG" required><br><br>
            <button type="submit" name="submit">Dispatch Parcel</button>
        </form>
        <br>
        <a href="index.php">Go to Tracking Page</a>
    </div>
</body>
</html>