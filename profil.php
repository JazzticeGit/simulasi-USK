<?php
session_start();
$id = $_SESSION['id_user'];
include "koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/profil.css">
</head>
<body>
    <?php  include "navbar.php"; ?>


    <div class="container">
        <div class="card">
            <h2><?= $user['username'] ?></h2>
            <p class="nick"><?= $user['name'] ?></p><br><br>

            <div class="bio">
                <p>password : <?= $user['password'] ?></p>
                <p>email : <?= $user['email'] ?></p>
                <p>birth : <?= $user['birth_date'] ?></p>
            </div><br><br>

            <a href="index.php"><button>kembali</button></a><br><br>
            <a href="logout.php"><button class="btn">logout</button></a>
        </div>
    </div>
</body>
</html>