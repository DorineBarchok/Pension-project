<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit;
}

require_once "../config/db.php";

// Make sure ID is provided
if (!isset($_GET['id'])) {
    header("Location: manage_pensioners.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch pensioner data safely
$stmt = $conn->prepare("SELECT id, full_name, gender, age, id_number, phone, address, pension_amount FROM pensioners WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Pensioner not found.";
    exit;
}

$p = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pensioner</title>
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
        .container { max-width: 600px; margin: 30px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-top:0; color:#333; text-align:center; }
        label { display:block; margin:10px 0 6px; color:#555; font-weight:bold; }
        input, select { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; }
        button { margin-top:15px; width:100%; padding:12px; background:#4CAF50; color:#fff; border:none; border-radius:6px; cursor:pointer; }
        button:hover { background:#43a047; }
        .msg { padding:12px; border-radius:6px; margin-bottom:15px; font-weight:bold; text-align:center; }
        .msg.error { background:#ffebee; color:#c62828; border:1px solid #ffcdd2; }
    </style>
</head>
<body>

    <header>
        <h1>Edit Pensioner</h1>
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
        <h2>Edit Pensioner</h2>
        <form method="POST" action="">
            <label>Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($p['full_name']); ?>" required>

            <label>Gender</label>
            <select name="gender">
                <option value="Male" <?php if ($p['gender']=='Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if ($p['gender']=='Female') echo 'selected'; ?>>Female</option>
                <option value="Other" <?php if ($p['gender']=='Other') echo 'selected'; ?>>Other</option>
            </select>

            <label>National ID</label>
            <input type="text" name="id_number" value="<?php echo htmlspecialchars($p['id_number']); ?>" required>

            <label>Age</label>
            <input type="number" name="age" min="1" value="<?php echo htmlspecialchars($p['age']); ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($p['phone']); ?>" required>

            <label>Address</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($p['address']); ?>">

            <label>Pension Amount</label>
            <input type="number" step="0.01" min="0" name="pension_amount" value="<?php echo htmlspecialchars($p['pension_amount']); ?>">

            <button type="submit" name="update">Update Pensioner</button>
        </form>
    </div>

<?php
// Handle form submission
if (isset($_POST['update'])) {
    $full_name = trim($_POST['full_name']);
    $gender = trim($_POST['gender']);
    $id_number = trim($_POST['id_number']);
    $age = (int) $_POST['age'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $pension_amount = isset($_POST['pension_amount']) ? floatval($_POST['pension_amount']) : 0;

    if ($full_name === '' || $id_number === '' || $age <= 0 || $phone === '') {
        echo "<div class='msg error'>Please fill in all fields correctly.</div>";
    } else {
        $updateStmt = $conn->prepare("UPDATE pensioners SET full_name=?, gender=?, age=?, id_number=?, phone=?, address=?, pension_amount=? WHERE id=?");
        if ($updateStmt) {
            $updateStmt->bind_param("ssisssdi", $full_name, $gender, $age, $id_number, $phone, $address, $pension_amount, $id);
            if ($updateStmt->execute()) {
                header("Location: manage_pensioners.php?updated=1");
                exit;
            } else {
                echo "<div class='msg error'>Error updating record: " . $updateStmt->error . "</div>";
            }
            $updateStmt->close();
        } else {
            echo "<div class='msg error'>Error preparing update: " . $conn->error . "</div>";
        }
    }
}
?>

</body>
</html>
