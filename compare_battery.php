
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("SELECT * FROM batteries ORDER BY battery_name");

$batteries = [];

while ($row = $result->fetch_assoc()) {
    $batteries[] = $row;
}

$first = null;
$second = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id1 = filter_input(INPUT_POST, 'battery1', FILTER_VALIDATE_INT);
    $id2 = filter_input(INPUT_POST, 'battery2', FILTER_VALIDATE_INT);

    if (!$id1 || !$id2 || $id1 == $id2) {
        $message = "Please select two different batteries.";
    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM batteries WHERE id IN (?, ?)"
        );

        $stmt->bind_param("ii", $id1, $id2);
        $stmt->execute();

        $compareResult = $stmt->get_result();

        while ($row = $compareResult->fetch_assoc()) {
            if ($row['id'] == $id1) {
                $first = $row;
            } elseif ($row['id'] == $id2) {
                $second = $row;
            }
        }

        if (!$first || !$second) {
            $message = "Selected battery not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compare Batteries</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    @media print {
        header,
        form,
        button,
        .no-print {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .battery-section {
            width: 100%;
            margin: 0;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 12px;
            text-align: left;
        }

        h2 {
            text-align: center;
        }
    }
</style>
</head>
<body>

<header>
    <div class="logo">EV Battery Finder</div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="search_battery.php">Search</a>
        <a href="profile.php">Profile</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<section class="battery-section">

    <h2>Compare EV Batteries</h2>

    <?php if (!empty($message)): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST" class="form-container">

        <label>Select First Battery</label>

        <select name="battery1" required>
            <option value="">Choose Battery</option>

            <?php foreach ($batteries as $battery): ?>
                <option value="<?php echo (int)$battery['id']; ?>">
                    <?php echo htmlspecialchars($battery['battery_name']); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Select Second Battery</label>

        <select name="battery2" required>
            <option value="">Choose Battery</option>

            <?php foreach ($batteries as $battery): ?>
                <option value="<?php echo (int)$battery['id']; ?>">
                    <?php echo htmlspecialchars($battery['battery_name']); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit">Compare Now</button>

    </form>

    <?php if ($first && $second): ?>

        <h2>Comparison Results</h2>

        <table border="1" cellpadding="12" cellspacing="0"
               style="width:100%; background:white; border-collapse:collapse;">

            <tr>
                <th>Feature</th>
                <th><?php echo htmlspecialchars($first['battery_name']); ?></th>
                <th><?php echo htmlspecialchars($second['battery_name']); ?></th>
            </tr>

            <tr>
                <td>Brand</td>
                <td><?php echo htmlspecialchars($first['brand'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($second['brand'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <td>Battery Type</td>
                <td><?php echo htmlspecialchars($first['battery_type'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($second['battery_type'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <td>Capacity</td>
                <td><?php echo htmlspecialchars($first['capacity_kwh'] ?? 'N/A'); ?> kWh</td>
                <td><?php echo htmlspecialchars($second['capacity_kwh'] ?? 'N/A'); ?> kWh</td>
            </tr>

            <tr>
                <td>Voltage</td>
                <td><?php echo htmlspecialchars($first['voltage'] ?? 'N/A'); ?> V</td>
                <td><?php echo htmlspecialchars($second['voltage'] ?? 'N/A'); ?> V</td>
            </tr>

            <tr>
                <td>Range</td>
                <td><?php echo htmlspecialchars($first['range_km'] ?? 'N/A'); ?> km</td>
                <td><?php echo htmlspecialchars($second['range_km'] ?? 'N/A'); ?> km</td>
            </tr>

            <tr>
                <td>Price</td>
                <td>₹<?php echo number_format((float)$first['price']); ?></td>
                <td>₹<?php echo number_format((float)$second['price']); ?></td>
            </tr>

        </table>

        <br>

        <button type="button" onclick="window.print()">
            Download Comparison Report (PDF)
        </button>

    <?php endif; ?>

</section>

</body>
</html>
