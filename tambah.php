<?php
session_start();
$id = $_SESSION['id_user'];
include "koneksi.php";
$query = mysqli_query($koneksi, "SELECT t.*, c.category FROM todo t LEFT JOIN category c ON t.id_category=c.id_category ");
$category = mysqli_query($koneksi,"SELECT * FROM category");

if($_SERVER["REQUEST_METHOD"] === 'POST'){
    $title = $_POST['title'];
    $deskripsi = $_POST['deskripsi'];
    $category = $_POST['category'];
    $status = $_POST['status'];

    $sql = mysqli_query($koneksi, "INSERT INTO todo(title,description,created_at,status,id_category, id_user) VALUES ('$title', '$deskripsi', NOW(), '$status', '$category', '$id')");

    if($sql){
        header("location:index.php?yes");
        exit();
    }else{
        header("location:index.php?not");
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
    <title>tambah</title>
    <link rel="stylesheet" href="style/tambah.css">
</head>
<body>
    <?php  include "navbar.php"; ?><br>
    <div class="container">
        
        <form action="" method="post">
            <a href="index.php">kembali</a><h2>Tambah Data</h2><br><br>
            
            <label for="title">judul :</label><br>
            <input type="text" name="title" id="title"><br><br>

            <label for="deskripsi">deskripsi :</label><br>
            <textarea name="deskripsi" id="" ></textarea><br><br>
            

                <label for="category">kategori :</label><br>
                <select name="category" id="category">
                    <option value="">Pilih Kategori</option>
                    <?php while($x = mysqli_fetch_assoc($category)): ?>
                    <option value="<?= $x["id_category"] ?>"><?= $x["category"] ?></option>
                    <?php  endwhile ?>
                </select><br><br>

                <label for="status">status :</label><br>
                <select name="status" id="status">
                    <option value="">~~Pilih Status~~</option>
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select><br><br>
            <input type="submit" value="Tambah">
        </form><br><br><br>
    </div>
</body>
</html>
