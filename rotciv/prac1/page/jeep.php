<?php
require_once '../classes/jeep.php';

$jeep = new Jeep();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Jeep</title>
</head>
<body>
    <h1>Jeep</h1>
    <?php
        $jeep -> transport("Jeep");
        echo "<br>";
        $jeep -> fare(15);
    ?>
    <br>
    <a href="../index.php">Homepage</a>
</body>
</html>