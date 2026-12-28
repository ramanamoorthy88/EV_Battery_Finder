
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query(
    "SELECT * FROM charging_stations ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Charging Stations</title>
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
            color: #198754;
            font-weight: bold;
            margin-right: 10px;
        }

        .delete-button {
            background: red;
            color: white;
            border: none;
            padding: 7px 12px;
            cursor: pointer;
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
        <a href="add_station.php">Add Station</a>
        <a href="manage_stations.php">Manage Stations</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>Manage Charging Stations</h2>

    <p>
        <a href="add_station.php">+ Add New Charging Station</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Station Name</th>
            <th>Location</th>
            <th>City</th>
            <th>Connector</th>
            <th>Speed (kW)</th>
            <th>Price (₹/kWh)</th>
            <th>Availability</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo (int)$row['id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['station_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['location'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['city'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['connector_type'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['charging_speed'] ?? ''); ?>
                    </td>

                    <td>
                        <?php echo number_format((float)$row['price_per_kwh'], 2); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['availability']); ?>
                    </td>

                    <td>
                        <a class="action-link"
                           href="edit_station.php?id=<?php echo (int)$row['id']; ?>">
                            Edit
                        </a>

                        <form method="POST"
                              action="delete_station.php"
                              style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this station?');">

                            <input type="hidden" name="id"
                                   value="<?php echo (int)$row['id']; ?>">

                            <button type="submit" class="delete-button">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="9">No charging stations found.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>
