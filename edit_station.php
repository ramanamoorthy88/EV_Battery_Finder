
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid station ID.");
}

$id = (int)$_GET['id'];
$message = "";

$stmt = $conn->prepare("SELECT * FROM charging_stations WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$station = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$station) {
    die("Charging station not found.");
}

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
    } elseif (!in_array($availability, ['Available', 'Unavailable'], true)) {
        $message = "Invalid availability value.";
    } elseif (
        ($latitude !== null && !is_numeric($latitude)) ||
        ($longitude !== null && !is_numeric($longitude)) ||
        (($latitude === null) !== ($longitude === null)) ||
        ($latitude !== null && ($latitude < -90 || $latitude > 90)) ||
        ($longitude !== null && ($longitude < -180 || $longitude > 180))
    ) {
        $message = "Enter valid latitude and longitude, or leave both empty.";
    } else {

        $update = $conn->prepare(
            "UPDATE charging_stations SET
             station_name = ?, location = ?, city = ?,
             connector_type = ?, charging_speed = ?,
             price_per_kwh = ?, availability = ?,
             latitude = ?, longitude = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "ssssddsddi",
            $name, $location, $city, $connector,
            $speed, $price, $availability,
            $latitude, $longitude, $id
        );

        if ($update->execute()) {
            $message = "Charging station updated successfully!";

            $stmt = $conn->prepare("SELECT * FROM charging_stations WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $station = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        } else {
            $message = "Error updating station: " . $update->error;
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Charging Station</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>EV Battery Finder - Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_station.php">Add Station</a>
        <a href="manage_stations.php">Manage Stations</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="form-container">

    <h2>Edit Charging Station</h2>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Station Name</label>
        <input type="text" name="station_name"
            value="<?php echo htmlspecialchars($station['station_name']); ?>" required>

        <label>Location</label>
        <input type="text" name="location"
            value="<?php echo htmlspecialchars($station['location'] ?? ''); ?>">

        <label>City</label>
        <input type="text" name="city"
            value="<?php echo htmlspecialchars($station['city'] ?? ''); ?>">

        <label>Connector Type</label>
        <select name="connector_type" required>
            <option value="">Select Connector</option>
            <?php
            $connectors = ['Type 1', 'Type 2', 'CCS', 'CHAdeMO', 'GB/T'];
            foreach ($connectors as $type):
            ?>
                <option value="<?php echo htmlspecialchars($type); ?>"
                    <?php echo ($station['connector_type'] ?? '') === $type ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($type); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Charging Speed (kW)</label>
        <input type="number" step="0.01" name="charging_speed"
            value="<?php echo htmlspecialchars($station['charging_speed'] ?? ''); ?>" required>

        <label>Price per kWh (₹)</label>
        <input type="number" step="0.01" name="price_per_kwh"
            value="<?php echo htmlspecialchars($station['price_per_kwh'] ?? ''); ?>" required>

        <label>Availability</label>
        <select name="availability" required>
            <option value="Available"
                <?php echo $station['availability'] === 'Available' ? 'selected' : ''; ?>>
                Available
            </option>
            <option value="Unavailable"
                <?php echo $station['availability'] === 'Unavailable' ? 'selected' : ''; ?>>
                Unavailable
            </option>
        </select>

        <label>Latitude</label>
        <input type="number" step="any" name="latitude"
            value="<?php echo htmlspecialchars($station['latitude'] ?? ''); ?>"
            placeholder="Example: 13.0827">

        <label>Longitude</label>
        <input type="number" step="any" name="longitude"
            value="<?php echo htmlspecialchars($station['longitude'] ?? ''); ?>"
            placeholder="Example: 80.2707">

        <button type="submit">Update Station</button>

    </form>

    <p><a href="manage_stations.php">Back to Manage Stations</a></p>

</div>

</body>
</html>
