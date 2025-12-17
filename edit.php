<?php
session_start();
include "koneksi.php";
$id = $_GET['id_todo'];
$query = mysqli_query($koneksi, "SELECT t.*, c.category FROM todo t LEFT JOIN category c ON t.id_category=c.id_category WHERE id_todo = '$id' ");
$category = mysqli_query($koneksi,"SELECT * FROM category");


while ($x = mysqli_fetch_assoc($query)):

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $id = $_POST['id_todo'];
    $title = $_POST['title'];
    $deskripsi = $_POST['deskripsi'];
    $category = $_POST['category'];
    $status = $_POST['status'];

    $sql = mysqli_query($koneksi, "UPDATE todo SET title='$title', description='$deskripsi', update_at = NOW() ,status = '$status', id_category='$category' WHERE id_todo = '$id' ");

    if($sql){
        header("location:index.php?yess");
        exit();
    }else{
    header("location:index.php?nott");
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
    <title>edit</title>
    <link rel="stylesheet" href="style/edit.css">
</head>
<body>
<?php  include "navbar.php"; ?><br>
    <div class="container">
        
        
        <form action="" method="post">
            <a href="index.php">kembali</a>
            <h2>Edit Data</h2><br><br>
            <input type="hidden" name="id_todo" value="<?= $x['id_todo'] ?>">
            <label for="title">judul :</label><br>
            <input type="text" name="title" id="title" value="<?= $x['title'] ?>"><br><br>

            <label for="deskripsi">deskripsi :</label><br>
            <textarea name="deskripsi" id="" cols="30" rows="10"><?= $x['description'] ?></textarea><br><br>
            

                <label for="category">kategori :</label><br>
                <select name="category" id="category">
                    <?php while($a = mysqli_fetch_assoc($category)): ?>
                        <?= (isset($_GET['category']) && $_GET['category'] == $a['id_category']) ? 'selected' : '' ?>>
                <?= $a['category'] ?>                    <?php  endwhile ?>
                </select><br><br>

                <label for="status">status :</label><br>
                <select name="status" id="status">
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select><br><br>
            <input type="submit" value="simpan">
        </form><br><br><br>
    </div>
</body>
</html>


<?php  endwhile  ?>
