<?php
require_once '../classes/taxi.php';

$taxi = new Taxi();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Taxi</title>
</head>
<body>
    <h1>Taxi</h1>
    <?php
        $taxi -> transport("Taxi");
        echo"<br>";
        $taxi -> fare(50);
    ?>
    <br>
    <a href="../index.php">Homepage</a>
</body>
</html>