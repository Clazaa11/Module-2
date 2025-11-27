<!-- Mendoza, Clarence V. | CYB - 201 | November 27, 2025 -->
<?php

    // If function to greet if the name is not empty
    function greet() {
        $name = "JC Palma";
        if ($name !== '') {
            echo "Hello $name!";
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

        <h1>Welcome!</h1>
        <p><?= greet() ?></p>
    </body>
    <footer>
        <p><?php include "include/footer.php" ?></p>
    </footer>
</html>