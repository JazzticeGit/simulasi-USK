<?php
session_start();
$id = $_SESSION['id_user'];
include "koneksi.php";

if (isset($_GET['category']) && $_GET['category'] != "") {
    $id_category = $_GET['category'];
    $query = mysqli_query($koneksi, 
    "SELECT t.*, c.category, u.id_user, u.username
     FROM todo t
     JOIN category c ON t.id_category = c.id_category
     JOIN users u ON t.id_user = u.id_user
     WHERE t.id_category = '$id_category'
       AND t.id_user = '$id'
     ORDER BY t.favorite DESC"
);

} else {
    $query = mysqli_query($koneksi, 
    "SELECT t.*, c.category, u.id_user, u.username
     FROM todo t 
     JOIN category c ON t.id_category = c.id_category
     JOIN users u ON t.id_user = u.id_user
     WHERE t.id_user = '$id'
     ORDER BY t.favorite DESC"
);

}

$category = mysqli_query($koneksi, "SELECT * FROM category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link rel="stylesheet" href="style/index.css">
</head>
<body>

<?php include "navbar.php"; ?>

<br>

<form action="" method="get">
    <select name="category" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>

        <?php while ($x = mysqli_fetch_assoc($category)) : ?>
            <option value="<?= $x['id_category'] ?>"
                <?= (isset($_GET['category']) && $_GET['category'] == $x['id_category']) ? 'selected' : '' ?>>
                <?= $x['category'] ?>
            </option>
        <?php endwhile; ?>

    </select>
</form>

<br>

<a href="tambah.php">
    <button class="tambah">Tambah Data +</button>
</a>

<div class="container">

<?php if ($query && mysqli_num_rows($query) > 0) : ?>
    <?php while ($todo = mysqli_fetch_assoc($query)) : ?>
        <?php  if($todo['favorite'] == 1) { ?>
            <div class="<?= $todo['status']?>favorit">
                <h2><?= $todo['title']; ?></h2>
                <p><?= $todo['description']; ?></p>
                <p>Kategori : <?= $todo['category']; ?></p>
                <p>Status : <?= $todo['status']; ?></p>

                <div class="btn-action">
                    <a href="hapus.php?id_todo=<?= $todo['id_todo']; ?>">
                        <button class="hapus">Hapus</button>
                    </a>
                    <a href="edit.php?id_todo=<?= $todo['id_todo']; ?>">
                        <button class="edit">Edit</button>
                    </a>
                    <a href="fav-hapus.php?id_todo=<?= $todo['id_todo']; ?>">
                        <button class="fav-hapus">❤</button>
                    </a>
                </div>
            </div>
        <?php } else { ?>
            <div class="<?= $todo['status']; ?>">
                <h2><?= $todo['title']; ?></h2>
                <p><?= $todo['description']; ?></p>
                <p>Kategori : <?= $todo['category']; ?></p>
                <p>Status : <?= $todo['status']; ?></p>

                <div class="btn-action">
                    <a href="hapus.php?id_todo=<?= $todo['id_todo']; ?>">
                        <button class="hapus">Hapus</button>
                    </a>
                    <a href="edit.php?id_todo=<?= $todo['id_todo']; ?>">
                        <button class="edit">Edit</button>
                    </a>
                    <a href="fav.php?id_todo=<?= $todo['id_todo']; ?>">
                        <button class="fav">❤</button>
                    </a>
                </div>
            </div>

        <?php  } ?>
    <?php endwhile; ?>
<?php else : ?>
    <p>Belum Ada Daftar</p>
<?php endif; ?>

</div>

</body>
</html>
