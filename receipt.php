<?php
include 'db_config.php';

if(isset($_GET['id'])){
    $tid = $_GET['id'];
    $query = "SELECT * FROM couriers WHERE tracking_id='$tid'";
    $res = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($res) > 0){
        $data = mysqli_fetch_assoc($res);
    } else {
        die("Error: Tracking ID not found.");
    }
} else {
    die("Error: No ID provided.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Receipt - <?php echo $tid; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .receipt-container { max-width: 500px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-top: 8px solid #e74c3c; }
        .success-banner { background: #27ae60; color: white; padding: 15px; text-align: center; border-radius: 5px; margin-bottom: 20px; }
        .receipt-header { text-align: center; border-bottom: 2px dashed #ddd; padding-bottom: 15px; margin-bottom: 15px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .info-row span { font-weight: bold; color: #2c3e50; }
        .total-amount { font-size: 22px; color: #e74c3c; text-align: center; margin-top: 20px; }
        .actions { text-align: center; margin-top: 30px; }
        .btn-print { background: #2c3e50; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin: 5px; }
        .btn-home { background: #95a5a6; color: white; text-decoration: none; padding: 10px 25px; border-radius: 5px; display: inline-block; margin: 5px; }

        @media print {
            .actions, .success-banner, .navbar { display: none; }
            body { background: white; padding: 0; }
            .receipt-container { box-shadow: none; border: 1px solid #000; margin: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <!-- Success Message (Sirf booking ke baad dikhega) -->
        <?php if(isset($_GET['msg'])) { ?>
            <div class="success-banner">
                🎉 Your parcel has been booked successfully!
            </div>
        <?php } ?>

        <div class="receipt-header">
            <h2>Courier<span>Express</span></h2>
            <p>Official Booking Confirmation</p>
        </div>

        <div class="info-row"><span>Tracking ID:</span> <?php echo $data['tracking_id']; ?></div>
        <div class="info-row"><span>Date:</span> <?php echo date('d M, Y', strtotime($data['created_at'])); ?></div>
        <br>
        <div class="info-row"><span>Sender:</span> <?php echo $data['sender_name']; ?></div>
        <div class="info-row"><span>Receiver:</span> <?php echo $data['receiver_name']; ?></div>
        <div class="info-row"><span>Weight:</span> <?php echo $data['weight']; ?> KG</div>
        <div class="info-row"><span>Status:</span> <span style="color:#2980b9"><?php echo strtoupper($data['status']); ?></span></div>

        <div class="total-amount">
            Estimated Cost: ₹<?php echo $data['price']; ?>
        </div>

        <p style="text-align:center; font-size:12px; color:#777; margin-top:15px;">
            Please show this Tracking ID during pickup.
        </p>

        <div class="actions">
            <button class="btn-print" onclick="window.print()">Print Receipt</button>
            <a href="home.php" class="btn-home">Go to Home</a>
        </div>
    </div>

</body>
</html>