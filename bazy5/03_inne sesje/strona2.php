<?php
session_start();
if(isset($_SESSION['licznik'])) {
    $_SESSION['licznik']++;
} else {
    $_SESSION['licznik'] = 1;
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
    <h1>to jest strona 2</h1>
    <p>Liczba odwiedzin w aplikacji: 
        <?php
        echo $_SESSION['licznik'];
        ?>
    </p>
    <a href="strona1.php">Strona 1</a>
</body>
</html>