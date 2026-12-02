<?php
session_start();

if (!($_SESSION['login'] ?? NULL)){
    header('location: login.php');
    exit;
}

$link = new mysqli("localhost", "root", "", "04sesje");

$sql="SELECT imie, nazwisko, pesel, zlecenie.data AS data_zlecenia, wynik.data AS data_wyniku, plik
FROM pacjent 
INNER JOIN zlecenie ON pacjent.id=zlecenie.idpacjenta
LEFT JOIN wynik ON zlecenie.id=wynik.idzlecenia";
$result = $link->query($sql);
$results_f = $result->fetch_all(1);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Przeglądaj wyniki</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Portal laboratorium</h1>
        <!-- W bloku nagłówkowym, w akapicie wyświetlany jest napis „Witaj, <użytkownik>” gdzie <użytkownik> to nazwa użytkownika pobrana ze zmiennej sesji. -->
        <p><!-- SKRYPT 2 --> 
            Witaj,<strong> <?php echo $_SESSION['login']; ?></strong>
        </p>
        <p>
            <a href="wyloguj.php">Wyloguj</a>
        </p>
    </header>

    <main>
        <h2>Wyniki pacjentów</h2>

        <table>
            <tr>
            <th>Imię pacjenta </th>
            <th>Nazwisko pacjenta </th>
            <th>PESEL </th>
            <th>Data zlecenia </th>
            <th>Data wykonania </th>
            <th>Wynik </th>
            </tr>
        
        <!-- SKRYPT 3 -->
        <?php
            foreach($results_f as $result_f){
                echo "<tr>
                <td>{$result_f['imie']} </td>
                <td>{$result_f['nazwisko']} </td>
                <td>{$result_f['pesel']} </td>
                <td>{$result_f['data_zlecenia']} </td>
                <td>{$result_f['data_wyniku']} </td>
                <td>";

                if($result_f['plik']){
                    echo "<a href='{$result_f['plik']}'>wynik</a>";
                }
            }
        ?>
        </table>
    </main>
    <footer>
    <p>Wykonał: uwe918h31eiuhn</p>
</footer>
</body>
</html>

