
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

function getCount($conn, $sql) {
    $result = $conn->query($sql);

    if (!$result) {
        die("Report query failed: " . $conn->error);
    }

    return (int)$result->fetch_assoc()['total'];
}

$total_users = getCount($conn,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'user'");

$total_batteries = getCount($conn,
    "SELECT COUNT(*) AS total FROM batteries");

$total_stations = getCount($conn,
    "SELECT COUNT(*) AS total FROM charging_stations");

$total_bookings = getCount($conn,
    "SELECT COUNT(*) AS total FROM bookings");

$confirmed = getCount($conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Confirmed'");

$pending = getCount($conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Pending'");

$cancelled = getCount($conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Cancelled'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Reports</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .report-card {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .report-card h3 {
            color: #333;
        }

        .report-card h2 {
            color: #16834a;
            font-size: 32px;
        }
    </style>
</head>

<body>

<header>
    <h1>EV Battery Finder - Admin Reports</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_battery.php">Manage Batteries</a>
        <a href="manage_stations.php">Manage Stations</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_bookings.php">Manage Bookings</a>
        <a href="reports.php">Reports</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>System Reports</h2>

    <div class="report-grid">

        <div class="report-card">
            <h3>Total Users</h3>
            <h2><?php echo $total_users; ?></h2>
        </div>

        <div class="report-card">
            <h3>Total Batteries</h3>
            <h2><?php echo $total_batteries; ?></h2>
        </div>

        <div class="report-card">
            <h3>Total Charging Stations</h3>
            <h2><?php echo $total_stations; ?></h2>
        </div>

        <div class="report-card">
            <h3>Total Bookings</h3>
            <h2><?php echo $total_bookings; ?></h2>
        </div>

        <div class="report-card">
            <h3>Confirmed Bookings</h3>
            <h2><?php echo $confirmed; ?></h2>
        </div>

        <div class="report-card">
            <h3>Pending Bookings</h3>
            <h2><?php echo $pending; ?></h2>
        </div>

        <div class="report-card">
            <h3>Cancelled Bookings</h3>
            <h2><?php echo $cancelled; ?></h2>
        </div>

    </div>

</div>

</body>
</html>
