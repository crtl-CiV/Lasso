<?php
require_once '../classes/tricycle.php';

$tric = new Tricycle();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tricycle</title>
</head>
<body>
    <h1>Tricycle</h1>
    <?php
        $tric -> transport("Tricycle");
        echo "<br>";
        $tric -> fare(20);
    ?>
    <br>
    <a href="../index.php">Hompage</a>
</body>
</html>