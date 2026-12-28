
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Update booking status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $booking_id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    if ($booking_id && in_array($status, ['Confirmed', 'Cancelled'], true)) {

        $stmt = $conn->prepare("
            UPDATE bookings
            SET status = ?
            WHERE id = ? AND status = 'Pending'
        ");

        $stmt->bind_param("si", $status, $booking_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_bookings.php");
    exit();
}

// Get all bookings
$sql = "
    SELECT
        b.id,
        b.booking_date,
        b.status,
        u.name AS user_name,
        u.email,
        s.station_name,
        s.city,
        s.location
    FROM bookings b
    INNER JOIN users u ON b.user_id = u.id
    INNER JOIN charging_stations s ON b.station_id = s.id
    ORDER BY b.id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .booking-card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .Pending { color: orange; font-weight: bold; }
        .Confirmed { color: green; font-weight: bold; }
        .Cancelled { color: red; font-weight: bold; }

        .action-form {
            display: inline-block;
            margin: 5px;
        }
    </style>
</head>

<body>

<header>
    <h1>EV Battery Finder - Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_battery.php">Manage Batteries</a>
        <a href="manage_stations.php">Manage Stations</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_bookings.php">Manage Bookings</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>Manage User Bookings</h2>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($booking = $result->fetch_assoc()): ?>

            <div class="booking-card">

                <h3>Booking #<?php echo (int)$booking['id']; ?></h3>

                <p>
                    <strong>Customer:</strong>
                    <?php echo htmlspecialchars($booking['user_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($booking['email']); ?>
                </p>

                <p>
                    <strong>Station:</strong>
                    <?php echo htmlspecialchars($booking['station_name']); ?>
                </p>

                <p>
                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($booking['location']); ?>,
                    <?php echo htmlspecialchars($booking['city']); ?>
                </p>

                <p>
                    <strong>Booking Date:</strong>
                    <?php echo htmlspecialchars($booking['booking_date']); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="<?php echo htmlspecialchars($booking['status']); ?>">
                        <?php echo htmlspecialchars($booking['status']); ?>
                    </span>
                </p>

                <?php if ($booking['status'] === 'Pending'): ?>

                    <form method="POST" class="action-form">
                        <input type="hidden" name="booking_id"
                               value="<?php echo (int)$booking['id']; ?>">
                        <input type="hidden" name="status" value="Confirmed">
                        <button type="submit">Confirm Booking</button>
                    </form>

                    <form method="POST" class="action-form">
                        <input type="hidden" name="booking_id"
                               value="<?php echo (int)$booking['id']; ?>">
                        <input type="hidden" name="status" value="Cancelled">
                        <button type="submit"
                                onclick="return confirm('Cancel this booking?');">
                            Cancel Booking
                        </button>
                    </form>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No bookings found.</p>

    <?php endif; ?>

</div>

</body>
</html>
