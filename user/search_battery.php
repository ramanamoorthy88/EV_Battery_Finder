
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$search = "";
$batteries = [];

$sql = "
    SELECT
        b.*,
        COALESCE(AVG(f.rating), 0) AS average_rating,
        COUNT(f.id) AS total_reviews
    FROM batteries b
    LEFT JOIN battery_feedback f
        ON b.id = f.battery_id
    WHERE 1=1
";

$params = [];
$types = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);

    if ($search !== "") {
        $sql .= " AND (
            b.battery_name LIKE ?
            OR b.brand LIKE ?
            OR b.battery_type LIKE ?
        )";

        $keyword = "%" . $search . "%";

        $params[] = $keyword;
        $params[] = $keyword;
        $params[] = $keyword;

        $types .= "sss";
    }
}

$sql .= " GROUP BY b.id ORDER BY b.id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $batteries[] = $row;
}

$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Batteries</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <div class="logo">EV Battery Finder</div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="compare_battery.php">Compare</a>
        <a href="profile.php">Profile</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h1>Search EV Batteries</h1>
    <p>Find the right battery for your electric vehicle.</p>

    <form method="GET" class="search-box">
        <input type="text" name="search"
            placeholder="Enter battery name, brand or type"
            value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</section>

<section class="battery-section">

    <h2>Battery Results</h2>

    <div class="battery-container">

        <?php if (count($batteries) > 0): ?>

            <?php foreach ($batteries as $battery): ?>

                <div class="battery-card">

                    <h3>
                        <?php echo htmlspecialchars($battery['battery_name']); ?>
                    </h3>

                    <p><strong>Brand:</strong>
                        <?php echo htmlspecialchars($battery['brand'] ?? 'N/A'); ?>
                    </p>

                    <p><strong>Type:</strong>
                        <?php echo htmlspecialchars($battery['battery_type'] ?? 'N/A'); ?>
                    </p>

                    <p><strong>Capacity:</strong>
                        <?php echo htmlspecialchars($battery['capacity_kwh'] ?? 'N/A'); ?> kWh
                    </p>

                    <p><strong>Range:</strong>
                        <?php echo htmlspecialchars($battery['range_km'] ?? 'N/A'); ?> km
                    </p>

                    <h3 class="price">
                        ₹<?php echo number_format((float)$battery['price']); ?>
                    </h3>
                    <p>
    <strong>Customer Rating:</strong>

    <?php if ($battery['total_reviews'] > 0): ?>

        ⭐ <?php echo number_format(
            (float)$battery['average_rating'], 1
        ); ?>/5

        (<?php echo (int)$battery['total_reviews']; ?> reviews)

    <?php else: ?>

        No reviews yet

    <?php endif; ?>
</p>

                    <a href="battery_deatils.php?id=<?php echo (int)$battery['id']; ?>">
                        View Details
                    </a>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No batteries found.</p>

        <?php endif; ?>

    </div>

</section>

</body>
</html>
