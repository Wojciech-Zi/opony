<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="styl.css">
<title>OPONY</title>
</head>
<body>
<main>
<aside><?php
$polonczenie = mysqli_connect('localhost','root','','oponowy');
if (!$polonczenie) {
    die("Błąd połączenia z bazą danych: " . mysqli_connect_error());
};
$zapytanie = "SELECT producent, model, sezon, cena FROM opony;";
$wynik = mysqli_query($polonczenie, $zapytanie);
while ($wiersz = mysqli_fetch_assoc($wynik)) {
echo '<div class="opona">';
if ($wiersz['sezon'] == "letnia"){
echo '<img src="lato.png" alt="lato">';
} elseif ($wiersz['sezon'] == "zimowa"){
echo '<img src="zima.png" alt="zima">';
} elseif ($wiersz['sezon'] == "uniwersalna"){
echo '<img src="uniwer.png" alt="uniwersalna">';
}
echo '<h4>' . $wiersz['producent'] . ' ' . $wiersz['model'] . '</h4>';
echo '<h3>' . $wiersz['cena'] . ' zł</h3>';
echo '</div>';
}
mysqli_close($polonczenie);
?>
</aside>
<section id="uno"><img src="opona.png" alt="opona"><h2>Opona dnia</h2></section>
<section id="dos"><h2>Najnowsze zamówienie</h2></section>
</main>
<footer>Strone wykonał: 20</footer>
</body>
</html>