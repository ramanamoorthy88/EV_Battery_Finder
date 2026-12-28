
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$city = trim($_GET['city'] ?? '');
$availability = $_GET['availability'] ?? '';

$sql = "SELECT * FROM charging_stations WHERE 1=1";
$params = [];
$types = "";

if ($city !== "") {
    $sql .= " AND city LIKE ?";
    $params[] = "%$city%";
    $types .= "s";
}

if (in_array($availability, ['Available', 'Unavailable'], true)) {
    $sql .= " AND availability = ?";
    $params[] = $availability;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Charging Stations</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .station-card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .available {
            color: green;
            font-weight: bold;
        }

        .unavailable {
            color: red;
            font-weight: bold;
        }

        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }

        .search-form input,
        .search-form select {
            padding: 10px;
        }
    </style>
</head>
<body>

<header>
    <h1>EV Battery Finder</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="search_battery.php">Search Batteries</a>
        <a href="compare_battery.php">Compare Batteries</a>
        <a href="search_station.php">Search Stations</a>
        <a href="profile.php">Profile</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2>Find Charging Stations</h2>

    <form method="GET" class="search-form">

        <input type="text" name="city"
               placeholder="Enter city"
               value="<?php echo htmlspecialchars($city); ?>">

        <select name="availability">
            <option value="">All Stations</option>

            <option value="Available"
                <?php echo $availability === 'Available' ? 'selected' : ''; ?>>
                Available
            </option>

            <option value="Unavailable"
                <?php echo $availability === 'Unavailable' ? 'selected' : ''; ?>>
                Unavailable
            </option>
        </select>

        <button type="submit">Search</button>

        <a href="search_station.php">Reset</a>

    </form>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($station = $result->fetch_assoc()): ?>

            <div class="station-card">

                <h3>
                    <?php echo htmlspecialchars($station['station_name']); ?>
                </h3>

                <p>
                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($station['location'] ?? ''); ?>
                </p>

                <p>
                    <strong>City:</strong>
                    <?php echo htmlspecialchars($station['city'] ?? ''); ?>
                </p>

                <p>
                    <strong>Connector Type:</strong>
                    <?php echo htmlspecialchars($station['connector_type'] ?? ''); ?>
                </p>

                <p>
                    <strong>Charging Speed:</strong>
                    <?php echo htmlspecialchars($station['charging_speed'] ?? ''); ?> kW
                </p>

                <p>
                    <strong>Price:</strong>
                    ₹<?php echo number_format((float)$station['price_per_kwh'], 2); ?> / kWh
                </p>

                <p>
                    <strong>Availability:</strong>

                    <span class="<?php echo $station['availability'] === 'Available' ? 'available' : 'unavailable'; ?>">
                        <?php echo htmlspecialchars($station['availability']); ?>
                    </span>
                </p>

                <?php if ($station['availability'] === 'Available'): ?>

    <a href="book_station.php?id=<?php echo (int)$station['id']; ?>"
       class="btn">
        Book Now
    </a>

<?php else: ?>

    <p>This station is currently unavailable.</p>

<?php endif; ?>


            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No charging stations found.</p>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$stmt->close();
?>
