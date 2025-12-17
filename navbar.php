<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>

<style>
    body{
    margin: 0px;
    padding: 0;
    font-family: sans-serif;
}

nav{
    background-color: rgb(98, 118, 134);
    display: flex;
    gap: 1000px;
    padding: 8px;
}

.navjudul h2{
    font-size: 16px;
    color: white;
    padding-left: 10px;
}


.navlink a{
    text-decoration: none;
    color: white;
    font-size: 15px;
    margin-left: 20px;
    position: relative;
    top: 10px;
}

.navlink a:hover{
   color: rgb(194, 194, 194);
}
</style>
<body>
    <nav>
        <div class="navjudul"><h2>TODOLIST</h2></div>

        <div class="navlink">

            <a href="profil.php">profil</a>
            <a href="logout.php">logout</a>
            <a href="index.php">home</a>
        </div>
    </nav>
</body>
</html>