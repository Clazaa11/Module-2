<!-- Mendoza, Clarence V. | CYB - 201 | November 27, 2025 -->
<?php

    // If else statement to check if there are stocks left
    function stocks($x) {
        if ($x > 0) {
            echo "Stocks: $x Packs";
        }
        else {
            echo "Stocks: 0 Packs";
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <?php include "include/header.php" ?>
        <br><br>

        <h1>Stocks</h1>
        <h2>Chocolate</h2>
        <p><?= stocks(5) ?></p><br>
        <h2>Cookies</h2>
        <p><?= stocks(0) ?></p><br>
        <h2>Gummy Worms</h2>
        <p><?= stocks(9) ?></p>
    </body>
    <footer>
        <p><?php include "include/footer.php" ?></p>
    </footer>
</html>