<?php
session_start();
$id = $_SESSION['id_user'];
include "koneksi.php";

$id = $_GET['id_todo'];
$query = mysqli_query($koneksi, "DELETE FROM todo WHERE id_todo = '$id'");

if($query){
    header("location:index.php?yess");
    exit();
}else{
    header("location:index.php?not");
    exit();
}
?>