<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Chooser</title>
</head>
<body>
    <h1>Choose a Vehicle</h1>
    <a href="page/jeep.php">Jeep</a><br> 
    <a href="page/taxi.php">Taxi</a><br>
    <a href="page/tricycle.php">Tricycle</a><br><br>


    <h1>Search a Vehicle</h1>
    <p> Available pages are listed above</p>

    <form method="post" action="">
        <input type="text" name="pageInput" placeholder="" required>
        <button type="submit" name="submit">Search</button>
    </form>

    <?php

    if(isset($_POST['pageInput'])){
        $page = isset($_POST['pageInput']) ? strtolower(trim($_POST['pageInput'])) : '';
        $pages = ['jeep', 'taxi', 'tricycle'];

        if(in_array($page, $pages)){
            header("Location; pages/{$page}.php");
            exit();
        }else{
            echo '<p class="error">Please enter an available vehicle page</p>';
        }
    }
    ?>

    <?php
    require_once 'database.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $register = new Register();
        $success = $register->registerV(
            $_POST['brand'],
            $_POST['mileage'],
            $_POST['gas'],
            $_POST['password']
        );
    }
    ?>
    <form method="post" action="" >
        <h2> Register Vehicle </h2>

        <label for="brand">Brand</label>
        <input type="text" name="brand" id="brand" required><br><br>

        <label for="mileage">Car Mileage</label>
        <input type="text" name="mileage" id="mileage" required><br><br>
        
        <labek for="gas">Gas</label>
        <input type="text" name="gas" id="gas" required><br><br>

        <label for="password">Password</label>
        <input type="text" name="password" id="password" required><br><br>

        <input type="submit" value="Register">
    </form>

</body>
</html>
