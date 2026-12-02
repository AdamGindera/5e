<?php
$link = new mysqli ("localhost", "root", "", "gry");

$sql = "SELECT nazwa, punkty
FROM gry
ORDER BY punkty DESC";
$result = $link->query($sql);
$games = $result->fetch_all(1);

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Ranking gier komputerowych</h1>
    </header>

    <main>
        <section class="left">
            <h3>Top 5 gier w tym miesiącu</h3>
            <ul> 
                <!-- SKRYPT 1 -->
                <!-- <li>nazwa punkty</li> -->
                <?php
                        foreach($games as $game){
                    echo "<li>{$game['nazwa']} <span class='nr'>{$game['punkty']}</span></li>";
                    }
                ?>
            </ul>
            
            <h3>Nasz sklep</h3>
            <a href="http://sklep.gry.pl">Tu kupisz gry</a>
            <h3>Stronę wykonał</h3>
            <p>391823u1932193</p>
        </section>

        <section class="mid">
            <!-- SKRYPT 2 -->
        </section>

        <section class="right">
            <h3>Dodaj nową grę</h3>
            <form action="" method="post">
                <label for="nazwa">Nazwa </label><br>
                <input type="text" name="nazwa" id="nazwa"><br>
                <label for="opis">Opis </label><br>
                <input type="text" name="opis" id="opis"><br>
                <label for="cena">Cena </label><br>
                <input type="text" name="cena" id="cena"><br>
                <label for="zdjecie">Zdjęcie </label><br>
                <input type="text" name="zdjecie" id="zdjecie"><br>
                <button type="submit">Dodaj</button><br>

            </form>
        </section>
    </main>

    <footer>
        <form action="" method="post">
            <input type="text" name="id" id="id">
            <button type="submit">Pokaż opis</button>
        </form>
        <!-- SKRYPT 3 -->

    </footer>
</body>
</html>