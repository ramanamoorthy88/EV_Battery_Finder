
<?php
session_start();
require_once 'config/db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $subject = trim($_POST['subject'] ?? "");
    $message = trim($_POST['message'] ?? "");

    if ($name === "" || $subject === "" || $message === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please fill in all fields correctly.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO contact_messages
            (name, email, subject, message)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "Unable to send your message. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - EV Battery Finder</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>
.contact-wrapper {
    max-width: 1100px;
    margin: 40px auto;
    padding: 25px;
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 30px;
}

.contact-info, .contact-form {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
}

.contact-info {
    background: #123c32;
    color: white;
}

.contact-info h2, .contact-form h2 {
    margin-bottom: 20px;
}

.contact-info p {
    margin: 20px 0;
    line-height: 1.7;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

.contact-form button {
    background: #16834a;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 6px;
    cursor: pointer;
}

.contact-form button:hover {
    background: #0e6336;
}

.success {
    color: green;
    margin-bottom: 15px;
}

.error {
    color: red;
    margin-bottom: 15px;
}

@media(max-width: 700px) {
    .contact-wrapper {
        grid-template-columns: 1fr;
        margin: 15px auto;
        padding: 15px;
    }
}
</style>
</head>

<body>

<header>
    <h1>EV Battery Finder</h1>
    <p>Find the Right Battery for Your Electric Vehicle</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
</nav>

<div class="contact-wrapper">

    <div class="contact-info">
        <h2>Get In Touch</h2>

        <p>
            Have questions about EV batteries or charging stations?
            Send us a message. We are happy to help.
        </p>

        <p><strong>Email:</strong><br>
        support@evbatteryfinder.com</p>

        <p><strong>Website:</strong><br>
        EV Battery Finder</p>

        <p><strong>Service:</strong><br>
        EV Battery Information and Charging Station Support</p>
    </div>

    <div class="contact-form">

        <h2>Send Us a Message</h2>

        <?php if ($success !== ""): ?>
            <p class="success">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="contact.php">

            <label>Your Name</label>
            <input type="text" name="name" maxlength="100" required>

            <label>Email Address</label>
            <input type="email" name="email" maxlength="150" required>

            <label>Subject</label>
            <input type="text" name="subject" maxlength="200" required>

            <label>Your Message</label>
            <textarea name="message" rows="6" required></textarea>

            <button type="submit">Send Message</button>

        </form>
    </div>

</div>

<footer>
    <p>&copy; 2026 EV Battery Finder. All Rights Reserved.</p>
</footer>

</body>
</html>
