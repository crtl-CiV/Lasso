<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $register = new Register();
    $success = $register->registerUser(
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['password']
    );
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Form</title>
</head>
<body>
    <form method="POST" action="" class="card">
        <h2>Create Account</h2>

        <label for="first_name">First Name</label>
        <input type="text" name="first_name" id="first_name" required><br><br>

        <label for="last_name">Last Name</label>
        <input type="text" name="last_name" id="last_name" required><br><br>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required><br>

        <input type="submit" value="Register">
    </form>
</body>
</html>
