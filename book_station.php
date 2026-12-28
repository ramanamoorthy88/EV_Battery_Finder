
<?php
session_start();

require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid charging station ID.");
}

$station_id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM charging_stations WHERE id = ?"
);
$stmt->bind_param("i", $station_id);
$stmt->execute();

$result = $stmt->get_result();
$station = $result->fetch_assoc();

$stmt->close();

if (!$station) {
    die("Charging station not found.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $booking_date = $_POST['booking_date'] ?? '';

    if ($station['availability'] !== 'Available') {
        $message = "This station is currently unavailable.";
    } elseif (!$booking_date || $booking_date < date('Y-m-d')) {
        $message = "Please select today or a future date.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO bookings
            (user_id, station_id, booking_date, status)
            VALUES (?, ?, ?, 'Pending')"
        );

        $stmt->bind_param(
            "iis",
            $user_id,
            $station_id,
            $booking_date
        );

        if ($stmt->execute()) {
            header("Location: my_bookings.php?success=1");
            exit();
        } else {
            $message = "Booking failed: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Charging Station</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="form-container">

    <h2>Book Charging Station</h2>

    <h3><?php echo htmlspecialchars($station['station_name']); ?></h3>

    <p>
        Location:
        <?php echo htmlspecialchars($station['location']); ?>
    </p>

    <p>
        City:
        <?php echo htmlspecialchars($station['city']); ?>
    </p>

    <p>
        Connector:
        <?php echo htmlspecialchars($station['connector_type']); ?>
    </p>

    <p>
        Price per kWh:
        ₹<?php echo htmlspecialchars($station['price_per_kwh']); ?>
    </p>

    <?php if ($message !== '') { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Select Booking Date:</label>

        <input
            type="date"
            name="booking_date"
            min="<?php echo date('Y-m-d'); ?>"
            required
        >

        <button type="submit">Confirm Booking</button>

    </form>

    <p>
        <a href="search_station.php">Back to Charging Stations</a>
    </p>

</div>

</body>
</html>
