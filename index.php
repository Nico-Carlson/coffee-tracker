<?php

/*
 * index.php: public landing page.
 * Introduces the site, explains how to get started, and links to
 * Create Account and Login.
 */

// require db_connection (also starts the session)
require __DIR__ . '/includes/db_connect.php';
/** @var PDO $pdo */

// if the user was sent here after trying to view a members page while logged out, show a specific error
$errormessage = '';
if (isset($_GET['error']) && $_GET['error'] === 'falseLoginStatus') {
    $errormessage = '<p class="error">You are not logged in yet. Please log in first or make a new user.</p>';
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/coffee.css">
    <title>Coffee Tracker</title>
</head>
<body>
<main class="center">
    <?php require __DIR__ . '/includes/signInNav.php'; ?>

    <h1>Coffee Tracker</h1>
    <?php echo $errormessage; ?>


    <h3>About</h3>
    <p>
        Coffee Tracker is a pour over journal. Save your favorite coffees, log
        every brew, and look back at what went right and what went wrong.
    </p>
    <p>
        The dashboard turns your brews into numbers like average rating, brew
        ratio and flow rate, so you can see which coffees and methods work best.
    </p>

    <h3>How to get started</h3>
    <ol class="steps">
        <li>Create an account.</li>
        <li>Log in.</li>
        <li>Add a coffee, with an optional photo of the bag.</li>
        <li>Log a brew: method, grams, water, time and a rating.</li>
        <li>Review your brew history and your metrics.</li>
    </ol>

</main>
</body>
</html>