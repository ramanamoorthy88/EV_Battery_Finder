
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$batteries = $conn->query("SELECT COUNT(*) AS total FROM batteries")->fetch_assoc()['total'];
$stations = $conn->query("SELECT COUNT(*) AS total FROM charging_stations")->fetch_assoc()['total'];
$bookings = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>EV Battery Finder - Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="add_battery.php">Add Battery</a>
        <a href="manage_battery.php">Manage Batteries</a>
        <a href="add_station.php">Add Station</a>
        <a href="manage_stations.php">Manage Stations</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_messages.php">Manage message</a>
        <a href="manage_bookings.php">Manage Bookings</a>
        <a href="manage_feedback.php">Manage Feedback</a>
        <a href="reports.php">Reports</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Welcome, Admin!</h2>
    <p>Manage your EV Battery Finder system here.</p>

    <div class="battery-container">
        <div class="battery-card">
            <h3>Total Users</h3>
            <h2><?php echo $users; ?></h2>
        </div>

        <div class="battery-card">
            <h3>Total Batteries</h3>
            <h2><?php echo $batteries; ?></h2>
        </div>

        <div class="battery-card">
            <h3>Charging Stations</h3>
            <h2><?php echo $stations; ?></h2>
        </div>

        <div class="battery-card">
            <h3>Total Bookings</h3>
            <h2><?php echo $bookings; ?></h2>
        </div>
        
    </div>
</div>

</body>
</html>
