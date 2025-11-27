<!-- Mendoza, Clarence V. | CYB - 201 | November 27, 2025 -->
<?php
    $day = "Thursday";

    // Switch case for days and their respective discounts
    switch ($day) {
        case "Monday":
            $offer = "10% off on chocolates";
            break;
        case "Tuesday":
            $offer = "10% off on cookies";
            break;
        case "Wednesday":
            $offer = "10% off on gummy worms";
            break;
        case "Thursday":
            $offer = "10% off on all items";
            break;
        default:
            $offer = "None";
            break;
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

        <h1>Give Back Thursday</h1>
        <p><?= $offer ?></p>
    </body>
    <footer>
        <p><?php include "include/footer.php" ?></p>
    </footer>
</html>