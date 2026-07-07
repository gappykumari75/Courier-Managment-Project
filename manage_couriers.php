<?php
include 'db_config.php';
session_start();

// Security Check
if(!isset($_SESSION['user'])){ 
    header("Location: login.php"); 
    exit();
}

// --- STATUS UPDATE AUTHORITY LOGIC ---
if(isset($_POST['update_status'])) {
    $tid = mysqli_real_escape_string($conn, $_POST['tracking_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    
    $update_query = "UPDATE couriers SET status = '$new_status' WHERE tracking_id = '$tid'";
    mysqli_query($conn, $update_query);
    
    header("Location: manage_couriers.php?" . $_SERVER['QUERY_STRING']);
    exit();
}

// Filters logic
$f_date   = isset($_GET['f_date']) ? $_GET['f_date'] : '';
$f_status = isset($_GET['f_status']) ? $_GET['f_status'] : '';
$f_sender = isset($_GET['f_sender']) ? $_GET['f_sender'] : '';
$f_search = isset($_GET['f_search']) ? $_GET['f_search'] : '';

$where = " WHERE 1=1";
if(!empty($f_date)) { $where .= " AND DATE(created_at) = '$f_date'"; }
if(!empty($f_status)) { $where .= " AND status = '$f_status'"; }
if(!empty($f_sender)) { $where .= " AND sender_name LIKE '%".mysqli_real_escape_string($conn, $f_sender)."%'"; }
if(!empty($f_search)) { 
    $s = mysqli_real_escape_string($conn, $f_search);
    $where .= " AND (receiver_name LIKE '%$s%' OR tracking_id LIKE '%$s%')"; 
}

$query = "SELECT * FROM couriers $where ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$stats_q = mysqli_query($conn, "SELECT COUNT(*) as total, SUM(price) as revenue FROM couriers $where");
$stats = mysqli_fetch_assoc($stats_q);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Authority | Gappy Courier</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-grad: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --warning-grad: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            --out-grad: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --card-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; margin: 0; color: #333; }
        .header { background: var(--primary-grad); padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .brand { font-size: 1.6rem; font-weight: 700; color: white; text-decoration: none; }
        .signout { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-weight: 600; }
        .container { width: 92%; max-width: 1300px; margin: 2rem auto; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { padding: 1.5rem; border-radius: 20px; color: white; box-shadow: var(--card-shadow); transition: 0.3s; }
        .stat-card.total { background: var(--primary-grad); }
        .stat-card.revenue { background: var(--success-grad); }
        .stat-card.pending { background: var(--warning-grad); }
        .stat-card p { margin: 10px 0 0; font-size: 2rem; font-weight: 700; }

        /* Filter Panel */
        .filter-panel { 
            background: white; padding: 20px; border-radius: 20px; 
            box-shadow: var(--card-shadow); margin-bottom: 2rem;
            display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;
            border-top: 5px solid #667eea;
        }
        .input-group { flex: 1; min-width: 180px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 0.85rem; }
        .input-group input, .input-group select { width: 100%; padding: 10px; border-radius: 10px; border: 2px solid #eee; outline: none; }
        
        .btn-update { background: var(--primary-grad); color: white; border: none; padding: 12px 20px; border-radius: 10px; cursor: pointer; font-weight: 700; }
        .btn-clear { background: #e2e8f0; color: #4a5568; border: none; padding: 12px 20px; border-radius: 10px; cursor: pointer; font-weight: 700; text-decoration: none; text-align: center; font-size: 0.9rem; }

        /* Table Section */
        .table-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--card-shadow); }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 15px; text-align: left; color: #667eea; font-weight: 700; border-bottom: 2px solid #eee; background: #f8f9fa; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; }

        /* Status Authority Styling */
        .status-select { padding: 6px; border-radius: 8px; border: 2px solid #f0ecf9; font-size: 0.8rem; font-weight: 600; outline: none; }
        .btn-save-status { background: #764ba2; color: white; border: none; padding: 7px 12px; border-radius: 8px; cursor: pointer; font-size: 0.75rem; font-weight: 600; margin-left: 5px; }

        .badge { padding: 4px 10px; border-radius: 50px; font-size: 0.7rem; font-weight: 700; color: white; display: inline-block; margin-bottom: 5px; }
        .delivered { background: #2ecc71; }
        .dispatched { background: #e67e22; }
        .shipping { background: #3498db; }
        .out_for_delivery { background: var(--out-grad); }

        .tracking-box { color: #764ba2; font-weight: 700; background: #f0ecf9; padding: 5px 10px; border-radius: 8px; }
        .btn-print { color: #ff0844; font-weight: 700; text-decoration: none; border: 2px solid #ff0844; padding: 5px 10px; border-radius: 8px; font-size: 0.8rem; }
    </style>
</head>
<body>

<header class="header">
    <a href="manage_couriers.php" class="brand">G_Courier</a>
    <a href="logout.php" class="signout">Logout</a>
</header>

<div class="container">
    <!-- Stats Cards remains same -->
    <div class="stats-grid">
        <div class="stat-card total"><h3>Total Bookings</h3><p><?php echo $stats['total']; ?></p></div>
        <div class="stat-card revenue"><h3>Total Revenue</h3><p>₹<?php echo number_format($stats['revenue'] ?? 0, 2); ?></p></div>
        <div class="stat-card pending"><h3>Active</h3><p><?php 
            $active = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as a FROM couriers WHERE status != 'delivered'"));
            echo $active['a']; ?></p>
        </div>
    </div>

    <!-- Filter Panel with Reset Button -->
    <form method="GET" class="filter-panel">
        <div class="input-group"><label>📅 Date</label><input type="date" name="f_date" value="<?php echo $f_date; ?>"></div>
        <div class="input-group"><label>🔔 Status</label>
            <select name="f_status">
                <option value="">All Status</option>
                <option value="dispatched" <?php if($f_status=='dispatched') echo 'selected'; ?>>Dispatched</option>
                <option value="shipping" <?php if($f_status=='shipping') echo 'selected'; ?>>Shipping</option>
                <option value="out_for_delivery" <?php if($f_status=='out_for_delivery') echo 'selected'; ?>>Out for Delivery</option>
                <option value="delivered" <?php if($f_status=='delivered') echo 'selected'; ?>>Delivered</option>
            </select>
        </div>
        <div class="input-group"><label>👤 Sender</label><input type="text" name="f_sender" value="<?php echo $f_sender; ?>"></div>
        <div class="input-group"><label>🔍 Search ID</label><input type="text" name="f_search" value="<?php echo $f_search; ?>"></div>
        
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn-update">Apply Filter</button>
            <a href="manage_couriers.php" class="btn-clear">Clear Filter</a>
        </div>
    </form>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Sender</th>
                    <th>Receiver & Address</th>
                    <th>Weight</th>
                    <th>Status Authority</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><span class="tracking-box">#<?php echo $row['tracking_id']; ?></span></td>
                    <td><strong><?php echo $row['sender_name']; ?></strong></td>
                    <td>
                        <strong><?php echo $row['receiver_name']; ?></strong><br>
                        <small style="color:#666; font-style: italic;"><?php echo $row['receiver_address']; ?></small>
                    </td>
                    <td><span style="font-weight: 600; color: #555;"><?php echo $row['weight']; ?> kg</span></td>
                    <td>
                        <span class="badge <?php echo $row['status']; ?>">
                            <?php echo strtoupper(str_replace('_', ' ', $row['status'])); ?>
                        </span>
                        <form method="POST" style="margin-top: 5px;">
                            <input type="hidden" name="tracking_id" value="<?php echo $row['tracking_id']; ?>">
                            <select name="new_status" class="status-select">
                                <option value="dispatched" <?php if($row['status']=='dispatched') echo 'selected'; ?>>Dispatched</option>
                                <option value="shipping" <?php if($row['status']=='shipping') echo 'selected'; ?>>Shipping</option>
                                <option value="out_for_delivery" <?php if($row['status']=='out_for_delivery') echo 'selected'; ?>>Out for Delivery</option>
                                <option value="delivered" <?php if($row['status']=='delivered') echo 'selected'; ?>>Delivered</option>
                            </select>
                            <button type="submit" name="update_status" class="btn-save-status">Update</button>
                        </form>
                    </td>
                    <td><strong style="color: #2ecc71;">₹<?php echo $row['price']; ?></strong></td>
                    <td><a href="receipt.php?id=<?php echo $row['tracking_id']; ?>" target="_blank" class="btn-print">Print</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>