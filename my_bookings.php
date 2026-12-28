
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT b.id, b.booking_date, b.status,
           s.station_name, s.location, s.city,
           s.connector_type, s.charging_speed
    FROM bookings b
    INNER JOIN charging_stations s
        ON b.station_id = s.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .booking-card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .status {
            font-weight: bold;
        }

        .Pending {
            color: orange;
        }

        .Confirmed {
            color: green;
        }

        .Cancelled {
            color: red;
        }
    </style>
</head>

<body>

<header>
    <h1>EV Battery Finder</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="search_station.php">Search Stations</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="profile.php">Profile</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>My Charging Station Bookings</h2>

<?php if (isset($_GET['success'])): ?>
    <p style="color:green;">Booking submitted successfully!</p>
<?php endif; ?>

<?php if (isset($_GET['cancelled'])): ?>
    <p style="color:green;">Booking cancelled successfully!</p>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Unable to cancel this booking.</p>
<?php endif; ?>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($booking = $result->fetch_assoc()): ?>

            <div class="booking-card">

                <h3>
                    <?php echo htmlspecialchars($booking['station_name']); ?>
                </h3>

                <p>
                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($booking['location']); ?>
                </p>

                <p>
                    <strong>City:</strong>
                    <?php echo htmlspecialchars($booking['city']); ?>
                </p>

                <p>
                    <strong>Connector:</strong>
                    <?php echo htmlspecialchars($booking['connector_type']); ?>
                </p>

                <p>
                    <strong>Charging Speed:</strong>
                    <?php echo htmlspecialchars($booking['charging_speed']); ?> kW
                </p>

                <p>
                    <strong>Booking Date:</strong>
                    <?php echo htmlspecialchars($booking['booking_date']); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status <?php echo htmlspecialchars($booking['status']); ?>">
                        <?php echo htmlspecialchars($booking['status']); ?>
                    </span>
                </p>
                <?php if ($booking['status'] === 'Pending'): ?>

    <form method="POST" action="cancel_booking.php">
        <input type="hidden" name="booking_id"
               value="<?php echo (int)$booking['id']; ?>">

        <button type="submit"
                onclick="return confirm('Are you sure you want to cancel this booking?');">
            Cancel Booking
        </button>
    </form>

<?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>You have no bookings yet.</p>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$stmt->close();
?>
