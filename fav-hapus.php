<?php
include "koneksi.php";

$id = $_GET['id_todo'];
$query = mysqli_query($koneksi, "UPDATE todo SET favorite = '0' WHERE id_todo = '$id'");

if($query){
    header("location:index.php?yess");
    exit();
}else{
    header("location:index.php?nootttt");
    exit();
}
?>