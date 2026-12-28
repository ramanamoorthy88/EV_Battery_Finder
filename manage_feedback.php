
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$sql = "
    SELECT
        f.id,
        f.rating,
        f.comments,
        f.created_at,
        u.name AS user_name,
        u.email,
        b.battery_name,
        b.brand
    FROM battery_feedback f
    INNER JOIN users u ON f.user_id = u.id
    INNER JOIN batteries b ON f.battery_id = b.id
    ORDER BY f.id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to load feedback: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Feedback</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .feedback-card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .rating {
            color: #e6a700;
            font-weight: bold;
            font-size: 20px;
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
        <a href="reports.php">Reports</a>
        <a href="manage_feedback.php">Feedback</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>User Battery Feedback</h2>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($feedback = $result->fetch_assoc()): ?>

            <div class="feedback-card">

                <h3>
                    <?php echo htmlspecialchars($feedback['battery_name']); ?>
                    (<?php echo htmlspecialchars($feedback['brand']); ?>)
                </h3>

                <p>
                    <strong>User:</strong>
                    <?php echo htmlspecialchars($feedback['user_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($feedback['email']); ?>
                </p>

                <p>
                    <strong>Rating:</strong>
                    <span class="rating">
                        <?php echo (int)$feedback['rating']; ?>/5
                    </span>
                </p>

                <p>
                    <strong>Comments:</strong>
                    <?php echo nl2br(htmlspecialchars($feedback['comments'] ?? '')); ?>
                </p>

                <p>
                    <strong>Date:</strong>
                    <?php echo htmlspecialchars($feedback['created_at']); ?>
                </p>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No feedback has been submitted yet.</p>

    <?php endif; ?>

</div>

</body>
</html>
