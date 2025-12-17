<?php
session_start();
include "koneksi.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $birth = $_POST['birth'];

    $query = mysqli_query($koneksi, "INSERT INTO users(username, password, name, email, birth_date) VALUES ('$username', MD5('$password'),'$name','$email','$birth')");

    if($query){
    header("location:login.php?yess");
    exit();
    }else{
        header("location:register.php?nott");
    exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registrasi</title>
    <link rel="stylesheet" href="style/register.css">
</head>
<body>
    <div class="container">
        <form action="" method="post">
            <h2>Register</h2><br><br>
            <label for="username">username :</label><br>
            <input type="text" name="username" id="username" placeholder="enter your username"><br><br>
            <label for="">password :</label><br>
            <input type="password" name="password" id="password" placeholder="use strong password"><br><br>
            <label for="">name :</label><br>
            <input type="text" name="name" id="name" placeholder="enter your nickname"><br><br>
            <label for="">email :</label><br>
            <input type="email" name="email" id="email" placeholder="enter your email"><br><br>
            <label for="birth">your birth date :</label><br>
            <input type="date" name="birth" id="birth"><br><br>

            <input type="submit" value="register"><br>
            <p class="link">sudah punya akun? <a href="login.php">login disini</a></p>
        </form>
    </div>
</body>
</html>