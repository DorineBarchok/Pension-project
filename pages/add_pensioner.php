<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../index.php"); exit(); }
require_once "../config/db.php";

// Initialize defaults to avoid undefined index notices
$full_name = $id_number = $phone = $gender = $address = "";
$age = 0;
$pension_amount = 0.0;

if (isset($_POST['add'])) {
    // Trim inputs
    $full_name = trim($_POST['full_name'] ?? '');
    $id_number = trim($_POST['id_number'] ?? '');
    $age = isset($_POST['age']) ? (int) $_POST['age'] : 0;
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $pension_amount = isset($_POST['pension_amount']) ? floatval($_POST['pension_amount']) : 0;

    // Basic validation
    if ($full_name === '' || $id_number === '' || $age <= 0 || $phone === '') {
        $error = "Please fill in all required fields with valid values.";
    } else {
        // Match existing table columns: id, full_name, gender, age, id_number, phone, address, pension_amount
        $stmt = $conn->prepare("INSERT INTO pensioners (full_name, gender, age, id_number, phone, address, pension_amount) VALUES (?,?,?,?,?,?,?)");
        if ($stmt === false) {
            $error = "Error preparing statement: " . $conn->error;
        } else {
            $stmt->bind_param("ssisssd", $full_name, $gender, $age, $id_number, $phone, $address, $pension_amount);
            if ($stmt->execute()) {
                $success = "Pensioner added successfully!";
            } else {
                $error = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Pensioner</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f8;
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
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }
        .form-group { margin-bottom: 15px; }
        label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: true;
        }
        button:hover {
            background: #43a047;
        }
        .msg {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }
        .msg.success { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .msg.error { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
    </style>
</head>
<body>
    <header>
        <h1>Add New Pensioner</h1>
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
        <h2>Add New Pensioner</h2>
        <?php if(isset($success)) echo "<div class='msg success'>{$success}</div>"; ?>
        <?php if(isset($error)) echo "<div class='msg error'>{$error}</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>National ID</label>
                <input type="text" name="id_number" required>
            </div>
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" min="1" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address">
            </div>
            <div class="form-group">
                <label>Pension Amount</label>
                <input type="number" step="0.01" min="0" name="pension_amount">
            </div>
            <button type="submit" name="add">Add Pensioner</button>
        </form>
    </div>
</body>
</html>