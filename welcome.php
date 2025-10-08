<!DOCTYPE html>
<html lang="en">
<head>
	<title>Session</title>
	<meta charset="utf-8">
	<meta name="description" content="Login Form" >
	<meta name="keywords"    content="Form, Login" >
	<meta name="author"      content="Samuel Moore-Coulson" />
</head>
<body>
    <header>
        <?php
    include("header.inc")
        ?>
    </header>
<?php
    session_start();
    if(isset($_SESSION['user'])){
        echo "Welcome,".$_SESSION['user'];
    } else {
        header('location:login.php');
    }
?>


<footer>
    <?php
    include_once("footer.inc")
    ?>
</footer>
</body>