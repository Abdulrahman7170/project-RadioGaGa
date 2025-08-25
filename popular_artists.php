<?php
require 'functions.php';
HTMLhead("de beste muziek");
displaynav();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>de beste muziek</title>
    <link rel="stylesheet" href="style.css"> <!-- Link naar CSS-bestand -->
</head>
<body>
    <h1>de beste muziek</h1>
    <?php
        displayPopularArtistsTable()
    ?>
</body>
</html>
<?php
HTMLfoot();
?>