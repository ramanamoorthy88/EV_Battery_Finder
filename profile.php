
<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) ||
    $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$error = "";

// Get admin details
$stmt = $conn->prepare(
    "SELECT name, email, phone, password FROM users WHERE id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$admin) {
    die("Admin account not found.");
}

// Update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $current_password = $_POST['current_password'] ?? "";
    $new_password = $_POST['new_password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } elseif (!password_verify($current_password, $admin['password'])) {
        $error = "Current password is incorrect.";
    } elseif ($new_password !== "" && strlen($new_password) < 8) {
        $error = "New password must contain at least 8 characters.";
    } elseif ($new_password !== "" && $new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } else {

        // Check whether email is already used
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ? AND id != ?"
        );
        $check->bind_param("si", $email, $user_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $error = "This email is already registered.";
        } else {

            if ($new_password !== "") {
                $password_hash = password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

                $update = $conn->prepare(
                    "UPDATE users SET name = ?, email = ?, phone = ?,
                     password = ? WHERE id = ?"
                );
                $update->bind_param(
                    "ssssi",
                    $name,
                    $email,
                    $phone,
                    $password_hash,
                    $user_id
                );
            } else {
                $update = $conn->prepare(
                    "UPDATE users SET name = ?, email = ?, phone = ?
                     WHERE id = ?"
                );
                $update->bind_param(
                    "sssi",
                    $name,
                    $email,
                    $phone,
                    $user_id
                );
            }

            if ($update->execute()) {
                $_SESSION['user_name'] = $name;
                $message = "Admin profile updated successfully!";

                // Refresh displayed information
                $stmt = $conn->prepare(
                    "SELECT name, email, phone, password
                     FROM users WHERE id = ?"
                );
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $admin = $stmt->get_result()->fetch_assoc();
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
    <title>Admin Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>EV Battery Finder</h1>
    <p>Admin Profile</p>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="profile.php">My Profile</a>
    <a href="manage_messages.php">Messages</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="form-container">

    <h2>My Profile</h2>

    <?php if ($message !== ""): ?>
        <p style="color:green;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name:</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($admin['name']); ?>"
               required>

        <label>Email Address:</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($admin['email']); ?>"
               required>

        <label>Phone Number:</label>
        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>">

        <hr>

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
