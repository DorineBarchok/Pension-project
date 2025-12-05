<?php
session_start();
require_once "../config/db.php"; // make sure path is correct

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: ../index.php");
    exit();
}

// Fetch dashboard stats with error handling
$total_result = $conn->query("SELECT COUNT(*) AS total FROM pensioners");
$total_pensioners = $total_result ? $total_result->fetch_assoc()['total'] : 0;

// Paid today - using payments table
$paid_result = $conn->query("SELECT COUNT(*) AS total FROM payments WHERE status='Paid' AND DATE(payment_date) = CURDATE()");
$paid_today = $paid_result ? $paid_result->fetch_assoc()['total'] : 0;

// Pending payments - using payments table
$pending_result = $conn->query("SELECT COUNT(*) AS total FROM payments WHERE status='Pending'");
$pending_payments = $pending_result ? $pending_result->fetch_assoc()['total'] : 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f8;
            margin: 0;
            padding: 0;
        }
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
        .container {
            padding: 20px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        .stat-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            flex: 1;
            margin: 10px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 2em;
            color: #4CAF50;
        }
        .stat-card p {
            margin: 5px 0 0;
            color: #555;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin'; ?>!</h1>
</header>

<nav>
    <ul>
        <li><a href="Dashboard.php">Dashboard</a></li>
        <li><a href="Add_Pensioner.php">Add Pensioner</a></li>
        <li><a href="Manage_Pensioners.php">Manage Pensioners</a></li>
        <li><a href="Payment.php">Payment</a></li>
        <li><a href="View_Pensioners.php">View Pensioners</a></li>
        <li><a href="get_stats.php">Get Stats</a></li>
        <li><a href="Logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Dashboard Overview</h2>
    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $total_pensioners; ?></h3>
            <p>Total Pensioners</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $paid_today; ?></h3>
            <p>Paid Today</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $pending_payments; ?></h3>
            <p>Pending Payments</p>
        </div>
    </div>
</div>

</body>
</html>