
<?php
require_once 'config/db.php';

$search = "";
$batteries = [];

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);

    $stmt = $conn->prepare(
        "SELECT * FROM batteries
         WHERE battery_name LIKE ?
         OR brand LIKE ?
         OR battery_type LIKE ?"
    );

    $keyword = "%" . $search . "%";
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();

    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM batteries ORDER BY id DESC");
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $batteries[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EV Battery Finder</title>
    <link rel="icon" type="images/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <div class="logo">EV Battery Finder</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Login</a>
        <a href="register.php" class="register">Register</a>
    </nav>
</header>

<section class="hero">
    <h1>Find the Perfect EV Battery</h1>

    <p>Explore, compare and discover the best electric vehicle batteries.</p>

    <form method="GET" action="index.php" class="search-box">
        <input
            type="text"
            name="search"
            placeholder="Search battery by name, brand or type"
            value="<?php echo htmlspecialchars($search); ?>"
        >
        <button type="submit">Search</button>
    </form>
</section>

<section class="battery-section">
    <h2>Available EV Batteries</h2>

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

                    <p><strong>Voltage:</strong>
                        <?php echo htmlspecialchars($battery['voltage'] ?? 'N/A'); ?> V
                    </p>

                    <p><strong>Range:</strong>
                        <?php echo htmlspecialchars($battery['range_km'] ?? 'N/A'); ?> km
                    </p>

                    <h3 class="price">
                        ₹<?php echo number_format((float)$battery['price']); ?>
                    </h3>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No batteries found.</p>

        <?php endif; ?>

    </div>
</section>

<footer>
    <p>© 2026 EV Battery Finder. All Rights Reserved.</p>
</footer>

</body>
</html>
