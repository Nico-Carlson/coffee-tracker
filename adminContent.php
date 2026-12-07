<?php

/*
 * adminContent.php: admin-only page to add, edit and delete Coffee Library items.
 */
require __DIR__ . '/includes/db_connect.php';
/** @var PDO $pdo */

require __DIR__ . '/includes/auth.php';
requireAdmin();

$errors = [];
$savedMessage = '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/coffee.css">
    <title>Manage Library</title>
</head>
<body>

<?php
$activePage = 'admin';
require __DIR__ . '/includes/brewNav.php';
?>

<main>
    <div class="page-head">
        <h1>Manage Coffee Library</h1>
        <p>Add items that every logged-in user can browse.</p>
    </div>

    <form class="panel" action="adminContent.php" method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <h2>Add an item</h2>
        <div class="form-grid">
            <div class="field">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" maxlength="100">
            </div>
            <div class="field">
                <label for="keyword">Keyword</label>
                <input type="text" id="keyword" name="keyword" maxlength="50">
            </div>
            <div class="field">
                <label for="factOne">Fact one</label>
                <input type="text" id="factOne" name="factOne" maxlength="255">
            </div>
            <div class="field">
                <label for="factTwo">Fact two</label>
                <input type="text" id="factTwo" name="factTwo" maxlength="255">
            </div>
            <div class="field">
                <label for="libraryImage">Picture</label>
                <input type="file" id="libraryImage" name="libraryImage" accept="image/jpeg,image/png,image/webp">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Add item</button>
        </div>
    </form>
</main>
</body>
</html>