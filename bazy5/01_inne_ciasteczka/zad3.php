<?php
$name = $_COOKIE['name'] ?? 0;
$name_f = $_POST['name'] ?? NULL;

if (!$name && $name_f){
    setcookie('name', $name_f, time()+60);
    $name = $name_f;
    header('location:zad3.php');
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if ($name){
        echo "Witaj $name";
    } else {
    ?>
    <form action="" method="post">
        <label for="name">Podaj swoje imię:</label>
        <input type="text" name="name" id="name">
        <input type="submit" value="value">
    </form>
    <?php } ?>
</body>
</html>