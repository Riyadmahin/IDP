<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="post" action="login.php">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit" name="login">LOGIN</button>
</form>

<br>

<!-- CREATE ACCOUNT -->
<p>
    Don’t have an account?
    <a href="register.php">Create New Account</a>
</p>

</body>
</html>

<?php
include "db.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $check = mysqli_query($conn,
        "SELECT * FROM users WHERE username='$u' AND password='$p'"
    );

    if(mysqli_num_rows($check)==1){
        header("Location: dashboard.php");
    }else{
        echo "<p style='color:red'>Invalid login</p>";
    }
}
?>
