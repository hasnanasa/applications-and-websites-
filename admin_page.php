<?php 
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Page</title>
    </head>
    <body>
        <h1>Admin Page 
            <span><?=  $_SESSION['name']; ?></span>
        </h1>
        <p>Welcome, Admin!<span>admin</span></p>
        <button onclick="window.location.href='logout.php'"> Logout </button>
    </body>
</html>