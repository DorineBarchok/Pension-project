<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit;
}

require_once "../config/db.php";

// Fetch pensioners into array (use actual columns full_name / id_number)
$pensioners_result = $conn->query("SELECT id, full_name FROM pensioners ORDER BY full_name ASC");
$pensioners = $pensioners_result ? $pensioners_result->fetch_all(MYSQLI_ASSOC) : [];

// Add payment
if (isset($_POST['add_payment'])) {
    $pensioner_id = intval($_POST['pensioner_id']);
    $amount = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'];

    if ($pensioner_id > 0 && $amount > 0 && $payment_date !== '') {
        $stmt = $conn->prepare("INSERT INTO payments (pensioner_id, amount, payment_date, status) VALUES (?,?,?, 'Pending')");
        if ($stmt) {
            $stmt->bind_param("ids", $pensioner_id, $amount, $payment_date);
            $stmt->execute();
            $stmt->close();
            $success = "Payment added.";
        } else {
            $error = "Error preparing statement: " . $conn->error;
        }
    } else {
        $error = "Please fill all fields with valid values.";
    }
}

// Fetch all payments
$allPayments = $conn->query("
    SELECT payments.*, pensioners.full_name 
    FROM payments 
    JOIN pensioners ON payments.pensioner_id = pensioners.id
    ORDER BY payments.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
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
        .container { max-width: 1000px; margin: 30px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-top:0; color:#333; }
        h3 { margin-bottom:10px; }
        form { margin-top:10px; }
        label { display:block; margin:8px 0 4px; color:#555; font-weight:bold; }
        select, input[type="number"], input[type="date"] { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; }
        button { margin-top:12px; padding:12px; background:#4CAF50; color:#fff; border:none; border-radius:6px; cursor:pointer; }
        button:hover { background:#43a047; }
        table { width:100%; border-collapse: collapse; margin-top:15px; }
        th, td { padding:12px; text-align:left; border-bottom:1px solid #eee; }
        th { background:#fafafa; }
        tr:hover { background:#f9fcff; }
        .status { padding:6px 10px; border-radius:12px; font-size:12px; font-weight:bold; }
        .status.Pending { background:#fff3cd; color:#856404; }
        .status.Paid { background:#e8f5e9; color:#2e7d32; }
        .msg { padding:12px; border-radius:6px; margin-bottom:15px; font-weight:bold; }
        .msg.success { background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; }
        .msg.error { background:#ffebee; color:#c62828; border:1px solid #ffcdd2; }
        .empty { text-align:center; padding:20px; color:#666; }
    </style>
</head>
<body>

    <header>
        <h1>Payment Management</h1>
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
        <h2>Payments</h2>
        <?php if(isset($success)) echo "<div class='msg success'>{$success}</div>"; ?>
        <?php if(isset($error)) echo "<div class='msg error'>{$error}</div>"; ?>
        <h3>Add Payment</h3>
        <form method="POST">
            <input type="hidden" name="add_payment" value="1">
            <label>Pensioner</label>
            <select name="pensioner_id" required>
                <?php if(count($pensioners) === 0): ?>
                    <option value="">No pensioners found</option>
                <?php else: ?>
                    <?php foreach ($pensioners as $p): ?>
                        <option value="<?php echo htmlspecialchars($p['id']); ?>">
                            <?php echo htmlspecialchars($p['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <label>Amount</label>
            <input type="number" step="0.01" min="0" name="amount" required>
            <label>Payment Date</label>
            <input type="date" name="payment_date" required>
            <button type="submit">Add Payment</button>
        </form>

        <h3 style="margin-top:25px;">All Payments</h3>
        <table>
            <tr>
                <th>Pensioner</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th>Mark Paid</th>
            </tr>
            <?php if($allPayments && $allPayments->num_rows > 0): ?>
                <?php while ($row = $allPayments->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['amount']); ?></td>
                    <td><?php echo htmlspecialchars($row['payment_date']); ?></td>
                    <td><span class="status <?php echo htmlspecialchars($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                    <td>
                        <?php if ($row['status'] == "Pending"): ?>
                            <a href="mark_paid.php?id=<?php echo $row['id']; ?>">Mark as Paid</a>
                        <?php else: ?>
                            ✔ Paid
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="empty">No payments found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

</body>
</html>
