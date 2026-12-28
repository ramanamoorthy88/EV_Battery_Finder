`
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - EV Battery Finder</title>
    <link rel="stylesheet" href="assets/css/style.css">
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

<main class="form-container">
    <h2>About Us</h2>

    <p>
        Welcome to EV Battery Finder, an online platform designed
        to help electric vehicle users find suitable batteries
        and charging stations.
    </p>

    <h3>Our Mission</h3>
    <p>
        Our mission is to make electric vehicle battery selection
        and charging station discovery simple and convenient.
    </p>

    <h3>Our Features</h3>
    <ul>
        <li>Search and explore EV batteries.</li>
        <li>Compare battery specifications and prices.</li>
        <li>View battery details and customer reviews.</li>
        <li>Find nearby charging station information.</li>
        <li>Book available charging stations.</li>
        <li>Submit battery ratings and feedback.</li>
    </ul>

    <h3>Our Goal</h3>
    <p>
        We aim to support electric vehicle users by providing
        useful battery information and charging station services
        through a simple website.
    </p>
</main>

<footer>
    <p>&copy; 2026 EV Battery Finder. All Rights Reserved.</p>
</footer>

</body>
</html>
