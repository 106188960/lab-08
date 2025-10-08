<!DOCTYPE html>
<html lang="en">
<head>
        <Title>Lab 08</Title>
        <meta charset="UTF-8">
        <meta name="description" content="Page for lab 08">
        <meta name="keywords" content="html">
        <meta name="author" content="Samuel Moore-Coulson">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <header>
<?php
    include("header.inc")
?>

    </header>
    <main>
        <form method="post" action="process.php">
            <label for="username">Username:</label>
            <input type="text" name="username" required><br>

            <label for="password">Password:</label>
            <input type="text" name="password" required><br>

            
            <input type="hidden" name="token" value="abc123">
            <input type="submit" value="Login">
        </form>
    </main>

<footer>
    <?php
    include("footer.inc")
    ?>
</footer>
</body>


</html>