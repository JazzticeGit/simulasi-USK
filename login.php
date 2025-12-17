<?php
include "koneksi.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style/register.css">
</head>
<body>
    <div class="container">
        <form action="proses_login.php" method="post">
            <h2>Login</h2><br><br>

            <label for="">username :</label><br>
            <input type="text" name="username" id="username" placeholder="enter your username"><br><br>

            <label for="">password :</label><br>
            <input type="password" name="password" id="password" placeholder="enter your password"><br><br>
            

            <input type="submit" value="Masuk"><br>
            <p class="link">belum punya akun? <a href="register.php">daftar disini</a></p>
        </form>
    </div>
</body>
</html>