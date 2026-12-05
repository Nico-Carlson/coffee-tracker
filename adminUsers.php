<?php

/*
 * adminUsers.php: admin-only page that lists every user account.
 */
require __DIR__ . '/includes/db_connect.php';
/** @var PDO $pdo */

require __DIR__ . '/includes/auth.php';
requireAdmin();

// never select the password column on this page
$users = $pdo->query(
    'SELECT userID, firstName, lastName, username, isAdmin
     FROM tblUser
     ORDER BY userID'
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/coffee.css">
    <title>Manage Users</title>
</head>
<body>

<?php
$activePage = 'admin';
require __DIR__ . '/includes/brewNav.php';
?>

<main>
    <div class="page-head">
        <h1>Manage users</h1>
    </div>

    <div class="panel">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Role</th>
            </tr>
            <?php foreach ($users as $user) : ?>
                <tr>
                    <td><?= e($user['userID']) ?></td>
                    <td><?= e($user['firstName'] . ' ' . $user['lastName']) ?></td>
                    <td><?= e($user['username']) ?></td>
                    <td><?= $user['isAdmin'] ? 'Admin' : 'User' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>
</body>
</html>