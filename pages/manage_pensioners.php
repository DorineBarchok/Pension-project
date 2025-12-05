<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: ../index.php"); exit(); }
require_once "../config/db.php";

$result = $conn->query("SELECT id, full_name, gender, age, id_number, phone, address, pension_amount FROM pensioners ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Pensioners</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f8; margin:0; padding:0; }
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
        table { width:100%; border-collapse: collapse; margin-top:15px; }
        th, td { padding:12px; text-align:left; border-bottom:1px solid #eee; }
        th { background:#fafafa; }
        tr:hover { background:#f9fcff; }
        .status { padding:6px 10px; border-radius:12px; font-size:12px; font-weight:bold; }
        .status.Pending { background:#fff3cd; color:#856404; }
        .status.Paid { background:#e8f5e9; color:#2e7d32; }
        .actions a { color:#007bff; text-decoration:none; margin-right:10px; }
        .actions a:hover { text-decoration:underline; }
        .empty { text-align:center; padding:20px; color:#666; }
    </style>
</head>
<body>
    <header>
        <h1>Manage Pensioners</h1>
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
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>ID Number</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Pension Amount</th>
                <th>Actions</th>
            </tr>
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                    <td><?php echo htmlspecialchars($row['age']); ?></td>
                    <td><?php echo htmlspecialchars($row['id_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo htmlspecialchars($row['pension_amount']); ?></td>
                    <td class="actions">
                        <a href="edit_pensioner.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete_pensioner.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this pensioner?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="empty">No pensioners found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>