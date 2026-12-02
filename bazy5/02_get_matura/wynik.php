<?php
$link = new mysqli('localhost', 'root', '', 'matura');

$id_g = $_GET['student-id'] ?? NULL;
$name_g = $_GET['name'] ?? NULL;
$last_name_g = $_GET['last-name'] ?? NULL;

if ($id_g && $name_g && $last_name_g){
   
    $sql = "SELECT rok, sesja, przedmiot, punkty
    FROM arkusz INNER JOIN wynik ON arkusz.symbol=wynik.symbol
    WHERE maturzysta_id = $id_g";
    $result = $link->query($sql);
    $results_g = $result->fetch_all(1);
}


?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matura</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>System informacji dla maturzystów</h1>
    </header>
    
    <main>

    <aside>
        <img src="ma.jpg" alt="Matura">
        <img src="tu.jpg" alt="Matura">
        <img src="ra.jpg" alt="Matura">
    </aside>

    <section class="first">
        <!-- SKRYPT 3 -->
        <!-- echo "<h3>{['rok']} {['sesja']}</h3>
            <p>{['przedmiot']}: {['punkty']}</p>" -->
        <?php
        if ($id_g && $name_g && $last_name_g){
        echo "<h2>{$name_g} {$last_name_g}</h2>";

            foreach ($results_g as $result_g)
                echo "<h3>{$result_g['rok']} {$result_g['sesja']}</h3>
                <p>{$result_g['przedmiot']}: {$result_g['punkty']}</p>";
        }
        ?>
    </section>

    <section class="second">
        <div class="class">
            <h4>Przedmioty</h4>
            <!-- SKRYPT 1 -->
        </div>
        <div class="class"><h4>Lata</h4>
            <!-- SKRYPT 1 -->
        </div>
        <div class="class"><h4>Najlepszy wynik:</h4>
            <!-- SKRYPT 1 -->
        </div>
        <div class="class"><h4>Najgorszy wynik:</h4>
            <!-- SKRYPT 1 -->
        </div>
    </section>
    </main>

    <footer>Stronę wykonał:q8w9u318932y1enwqe8912he</footer>
</body>
</html>

<?php
$link->close();
?>