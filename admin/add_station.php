
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['station_name']);
    $location = trim($_POST['location']);
    $city = trim($_POST['city']);
    $connector = trim($_POST['connector_type']);
    $speed = $_POST['charging_speed'];
    $price = $_POST['price_per_kwh'];
    $availability = $_POST['availability'];

    $latitude = $_POST['latitude'] !== '' ? $_POST['latitude'] : null;
    $longitude = $_POST['longitude'] !== '' ? $_POST['longitude'] : null;

    if ($name === "") {
        $message = "Station name is required.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO charging_stations
            (station_name, location, city, connector_type,
             charging_speed, price_per_kwh, availability,
             latitude, longitude)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssddsdd",
            $name,
            $location,
            $city,
            $connector,
            $speed,
            $price,
            $availability,
            $latitude,
            $longitude
        );

        if ($stmt->execute()) {
            $message = "Charging station added successfully!";
        } else {
            $message = "Error adding charging station: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Charging Station</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>EV Battery Finder - Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_battery.php">Add Battery</a>
        <a href="manage_battery.php">Manage Batteries</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="add_station.php">Add Station</a>
        <a href="manage_stations.php">Manage Stations</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="form-container">
    <h2>Add Charging Station</h2>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Station Name</label>
        <input type="text" name="station_name" required>

        <label>Location</label>
        <input type="text" name="location">

        <label>City</label>
        <input type="text" name="city">

        <label>Connector Type</label>
        <select name="connector_type" required>
            <option value="">Select Connector</option>
            <option value="Type 1">Type 1</option>
            <option value="Type 2">Type 2</option>
            <option value="CCS">CCS</option>
            <option value="CHAdeMO">CHAdeMO</option>
            <option value="GB/T">GB/T</option>
        </select>

        <label>Charging Speed (kW)</label>
        <input type="number" step="0.01" name="charging_speed" required>

        <label>Price per kWh (₹)</label>
        <input type="number" step="0.01" name="price_per_kwh" required>

        <label>Availability</label>
        <select name="availability" required>
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
        </select>

        <label>Latitude</label>
        <input type="number" step="any" name="latitude" placeholder="Example: 13.0827">

        <label>Longitude</label>
        <input type="number" step="any" name="longitude" placeholder="Example: 80.2707">

        <button type="submit">Add Station</button>

    </form>
</div>

</body>
</html>
