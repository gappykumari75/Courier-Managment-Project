<?php
include 'db_config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Parcel - Courier Express</title>
    
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .navbar { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; }
        .track-container { width: 90%; max-width: 700px; margin: 40px auto; text-align: center; }
        
        /* Search Box */
        .search-box { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(233, 142, 13, 0.1); margin-bottom: 30px; }
        input[type="text"] { width: 70%; padding: 12px; border: 1px solid #f28c07; border-radius: 5px; font-size: 16px; }
        .btn-track { background: #e74c3c; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }

        /* Status Bar Styling */
        .status-wrapper { margin: 30px 0; display: flex; justify-content: space-between; position: relative; }
        .status-wrapper::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 4px; background: #ddd; z-index: 1; }
        .status-step { z-index: 2; text-align: center; width: 25%; }
        .dot { width: 30px; height: 30px; background: #ddd; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: white; font-weight: bold; }
        .active-dot { background: #27ae60; box-shadow: 0 0 10px rgba(39, 174, 96, 0.5); }
        .active-text { color: #27ae60; font-weight: bold; }
        .step-label { font-size: 12px; color: #7f8c8d; }

        /* Result Card */
        .result-card { background: white; padding: 25px;border:3px solid organge; border-radius: 10px; box-shadow: 0 4px 20px rgba(234, 92, 10, 0.1); text-align: left; }
        .btn-print { background: #34495e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
    </style>
    
        <link rel="stylesheet" href="index.css">
        <link rel="stylesheet" href="home.css">
        <link rel="stylesheet" href="index.css">
</head>
<body>

<div class="navbar">
    <div style="font-weight: bold; font-size: 20px;">G_Courier<span>Express</span></div>
    <a href="home.php" style="color: white; text-decoration: none;">Home</a>
</div>

<div class="track-container">
    <div class="search-box">
        <form method="POST">
            <input type="text" name="tracking_id" placeholder="Enter Tracking ID (e.g. TRK12345)" required>
            <button type="submit" name="track" class="btn-track">Track Now</button>
        </form>
    </div>

    <?php
    if(isset($_POST['track'])) {
        $tid = mysqli_real_escape_string($conn, $_POST['tracking_id']);
        $sql = "SELECT * FROM couriers WHERE tracking_id = '$tid'";
        $res = mysqli_query($conn, $sql);

        if(mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            $current_status = strtolower($row['status']);
            
            // Status steps array
            $steps = ['dispatched', 'shipping', 'out for delivery', 'delivered'];
            ?>

            <div class="result-card">
                <h3 style="margin-top:0;">Tracking Status: <?php echo strtoupper($current_status); ?></h3>
                
                <!-- Dynamic Status Bar -->
                <div class="status-wrapper">
                    <?php 
                    $reached = true;
                    foreach($steps as $index => $step) {
                        $isActive = ($reached) ? 'active-dot' : '';
                        $textClass = ($reached) ? 'active-text' : '';
                        echo "<div class='status-step'>
                                <div class='dot $isActive'>".($index+1)."</div>
                                <div class='step-label $textClass'>".ucfirst($step)."</div>
                              </div>";
                        if($current_status == $step) $reached = false;
                    }
                    ?>
                </div>

                <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-top: 20px;">
                    <p><strong>Sender:</strong> <?php echo $row['sender_name']; ?></p>
                    <p><strong>Receiver:</strong> <?php echo $row['receiver_name']; ?></p>
                    <p><strong>Booking Date:</strong> <?php echo date('d-m-Y', strtotime($row['created_at'])); ?></p>
                </div>

                <div style="text-align: center;">
                    <a href="receipt.php?id=<?php echo $row['tracking_id']; ?>" target="_blank" class="btn-print">
                        📄 Print Booking Slip
                    </a>
                </div>
            </div>

            <?php
        } else {
            echo "<p style='color:red;'>Tracking ID not found!</p>";
        }
    }
    ?>
</div>

</body>
</html>