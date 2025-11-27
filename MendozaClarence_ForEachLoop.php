<!-- Mendoza, Clarence V. | CYB - 201 | November 27, 2025 -->
<?php
    $prices = array("Chocolate" => 4, "Cookies" => 3, "Gummy Worms" => 2);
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

        <h1>Prices</h1>
        <p><?php
                // Use associative array and foreach loop to display prices of each items
                foreach ($prices as $item => $price) {
                    echo $item;
                    echo ' - $';
                    echo nl2br ("$price \n");
                }
            ?>
        </p>
    </body>
    <footer>
        <p><?php include "include/footer.php" ?></p>
    </footer>
</html>