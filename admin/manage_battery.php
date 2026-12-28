
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM batteries ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Batteries</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #198754;
            color: white;
        }
        .action-link {
            margin-right: 10px;
            color: #198754;
            font-weight: bold;
        }
        .delete-link {
            color: red;
        }
    </style>
</head>
<body>

<header>
    <h1>EV Battery Finder - Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_battery.php">Add Battery</a>
        <a href="manage_battery.php">Manage Batteries</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Manage Batteries</h2>

    <a href="add_battery.php">+ Add New Battery</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Battery Name</th>
            <th>Brand</th>
            <th>Type</th>
            <th>Capacity</th>
            <th>Voltage</th>
            <th>Range</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['battery_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['brand'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['battery_type'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['capacity_kwh'] ?? ''); ?> kWh</td>
                    <td><?php echo htmlspecialchars($row['voltage'] ?? ''); ?> V</td>
                    <td><?php echo htmlspecialchars($row['range_km'] ?? ''); ?> km</td>
                    <td>₹<?php echo number_format((float)$row['price'], 2); ?></td>
                    <td>
                        <a class="action-link"
                           href="edit_battery.php?id=<?php echo (int)$row['id']; ?>">
                           Edit
                        </a>

                        <form method="POST" action="delete_battery.php" style="display:inline;" 
      onsubmit="return confirm('Are you sure you want to delete this battery?');">
    <input type="hidden" name="id"
           value="<?php echo (int)$row['id']; ?>">
    <button type="submit"style="color:red;">Delete</button>
</form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9">No batteries found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
