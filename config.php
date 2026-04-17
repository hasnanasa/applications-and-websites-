<?php 
$host = "localhost";
$user = "root";
$password= "";
$database = "users_db";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error){
    die("connection failed:". $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Full-Stack Login & Register Form With User & Admin Page | Codehal</title>
        <link rel="stylesheet" href="login.css">
    </head>
    <>
        <div class="container">
        <div class="form-box <?= isActiveForm('login', $activeForm) ?>" id="login-form">
            <form action="login.php" method="post">
                <h2>Login</h2>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="password" required>
                <button type="submit" name="login">login</button>
                <p>Don't have an account?<a href="#" onclick= "showForm('register-form')">Register </a></p>
            </form>
        </div>

        <div class="form-box <?= isActiveForm('register', $activeForm) ?>" id="register-form">
            <form action="login.php" method="post">
                <h2>Register</h2>
                <?=  showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="password" required>
                <select name="role" required>
                    <option value="">--Select Role</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p>Already have an account?<a href="#" onclick="showForm('login-form')">Login </a></p>
            </form>
        </div>
    </div>
    <script src="login.js"></script>
    </body>
</html>
