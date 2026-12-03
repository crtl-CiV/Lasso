<!DOCTYPE html>
<html>
<head>
    <title>Pages</title>
</head>
<body>
    <h1>Home</h1>
    <p>Please enter pages you want to visit.</p>
    <p>Available Pages : Main, About, Content.</p>
    
    <form method="post" action="">
        <input type="text" name="pageInput" placeholder="" required>
        <button type="submit" name="submit">Search</button>
    </form>

    <?php
    
    if (isset($_POST['submit'])) {
        
        $page = isset($_POST['pageInput']) ? strtolower(trim($_POST['pageInput'])) : '';
        
        $pages = ['about', 'content', 'main'];
        
        if (in_array($page, $pages)) {  
          
            header("Location: pages/{$page}.php");
            exit();
        } else {
            echo '<p class="error">Please enter an existing page.</p>';
        }
    }
    ?>

</body>
</html>