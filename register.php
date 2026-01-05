<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="post">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit" name="register">REGISTER</button>
</form>

<br>
<a href="login.php">Back to Login</a>

</body>
</html>

<?php
include "db.php";

if(isset($_POST['register'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    mysqli_query($conn,
        "INSERT INTO users(username,password)
         VALUES('$u','$p')"
    );

    header("Location: login.php");
}
?>
