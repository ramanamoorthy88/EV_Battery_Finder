
<?php
session_start();
require_once '../config/db.php';

// Check admin access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Update user role
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $role = $_POST['role'] ?? '';

    if (!$user_id || !in_array($role, ['user', 'admin'], true)) {
        $message = "Invalid user details.";
    } elseif ($user_id == $_SESSION['user_id']) {
        $message = "You cannot change your own role.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $role, $user_id);

        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            $message = "User role updated successfully!";
        } else {
            $message = "Unable to update user role.";
        }

        $stmt->close();
    }
}

// Get all users
$result = $conn->query(
    "SELECT id, name, email, phone, role, created_at
     FROM users ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #198754;
            color: white;
        }

        select, button {
            padding: 7px;
        }
    </style>
</head>
<body>

<header>
    <h1>EV Battery Finder - Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_battery.php">Add Battery</a>
        <a href="manage_battery.php">Manage Batteries</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Manage Registered Users</h2>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Registered Date</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td>
                        <?php if ($row['id'] != $_SESSION['user_id']): ?>
                            <form method="POST">
                                <input type="hidden" name="user_id"
                                       value="<?php echo (int)$row['id']; ?>">

                                <select name="role">
                                    <option value="user"
                                        <?php echo $row['role'] === 'user' ? 'selected' : ''; ?>>
                                        User
                                    </option>
                                    <option value="admin"
                                        <?php echo $row['role'] === 'admin' ? 'selected' : ''; ?>>
                                        Admin
                                    </option>
                                </select>

                                <button type="submit">Update</button>
                            </form>
                        <?php else: ?>
                            Current Admin
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No users found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
