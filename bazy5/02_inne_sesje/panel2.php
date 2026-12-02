<?php
session_start();
$rola = $_SESSION['rola'] ?? NULL;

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
    if ($rola == 'admin'){
    echo "Witaj admin, masz pełne prawa";
} else {
    echo "Witaj user, Twoje możliwości są ograniczone";
}
    ?>
    <a href="login2.php">tu</a>
</body>
</html>

?>