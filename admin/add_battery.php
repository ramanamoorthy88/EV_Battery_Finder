
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['battery_name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $type = trim($_POST['battery_type'] ?? '');
    $connector = trim($_POST['connector_type'] ?? '');

    $capacity = (float)($_POST['capacity_kwh'] ?? 0);
    $voltage = (float)($_POST['voltage'] ?? 0);
    $range = (float)($_POST['range_km'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);

    $description = trim($_POST['description'] ?? '');

    if ($name === "") {
        $message = "Battery name is required.";
    } elseif ($connector === "") {
        $message = "Please select a connector type.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO batteries
            (battery_name, brand, battery_type, connector_type,
             capacity_kwh, voltage, range_km, price, description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssdddds",
            $name,
            $brand,
            $type,
            $connector,
            $capacity,
            $voltage,
            $range,
            $price,
            $description
        );

        if ($stmt->execute()) {
            $message = "Battery added successfully!";
        } else {
            $message = "Error adding battery: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Battery</title>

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
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="form-container">

    <h2>Add New Battery</h2>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Battery Name</label>
        <input type="text" name="battery_name" required>

        <label>Brand</label>
        <input type="text" name="brand">

        <label>Battery Type</label>
        <input type="text" name="battery_type">

        <label>Charging Connector Type</label>

        <select name="connector_type" required>
            <option value="">Select Connector</option>
            <option value="Type 1">Type 1</option>
            <option value="Type 2">Type 2</option>
            <option value="CCS">CCS</option>
            <option value="CHAdeMO">CHAdeMO</option>
            <option value="GB/T">GB/T</option>
        </select>

        <label>Capacity (kWh)</label>
        <input type="number" step="0.01" name="capacity_kwh">

        <label>Voltage (V)</label>
        <input type="number" step="0.01" name="voltage">

        <label>Range (km)</label>
        <input type="number" step="0.01" name="range_km">

        <label>Price (₹)</label>
        <input type="number" step="0.01" name="price">

        <label>Description</label>
        <textarea name="description"></textarea>

        <button type="submit">Add Battery</button>

    </form>

</div>

</body>
</html>
