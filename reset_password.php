
<?php
date_default_timezone_set('Asia/Kolkata');
session_start();
require_once 'config/db.php';

$message = "";
$valid_token = false;
$token = "";

if (isset($_GET['token'])) {
    $token = trim($_GET['token']);

    if (preg_match('/^[a-f0-9]{64}$/', $token)) {
        $token_hash = hash('sha256', $token);

        $stmt = $conn->prepare(
            "SELECT user_id FROM password_resets
             WHERE reset_token = ? AND expires_at > NOW()"
        );

        $stmt->bind_param("s", $token_hash);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $valid_token = true;
        }

        $stmt->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = trim($_POST['token'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";

    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        $message = "Invalid reset link.";
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $token_hash = hash('sha256', $token);

        $stmt = $conn->prepare(
            "SELECT user_id FROM password_resets
             WHERE reset_token = ? AND expires_at > NOW()"
        );

        $stmt->bind_param("s", $token_hash);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row) {
            $user_id = (int)$row['user_id'];
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );
            $update->bind_param("si", $hashed_password, $user_id);

            if ($update->execute()) {
                $delete = $conn->prepare(
                    "DELETE FROM password_resets WHERE user_id = ?"
                );
                $delete->bind_param("i", $user_id);
                $delete->execute();
                $delete->close();

                $message = "Password reset successfully! You can now log in.";
            } else {
                $message = "Unable to update password.";
            }

            $update->close();
        } else {
            $message = "Invalid or expired reset link.";
        }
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

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($valid_token && $_SERVER["REQUEST_METHOD"] !== "POST"): ?>
        <form method="POST">
            <input type="hidden" name="token"
                   value="<?php echo htmlspecialchars($token); ?>">

            <label>New Password:</label>
            <input type="password" name="password"
                   minlength="8" required>

            <label>Confirm Password:</label>
            <input type="password" name="confirm_password"
                   minlength="8" required>

            <button type="submit">Reset Password</button>
        </form>
    <?php elseif (!$valid_token && $_SERVER["REQUEST_METHOD"] !== "POST"): ?>
        <p>Invalid or expired reset link.</p>
    <?php endif; ?>

    <a href="login.php">Back to Login</a>
</div>

</body>
</html>
