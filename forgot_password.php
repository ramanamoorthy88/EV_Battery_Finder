
<?php
session_start();
require_once 'config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";

    if (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $update->bind_param(
                "si",
                $hashed_password,
                $user['id']
            );

            if ($update->execute()) {
                $message = "Password changed successfully! Please login.";
            } else {
                $message = "Unable to change password.";
            }

            $update->close();

        } else {
            $message = "Email address not found.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="form-container">

    <h2>Reset Password</h2>

    <form method="POST">

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <label>New Password:</label>
        <input type="password" name="password"
               minlength="8" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password"
               minlength="8" required>

        <button type="submit">Change Password</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="login.php">Back to Login</a>

</div>

</body>
</html>
