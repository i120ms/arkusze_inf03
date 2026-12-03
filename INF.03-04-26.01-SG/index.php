<?php
$polaczenie = mysqli_connect('localhost', 'root', '', 'matura');

function skrypt($div){
    global $polaczenie;

    if ($div == 1){
        $zapytanie = "SELECT DISTINCT przedmiot FROM arkusz;";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while ($wiersz = mysqli_fetch_array($wynik)) {
            echo "{$wiersz['przedmiot']} ";
        }
    }
    elseif ($div == 2){
        $zapytanie = "SELECT MIN(rok), MAX(rok) FROM arkusz;";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        $wiersz = mysqli_fetch_array($wynik);

        echo "{$wiersz[0]} - {$wiersz[1]}";
    }
    elseif ($div == 3){
        $zapytanie = "SELECT maturzysta_id, AVG(punkty) AS Wynik
                      FROM wynik
                      GROUP BY maturzysta_id
                      ORDER BY Wynik DESC
                      LIMIT 1;";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        $wiersz = mysqli_fetch_array($wynik);

        echo "{$wiersz['Wynik']}%";
    }
    elseif ($div == 4){
        $zapytanie = "SELECT maturzysta_id, AVG(punkty) AS Wynik
                      FROM wynik
                      GROUP BY maturzysta_id
                      ORDER BY Wynik ASC
                      LIMIT 1;";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        $wiersz = mysqli_fetch_array($wynik);

        echo "{$wiersz['Wynik']}%";
    }
    elseif ($div == 5){
        $zapytanie = "SELECT id, imie, nazwisko
                      FROM maturzysta
                      WHERE szkola = 'T3'
                      ORDER BY nazwisko ASC;";
        $wynik = mysqli_query($polaczenie, $zapytanie);

        while ($wiersz = mysqli_fetch_array($wynik)) {
            echo "<a href='wynik.php?id={$wiersz['id']}&imie={$wiersz['imie']}&nazwisko={$wiersz['nazwisko']}'>
                  {$wiersz['id']}. {$wiersz['imie']} {$wiersz['nazwisko']}
                  </a><br>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Matura</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>System informacji dla maturzystów</h1>
    </header>
    <div id="container-row">
        <aside>
            <img src="ma.jpg" alt="Matura"><br>
            <img src="tu.jpg" alt="Matura"><br>
            <img src="ra.jpg" alt="Matura">
        </aside>
        <div id="container-column">
            <section>
                <h3>Wybierz ucznia z listy:</h3>
                <?php skrypt(5); ?>
            </section>
            <section>
                <div class="block">
                    <h4>Przedmioty</h4>
                    <?php skrypt(1); ?>
                </div>
                <div class="block">
                    <h4>Lata</h4>
                    <?php skrypt(2); ?>
                </div>
                <div class="block">
                    <h4>Najlepszy wynik</h4>
                    <?php skrypt(3); ?>
                </div>
                <div class="block">
                    <h4>Najgorszy wynik</h4>
                    <?php skrypt(4); ?>
                </div>
            </section>
        </div>
    </div>
    <footer>
        <p>Stronę wykonał: xxxxxx</p>
    </footer>
    <?php mysqli_close($polaczenie); ?>
</body>
</html>