<?php
// get_stats.php
include_once "../config/db.php";

// Helper to safely fetch a count
function get_count($conn, $sql, $alias) {
    $res = $conn->query($sql);
    if ($res && ($row = $res->fetch_assoc())) {
        return (int)$row[$alias];
    }
    return 0;
}

// Totals (using existing tables)
$total_pensioners = get_count($conn, "SELECT COUNT(*) AS total FROM pensioners", "total");
$paid_today       = get_count($conn, "SELECT COUNT(*) AS total FROM payments WHERE status='Paid' AND DATE(payment_date)=CURDATE()", "total");
$pending_payments = get_count($conn, "SELECT COUNT(*) AS total FROM payments WHERE status='Pending'", "total");
$total_payments   = get_count($conn, "SELECT COUNT(*) AS total FROM payments", "total");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stats</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f7f8; margin:0; padding:0; }
        header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            background-color: #333;
            overflow: hidden;
        }
        nav ul li {
            float: left;
        }
        nav ul li a {
            display: block;
            color: white;
            padding: 14px 20px;
            text-decoration: none;
        }
        nav ul li a:hover {
            background-color: #111;
        }
        .container { padding: 30px; }
        .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); max-width:400px; margin:0 auto; }
        h2 { margin-top:0; text-align:center; }
        ul { list-style:none; padding:0; }
        li { padding:8px 0; border-bottom:1px solid #eee; }
        li:last-child { border-bottom:none; }
        .label { color:#555; }
        .value { float:right; font-weight:bold; }
    </style>
</head>
<body>
    <header>
        <h1>System Statistics</h1>
    </header>
    <nav>
        <ul>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="Add_Pensioner.php">Add Pensioner</a></li>
            <li><a href="Manage_Pensioners.php">Manage Pensioners</a></li>
            <li><a href="Payment.php">Payment</a></li>
            <li><a href="View_Pensioners.php">View Pensioners</a></li>
            <li><a href="get_stats.php">Stats</a></li>
            <li><a href="Logout.php">Logout</a></li>
        </ul>
    </nav>
    <div class="container">
        <div class="card">
            <h2>Current Stats</h2>
            <ul>
                <li><span class="label">Total Pensioners</span><span class="value"><?php echo $total_pensioners; ?></span></li>
                <li><span class="label">Paid Today</span><span class="value"><?php echo $paid_today; ?></span></li>
                <li><span class="label">Pending Payments</span><span class="value"><?php echo $pending_payments; ?></span></li>
                <li><span class="label">Total Payments</span><span class="value"><?php echo $total_payments; ?></span></li>
            </ul>
        </div>
    </div>
</body>
</html>