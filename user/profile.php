
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) ||
    $_SESSION['user_role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";
$error = "";

$stmt = $conn->prepare(
    "SELECT name, email, phone, password FROM users WHERE id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User account not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $current_password = $_POST['current_password'] ?? "";
    $new_password = $_POST['new_password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid name and email.";
    } elseif (!password_verify($current_password, $user['password'])) {
        $error = "Current password is incorrect.";
    } elseif ($new_password !== "" && strlen($new_password) < 8) {
        $error = "New password must contain at least 8 characters.";
    } elseif ($new_password !== "" && $new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ? AND id != ?"
        );
        $check->bind_param("si", $email, $user_id);
        $check->execute();
        $email_exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($email_exists) {
            $error = "Email address is already registered.";
        } else {

            if ($new_password !== "") {
                $password_hash = password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

                $update = $conn->prepare(
                    "UPDATE users
                     SET name = ?, email = ?, phone = ?, password = ?
                     WHERE id = ?"
                );
                $update->bind_param(
                    "ssssi",
                    $name, $email, $phone, $password_hash, $user_id
                );
            } else {
                $update = $conn->prepare(
                    "UPDATE users
                     SET name = ?, email = ?, phone = ?
                     WHERE id = ?"
                );
                $update->bind_param(
                    "sssi",
                    $name, $email, $phone, $user_id
                );
            }

            if ($update->execute()) {
                $_SESSION['user_name'] = $name;
                $message = "Profile updated successfully!";

                $stmt = $conn->prepare(
                    "SELECT name, email, phone, password
                     FROM users WHERE id = ?"
                );
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                $stmt->close();
            } else {
                $error = "Unable to update profile.";
            }

            $update->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - EV Battery Finder</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>EV Battery Finder</h1>
    <p>My Profile</p>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="search_battery.php">Search Battery</a>
    <a href="compare_battery.php">Compare Batteries</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="form-container">

    <h2>Edit My Profile</h2>

    <?php if ($message): ?>
        <p style="color:green;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name:</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($user['name']); ?>"
               required>

        <label>Email:</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($user['email']); ?>"
               required>

        <label>Phone:</label>
        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">

        <h3>Change Password (Optional)</h3>

        <label>Current Password:</label>
        <input type="password" name="current_password" required>

        <label>New Password:</label>
        <input type="password" name="new_password" minlength="8">

        <label>Confirm New Password:</label>
        <input type="password" name="confirm_password" minlength="8">

        <button type="submit">Update Profile</button>

    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</div>

<footer>
    <p>&copy; 2026 EV Battery Finder. All Rights Reserved.</p>
</footer>

</body>
</html>
