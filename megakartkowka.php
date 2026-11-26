
<!-- KW1:
SELECT nazwa, miasto from dostawcy
where nazwa like 'F%'and (miasto = "Gdańsk" or miasto = "Kraków")
ORDER BY miasto asc, nazwa asc; -->

<!-- KW2:
SELECT nazwa, miasto, count(*) as liczba_dostawcow from dostawcy
GROUP BY miasto
ORDER BY liczba_dostawcow desc; -->

<!-- KW3:
SELECT nazwa, pozycjezamowien.ilosc as liczba_sztuk from produkty
join pozycjezamowien
on produkty.id_produktu = pozycjezamowien.id_produktu
where pozycjezamowien.id_zamowienia = 6; -->




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- skrypt1 -->
    <?php
        $connect = mysqli_connect('localhost', 'root', '', 'sklep');
        $zapytanie1 = "SELECT nazwa, miasto, count(*) as liczba_dostawcow from dostawcy
                        GROUP BY miasto
                        ORDER BY liczba_dostawcow desc;";
        $wynik1 = mysqli_query($connect,$zapytanie1);
        echo "
            <table>
                <tr>
                    <th>Miasto</th>
                    <th>liczba_dostawcow</th>
                </tr>";

            $suma = 0;
            
            while($element = mysqli_fetch_array($wynik1)){
                echo "
                    <tr>
                        <td>{$element['miasto']}</td>
                        <td>{$element['liczba_dostawcow']}</td>
                    </tr>

                
                ";
                $suma += $element['liczba_dostawcow'];
            }
            echo "</table>";
            echo "Suma dostaw: ".$suma; 

    ?>

    <!-- skrypt2 -->
    <?php
        $connect = mysqli_connect('localhost', 'root', '', 'sklep');
        $zapytanie2 = "SELECT nazwa, miasto from dostawcy
                        where nazwa like 'F%'and (miasto = 'Gdańsk' or miasto = 'Kraków')
                        ORDER BY miasto asc, nazwa asc;";
        $wynik2 = mysqli_query($connect,$zapytanie2);
        if(isset($wynik2)){
            echo "<ol>";
                while($element = mysqli_fetch_array($wynik2)){
                    echo "
                    <li>
                    {$element['nazwa']}
                    {$element['miasto']}
                    </li>
                    ";

                }

            
            echo "</ol>";
        }
        else{
            echo "Brak dostawcow spełniających kryteria";
        }
    ?>

    <!-- skrypt3 -->
    <form action="megakartkowka.php" method="POST">
        <p>
            <label for="numer">Numer id_zamowienia</label>
            <input type="number" name="numer" id="numer">
        </p>
        <p>
            <button type="button">Szukaj</button>
        </p>
    </form>

    <?php
        $zapytanie3 = "SELECT nazwa, pozycjezamowien.ilosc as liczba_sztuk from produkty
                        join pozycjezamowien
                        on produkty.id_produktu = pozycjezamowien.id_produktu
                        where pozycjezamowien.id_zamowienia = {$_POST['numer']};";

        $wynik3 = mysqli_query($connect,$zapytanie3);
        
        while($element = mysqli_fetch_array($wynik3)){
            echo "
                {$element['nazwa']}
                {$element['liczba_sztuk']}<br>
            ";
        
        }
    ?>

    <?php
        mysqli_close($connect);
    ?>
</body>
</html>