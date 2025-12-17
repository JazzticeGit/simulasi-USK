<?php
session_start();
include "koneksi.php";
$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password= md5('$password')");

if(mysqli_num_rows($query) == 1){
    $user = mysqli_fetch_assoc($query);
    $_SESSION['id_user'] = $user['id_user'];
    header("location:index.php?loginyess");
    exit();
}else{
    header("location:login.php?gagal");
    exit();
}
?>