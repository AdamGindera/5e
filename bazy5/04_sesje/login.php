<?php
session_start();

$login = $_POST['login'] ?? NULL;
$password = $_POST['password'] ?? NULL;
if ($login == 'admin' && $password == 'TajneHaslo321*'){
   $_SESSION['login'] = $login;
   header('location: wyniki.php');
   exit;
}


?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaloguj się</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Portal laboratorium</h1>
    </header>
    
    <main class="login">
        <h2>Zaloguj się do systemu</h2>
        <form action="" method="post">
            <label for="login">Login: </label>
            <input type="text" name="login" id="login"><br>
            <label for="password">Hasło: </label>
            <input type="password" name="password" id="password"><br>
            <button type="submit">Zaloguj</button>
        </form>
    </main>

    <footer>
        <p>Wykonał:j eqw9ihn189e3</p>
    </footer>
</body>
</html>