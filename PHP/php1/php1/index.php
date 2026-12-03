<?php  
    $current_page = isset($_GET['page']) ? $_GET['page'] : 'home';

    $page_title = ucfirst($current_page);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>My Website</title>
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <div id="main-container">
            <?php require_once 'header.php'; ?>
            <?php require_once "pages/{$current_page}.php"; ?>
            <?php require_once 'footer.php'; ?>
        </div>
    </body>
</html>
