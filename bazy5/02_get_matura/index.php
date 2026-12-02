<?php
$link= new mysqli('localhost', 'root', '', 'matura');

$sql = "SELECT DISTINCT przedmiot
FROM arkusz";
$result=$link->query($sql);
$subjects = $result->fetch_all(1);

$sql = "SELECT MIN(rok) AS najstarszy, MAX(rok) AS najmlodszy
FROM arkusz";
$result = $link->query($sql);
$years = $result->fetch_assoc();

$sql= "SELECT id, imie, nazwisko
FROM maturzysta
WHERE szkola = 'T3'
GROUP BY nazwisko";
$result = $link->query($sql);
$students = $result->fetch_all(1);

$sql = "SELECT maturzysta_id, AVG(punkty) AS Wynik
FROM wynik
GROUP BY maturzysta_id
ORDER BY Wynik DESC
LIMIT 1";
$result = $link->query($sql);
$best = $result->fetch_assoc();

$sql = "SELECT maturzysta_id, AVG(punkty) AS Wynik
FROM wynik
GROUP BY maturzysta_id
ORDER BY Wynik ASC
LIMIT 1";
$result = $link->query($sql);
$worst = $result->fetch_assoc();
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
        <h3>Wybierz ucznia z listy: </h3>
        <!-- SELECT id, imie, nazwisko -->
        <!-- SKRYPT 2 -->
        <!-- <a href='wynik.php?student-id={id}&name={imie}&last-name={nazwisko}'>{id}.{imie} {nazwisko}</a><br> -->
        <?php
        foreach ($students as $student){
            echo "<a href='wynik.php?student-id={$student['id']}&name={$student['imie']}&last-name={$student['nazwisko']}'>{$student['id']}.{$student['imie']} {$student['nazwisko']}</a><br>";
        }
        ?>
    </section>

    <section class="second">
        <div class="class">
            <h4>Przedmioty</h4>
            <!-- SKRYPT 1 -->
            <?php
            foreach ($subjects as $subject){
                echo "{$subject['przedmiot']} ";
            }
            ?>
            <!-- echo "subject "; -->
        </div>
        <div class="class"><h4>Lata</h4>
            <!-- SKRYPT 1 -->
            <!-- echo "najstarszy - najmłodszy"; -->
            <?php
            
            echo "{$years['najstarszy']} - {$years['najmlodszy']}";
            

            ?>
        </div>
        <div class="class"><h4>Najlepszy wynik:</h4>
            <!-- SKRYPT 1 -->
            <!-- echo "najlepszy{Wynik}%"; -->
            <?php
            echo "{$best['Wynik']}%";
            
            ?>
        </div>
        <div class="class"><h4>Najgorszy wynik:</h4>
            <!-- SKRYPT 1 -->
            <!-- echo "{Wynik}%"; -->
            <?php
            echo "{$worst['Wynik']}%";

            ?>
        </div>
    </section>
    </main>

    <footer>Stronę wykonał:q8w9u318932y1enwqe8912he</footer>
</body>
</html>

<?php
$link->close();
?>