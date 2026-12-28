
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid battery ID.");
}

$id = (int)$_GET['id'];
$message = "";

$stmt = $conn->prepare("SELECT * FROM batteries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$battery = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$battery) {
    die("Battery not found.");
}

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

        $update = $conn->prepare(
            "UPDATE batteries SET
             battery_name = ?,
             brand = ?,
             battery_type = ?,
             connector_type = ?,
             capacity_kwh = ?,
             voltage = ?,
             range_km = ?,
             price = ?,
             description = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "ssssddddsi",
            $name,
            $brand,
            $type,
            $connector,
            $capacity,
            $voltage,
            $range,
            $price,
            $description,
            $id
        );

        if ($update->execute()) {

            $message = "Battery updated successfully!";

            $stmt = $conn->prepare(
                "SELECT * FROM batteries WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            $battery = $stmt->get_result()->fetch_assoc();
            $stmt->close();

        } else {
            $message = "Error updating battery: " . $update->error;
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Battery</title>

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

    <h2>Edit Battery</h2>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Battery Name</label>
        <input type="text"
               name="battery_name"
               value="<?php echo htmlspecialchars($battery['battery_name']); ?>"
               required>

        <label>Brand</label>
        <input type="text"
               name="brand"
               value="<?php echo htmlspecialchars($battery['brand'] ?? ''); ?>">

        <label>Battery Type</label>
        <input type="text"
               name="battery_type"
               value="<?php echo htmlspecialchars($battery['battery_type'] ?? ''); ?>">

        <label>Charging Connector Type</label>

        <select name="connector_type" required>
            <option value="">Select Connector</option>

            <?php
            $connectors = [
                'Type 1',
                'Type 2',
                'CCS',
                'CHAdeMO',
                'GB/T'
            ];

            foreach ($connectors as $option):
            ?>
                <option value="<?php echo htmlspecialchars($option); ?>"
                    <?php echo (($battery['connector_type'] ?? '') === $option) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($option); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Capacity (kWh)</label>
        <input type="number"
               step="0.01"
               name="capacity_kwh"
               value="<?php echo htmlspecialchars($battery['capacity_kwh'] ?? ''); ?>">

        <label>Voltage (V)</label>
        <input type="number"
               step="0.01"
               name="voltage"
               value="<?php echo htmlspecialchars($battery['voltage'] ?? ''); ?>">

        <label>Range (km)</label>
        <input type="number"
               step="0.01"
               name="range_km"
               value="<?php echo htmlspecialchars($battery['range_km'] ?? ''); ?>">

        <label>Price (₹)</label>
        <input type="number"
               step="0.01"
               name="price"
               value="<?php echo htmlspecialchars($battery['price'] ?? ''); ?>">

        <label>Description</label>

        <textarea name="description"><?php
            echo htmlspecialchars($battery['description'] ?? '');
        ?></textarea>

        <button type="submit">Update Battery</button>

    </form>

    <p>
        <a href="manage_battery.php">Back to Manage Batteries</a>
    </p>

</div>

</body>
</html>
