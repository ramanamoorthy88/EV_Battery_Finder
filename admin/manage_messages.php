
<?php
session_start();
require_once '../config/db.php';

// Admin authentication
if (!isset($_SESSION['user_id']) ||
    $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Delete message
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST['delete_id'])) {

    $id = (int) $_POST['delete_id'];

    $stmt = $conn->prepare(
        "DELETE FROM contact_messages WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_messages.php?deleted=1");
    exit();
}

// Get all messages
$result = $conn->query(
    "SELECT * FROM contact_messages ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Contact Messages</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .messages-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            overflow-x: auto;
        }

        .messages-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .messages-table th,
        .messages-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .messages-table th {
            background: #123c32;
            color: white;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 5px;
        }

        .delete-btn:hover {
            background: #a71d2a;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<header>
    <h1>EV Battery Finder</h1>
    <p>Admin Panel</p>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_users.php">Users</a>
    <a href="manage_battery.php">Batteries</a>
    <a href="manage_stations.php">Stations</a>
    <a href="manage_bookings.php">Bookings</a>
    <a href="manage_feedback.php">Feedback</a>
    <a href="manage_messages.php">Messages</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="messages-container">

    <h2>Manage Contact Messages</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Message deleted successfully!</p>
    <?php endif; ?>

    <table class="messages-table">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo (int)$row['id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['subject']); ?>
                    </td>

                    <td>
                        <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['created_at']); ?>
                    </td>

                    <td>
                        <form method="POST"
                              onsubmit="return confirm('Delete this message?');">

                            <input type="hidden" name="delete_id"
                                   value="<?php echo (int)$row['id']; ?>">

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">No contact messages found.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

<footer>
    <p>&copy; 2026 EV Battery Finder. All Rights Reserved.</p>
</footer>

</body>
</html>
