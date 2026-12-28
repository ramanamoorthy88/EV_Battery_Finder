
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

$batteries = $conn->query(
    "SELECT id, battery_name, brand FROM batteries ORDER BY battery_name"
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $battery_id = filter_input(INPUT_POST, 'battery_id', FILTER_VALIDATE_INT);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $comments = trim($_POST['comments'] ?? '');

    if (!$battery_id || !$rating || $rating < 1 || $rating > 5) {
        $message = "Please select a battery and rating from 1 to 5.";
    } else {

        $check = $conn->prepare("SELECT id FROM batteries WHERE id = ?");
        $check->bind_param("i", $battery_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$exists) {
            $message = "Selected battery does not exist.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO battery_feedback
                (user_id, battery_id, rating, comments)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "iiis",
                $user_id,
                $battery_id,
                $rating,
                $comments
            );

            if ($stmt->execute()) {
                $message = "Thank you! Your feedback was submitted.";
            } else {
                $message = "Unable to submit feedback.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Battery Feedback</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>EV Battery Finder</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="search_battery.php">Search Batteries</a>
        <a href="search_station.php">Charging Stations</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="feedback.php">Feedback</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <div class="form-container">

        <h2>Submit Battery Feedback</h2>

        <?php if ($message !== ''): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>Select Battery:</label>

            <select name="battery_id" required>
                <option value="">Choose Battery</option>

                <?php while ($battery = $batteries->fetch_assoc()): ?>
                    <option value="<?php echo (int)$battery['id']; ?>">
                        <?php echo htmlspecialchars(
                            $battery['battery_name'] . ' - ' . $battery['brand']
                        ); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Rating:</label>

            <select name="rating" required>
                <option value="">Select Rating</option>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very Good</option>
                <option value="3">3 - Good</option>
                <option value="2">2 - Fair</option>
                <option value="1">1 - Poor</option>
            </select>

            <label>Comments:</label>

            <textarea name="comments"
                      rows="5"
                      placeholder="Write your feedback..."></textarea>

            <button type="submit">Submit Feedback</button>

        </form>

    </div>
</div>

</body>
</html>
