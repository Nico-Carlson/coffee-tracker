<?php

/*
 * makeContentSeed.php: prints INSERT statements for the five sample
 * Coffee Library items, reading each image from database/seed-images/.
 * Usage: /opt/lampp/bin/php database/seeds/makeContentSeed.php > database/seed-content.sql
 * AI assistance used to draft this script and the sample item text.
 */

// title, keyword and two facts for each image file (all brands are made up)
$items = [
    ['coffee1.jpg', 'Ridgeline Roasters Ethiopia Yirgacheffe', 'light roast',
        'Single-origin Ethiopian coffee roasted light to keep bright floral and citrus notes.',
        'Suggested recipe: pour over, 15 g of coffee to 225 g of water.'],
    ['coffee2.jpg', 'Harbor & Bean Colombia Huila', 'medium roast',
        'Washed Colombian beans roasted medium for caramel sweetness and a balanced cup.',
        'Works well in an automatic drip machine or a French press.'],
    ['coffee3.jpg', 'Ironwood Coffee Co. Sumatra Mandheling', 'dark roast',
        'Wet-hulled Sumatran coffee roasted dark, with earthy cocoa flavors.',
        'Low acidity, so it suits a French press.'],
    ['coffee4.jpg', 'Juniper Hill Guatemala Antigua', 'medium roast',
        'Grown in volcanic soil and roasted medium for chocolate and light spice notes.',
        'Roasted in small batches and best used within about four weeks of the roast date.'],
    ['coffee5.jpg', 'Copper Kettle Espresso Blend', 'espresso',
        'A blend of Brazilian and Colombian beans roasted dark for espresso.',
        'Pulls a thick crema with notes of dark chocolate and toasted nuts.'],
];

// wraps text in single quotes and doubles any single quote inside it
$sqlString = fn (string $text): string => "'" . str_replace("'", "''", $text) . "'";

$finfo = new finfo(FILEINFO_MIME_TYPE);

foreach ($items as [$fileName, $title, $keyword, $factOne, $factTwo]) {
    $path = __DIR__ . '/../seed-images/' . $fileName;
    $imageBytes = file_get_contents($path);
    if ($imageBytes === false) {
        fwrite(STDERR, "Cannot read $path\n");
        exit(1);
    }

    printf(
        "INSERT INTO `tblContent` (`title`, `keyword`, `factOne`, `factTwo`, `mimeType`, `byteSize`, `imageData`)\n"
        . "VALUES (%s, %s, %s, %s, %s, %d, UNHEX('%s'));\n",
        $sqlString($title),
        $sqlString($keyword),
        $sqlString($factOne),
        $sqlString($factTwo),
        $sqlString($finfo->file($path)),
        strlen($imageBytes),
        bin2hex($imageBytes)
    );
}