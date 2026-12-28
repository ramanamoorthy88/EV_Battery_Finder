
<?php
session_start();
require_once '../config/db.php';

// Check admin access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Allow deletion only through POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_stations.php");
    exit();
}

if (!isset($_POST['id']) || !filter_var($_POST['id'], FILTER_VALIDATE_INT)) {
    header("Location: manage_stations.php");
    exit();
}

$id = (int)$_POST['id'];

$stmt = $conn->prepare("DELETE FROM charging_stations WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: manage_stations.php?deleted=1");
    exit();
} else {
    $error = $stmt->error;
    $stmt->close();

    die("Unable to delete station. It may be linked to an existing booking. Error: "
        . htmlspecialchars($error));
}
?>
