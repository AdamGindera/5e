<?php
$name = $_COOKIE['name'] ?? 0;
$name_f = $_POST['name'] ?? NULL;

if (!$name && $name_f){
    $name = $name_f;
    $licznik = 1;

    setcookie('name', $name, time()+15);
    setcookie('licznik', $licznik, time()+15);
    header('location:zad4.php');
} else {
    $licznik = $_COOKIE['licznik'] ?? 0;
    $licznik++;

    setcookie('name', $name, time()+15);
    setcookie('licznik', $licznik, time() + 15);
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
        echo "Witaj $name ";
        echo "licznik odwiedzin: $licznik"; 
    } else {
    ?>
    <form action="" method="post">
        <label for="name">Podaj swoje imię:</label>
        <input type="text" name="name" id="name">
        <input type="submit" value="wyslij">
    </form>
    <?php 
    }
    ?>
</body>
</html>