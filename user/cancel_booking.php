
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: my_bookings.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);

if (!$booking_id || $booking_id <= 0) {
    header("Location: my_bookings.php?error=invalid");
    exit();
}

$stmt = $conn->prepare("
    UPDATE bookings
    SET status = 'Cancelled'
    WHERE id = ? AND user_id = ? AND status = 'Pending'
");

$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header("Location: my_bookings.php?cancelled=1");
} else {
    header("Location: my_bookings.php?error=cancel");
}

$stmt->close();
exit();
?>
