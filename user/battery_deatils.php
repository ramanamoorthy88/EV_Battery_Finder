
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid battery ID.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM batteries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$battery = $result->fetch_assoc();

if (!$battery) {
    die("Battery not found.");
}
// Get average rating and total reviews
$rating_stmt = $conn->prepare("
    SELECT
        COALESCE(AVG(rating), 0) AS average_rating,
        COUNT(*) AS total_reviews
    FROM battery_feedback
    WHERE battery_id = ?
");

$rating_stmt->bind_param("i", $id);
$rating_stmt->execute();

$rating_result = $rating_stmt->get_result();
$rating_data = $rating_result->fetch_assoc();

$rating_stmt->close();

// Get customer reviews
$review_stmt = $conn->prepare("
    SELECT f.rating, f.comments, f.created_at, u.name
    FROM battery_feedback f
    INNER JOIN users u ON f.user_id = u.id
    WHERE f.battery_id = ?
    ORDER BY f.id DESC
");

$review_stmt->bind_param("i", $id);
$review_stmt->execute();

$reviews = $review_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battery Details - EV Battery Finder</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <div class="logo">EV Battery Finder</div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="search_battery.php">Search</a>
        <a href="compare_battery.php">Compare</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<section class="battery-section">

    <div class="battery-card">

        <h2><?php echo htmlspecialchars($battery['battery_name']); ?></h2>

        <p><strong>Brand:</strong>
            <?php echo htmlspecialchars($battery['brand'] ?? 'N/A'); ?>
        </p>

        <p><strong>Battery Type:</strong>
            <?php echo htmlspecialchars($battery['battery_type'] ?? 'N/A'); ?>
        </p>

        <p><strong>Capacity:</strong>
            <?php echo htmlspecialchars($battery['capacity_kwh'] ?? 'N/A'); ?> kWh
        </p>

        <p><strong>Voltage:</strong>
            <?php echo htmlspecialchars($battery['voltage'] ?? 'N/A'); ?> V
        </p>

        <p><strong>Driving Range:</strong>
            <?php echo htmlspecialchars($battery['range_km'] ?? 'N/A'); ?> km
        </p>

        <p><strong>Price:</strong>
            ₹<?php echo number_format((float)$battery['price']); ?>
        </p>

        <p><strong>Description:</strong>
            <?php echo nl2br(htmlspecialchars($battery['description'] ?? 'No description available')); ?>
        </p>

        <hr>

<h2>Customer Ratings</h2>

<h3>
    ⭐ <?php echo number_format(
        (float)$rating_data['average_rating'], 1
    ); ?>/5
</h3>

<p>
    Based on <?php echo (int)$rating_data['total_reviews']; ?> reviews
</p>
<h2>Customer Reviews</h2>

<?php if ($reviews->num_rows > 0): ?>

    <?php while ($review = $reviews->fetch_assoc()): ?>

        <div class="battery-card">

            <h3>
                <?php echo htmlspecialchars($review['name']); ?>
            </h3>

            <p>
                <strong>Rating:</strong>
                ⭐ <?php echo (int)$review['rating']; ?>/5
            </p>

            <p>
                <strong>Comment:</strong>
                <?php echo nl2br(
                    htmlspecialchars($review['comments'] ?? 'No comment')
                ); ?>
            </p>

            <p>
                <small>
                    <?php echo htmlspecialchars($review['created_at']); ?>
                </small>
            </p>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No customer reviews yet.</p>

<?php endif; ?>

        <br>

        <a href="search_battery.php">Back to Battery Search</a>

    </div>

</section>

</body>
</html>
