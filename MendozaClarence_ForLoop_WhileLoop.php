<!-- Mendoza, Clarence V. | CYB - 201 | November 27, 2025 -->
<?php
    $items = array("Chocolate", "Cookies", "Gummy Worms");
    $prices = array(4, 3, 2);
    $counter = 1;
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

        <h1>Promo</h1>
        <p>
            <?php
                //Display promos using while and for loop if they bought 3 or more packs
                while ($counter <= 5) {
                    echo nl2br ("Prices For $counter Packs: \n");
                    for ($i = 0; $i < 3; $i++) {
                        if ($counter < 3){
                            echo nl2br ("$items[$i]: $");
                            echo ($prices[$i] * ($counter));
                            echo nl2br ("\n");
                        }
                        else {
                            echo nl2br ("$items[$i]: $");
                            echo (($prices[$i] * ($counter)) - ($counter - 1.5));
                            echo nl2br ("\n");
                        }
                    }
                    echo nl2br ("\n");
                    $counter++;
                }
            ?>
        </p>
    </body>
    <footer>
        <p><?php include "include/footer.php" ?></p>
    </footer>
</html>