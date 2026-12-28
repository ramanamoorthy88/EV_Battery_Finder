
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM batteries ORDER BY id DESC");
$total_batteries = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - EV Battery Finder</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <div class="logo">EV Battery Finder</div>
    <nav>
        <a href="../index.php">Home</a>
        <a href="search_battery.php">Search Battery</a>
        <a href="compare_battery.php">Compare</a>
        <a href="search_station.php">Search station</a>
        <a href="station_map.php">Open Station Map</a>
        <a href="profile.php">My Profile</a>
        <a href="feedback.php">Feedback</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p>Find the perfect battery for your electric vehicle.</p>
</section>

<section class="battery-section">

    <h2>Your Dashboard</h2>

    <div class="battery-container">

        <div class="battery-card">
            <h3>Total Batteries</h3>
            <h1><?php echo $total_batteries; ?></h1>
            <a href="search_battery.php">Explore Batteries</a>
        </div>

        <div class="battery-card">
            <h3>Search Batteries</h3>
            <p>Find batteries by brand and capacity.</p>
            <a href="search_battery.php">Search Now</a>
        </div>

        <div class="battery-card">
            <h3>Compare Batteries</h3>
            <p>Compare different EV batteries.</p>
            <a href="compare_battery.php">Compare Now</a>
        </div>

    </div>

</section>

<footer>
    <p>© 2026 EV Battery Finder. All Rights Reserved.</p>
</footer>

</body>
</html>
