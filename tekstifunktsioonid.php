<?php
echo "<h2>Tekstifunktsioonid</h2>";
$tekst = 'Veebirakendus on arvutitarkvara programm';
echo $tekst; //näitab muutuja sisu
echo "<br>";
echo "Mitu sõna on lauses -str_word_count()=" . str_word_count($tekst). "tk";
echo "<br>";
echo "Kõik tähed muudab väiksemaks -strtolower()=" . strtolower($tekst);
echo '<br>';
echo "Kõik tähed muudab suuremaks -strtoupper()=" . strtoupper($tekst);
echo '<br>';
echo "Muudab teksti kõige esimese märgi suureks -ucfirst()=" . ucfirst(strtolower($tekst));
echo '<br>';
echo "Loeb kokku märkide arvu tekstis, ka tühikud ja kirjavahemärgid -strlen()=" . strlen($tekst);
echo '<br>';
echo "<h3>Teksti kärpimine</h3>";
$tekst2 = ' 	A woman should soften but not weaken a man   ';
echo "<pre>$tekst2</pre>";
echo "Eemaldab tühikud mõlemalt poolt -trim()="."<pre>".trim($tekst2)."</pre>"; //eemaldab tühikud mõlemalt poolt
echo "Eemaldab tühikud ainult vasakult -ltrim()=". "<pre>".ltrim($tekst2)."</pre>"; //eemaldab tühikud ainult vasakult
echo "Eemaldab tühikud ainult paremalt -rtrim()=". "<pre>".rtrim($tekst2)."</pre>"; //eemaldab tühikud ainult paremalt
echo '<br>';
echo "<h3>Tekst kui masiiv</h3>";
echo "<br>";
$tekst3 = 'All thinking men are atheists';
echo $tekst3;
echo "<br>";
echo "Saab tekstist mingi osa kätte -substr()=". substr($tekst3, 3, 5);	//saab tekstist mingi osa kätte- siin kolmas kuni viies täht
echo '<br>';
echo "Negatiivseid arve hakkatakse lugema lõppust -substr()=".substr($tekst3, 4, -13);
echo '<br>';
echo "Leiab mingi osa tekstist -stubstr()=".substr($tekst3, -8, 7);
echo '<br>';
echo '<br>';
echo "<h3>Tekstist otsimine</h3>";
$tekst4 = 'Happiness in intelligent people is the rarest thing I know.';
echo $tekst4;
echo "<br>";
$otsitav = 'in';
$leia_tekstist = "Leiab tekstist kindla sõna otsides soovitud asukohast ja annab selle asukoha -strpos()=". strpos($tekst4, $otsitav, 0);	//4
echo $leia_tekstist;
echo "<br>";
echo "<h3>Teksti asendamine</h3>";
$tekst5 = 'Pai papa, pane paadile punased purjed peale';
echo $tekst5;
echo "<br>";
$asendus = 'emme';
$otsitav_algus = 4;
$otsitav_pikkus = 4;
echo "Asendab sõnad teise sõnaga kasutades nelja parameetrit - substr_replace()=". substr_replace($tekst5, $asendus, $otsitav_algus, $otsitav_pikkus);
echo "<br>";
$tekst6 = 'Musta lehma saba musta lehma taga, valge lehma saba valge lehma taga';
echo $tekst6;
echo "<br>";
$otsi = 'lehm';
$asenda = 'koer';
echo "Asendab sõna tekstis kasutades kolme parameetrit -str_replace()=".str_replace($otsi, $asenda, $tekst6);
echo "<br>";
echo "<h2>Mõistatus arva ära Eesti linna nimi</h2>";
$linn="Viljandi";
echo "<ol><li>Linn algab ".substr($linn, 0,1)." tähega</li>";
echo "<li>Linn lõppeb ".substr($linn, 7,1)." tähega</li>";
echo "<li>Linna kolmas täht on:  ".substr($linn, 2,1)." </li></ol>";
?>
<form action="tekstifunktsioonid.php" method="post">
    <label for="linn">Sisesta linnanimi</label>
    <input type="text" id="linn" name="linn">
    <input type="submit" value="Kontrolli">
</form>
<?php
if(isset($_REQUEST["linn"])){
    if($_REQUEST["linn"]=="Viljandi"){
        echo "õige";
    }
    else{
        echo $_REQUEST["linn"]. " on vale";
    }

}
