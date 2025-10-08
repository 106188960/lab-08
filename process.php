<!DOCTYPE html>
<html lang="en">
<head>
	<title>Booking Confirmation</title>
	<meta charset="utf-8">
	<meta name="description" content="Login Form" >
	<meta name="keywords"    content="Form, Login" >
	<meta name="author"      content="Samuel Moore-Coulson" />
</head>
<body>

<?php
    session_start();
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username=='Samuel Moore-Coulson' && $password=='106188960') {
        $_SESSION['user'] = $username;
        header('Location: Welcome.php');
    } else {
        echo "Invalid Login. <a href='login.php'> Try Again</a>";
    }

?>


</body>