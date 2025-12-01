<?php
require('conf.php');
//tabelist kustutamine
global $yhendus;
if(isset($_REQUEST["kustuta"])){

$kask=$yhendus->prepare('DELETE FROM loomad WHERE loomId=? ');
$kask->bind_param('i', $_REQUEST["kustuta"]);
$kask->execute();
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <title>Loomad SQL- andmebaasist</title>
    <link rel="stylesheet" href="andmebaasStyle.css">
</head>
<body>
<h1>Loomade tabeli sisu</h1>
<table>
    <tr>
        <td>Loomanimi</td>
        <td>Kaal</td>
        <td>Värv</td>
    </tr>

</body>
<?php
global $yhendus;
$kask=$yhendus->prepare("SELECT loomId, loomanimi, kaal, varv FROM loomad");
$kask->bind_result($loomId, $loomanimi, $kaal, $varv);
$kask->execute();

while($kask->fetch()){
    echo"<tr>";
    echo"<td bgcolor='$varv'>".$loomanimi."</td>";
    echo"<td>".$kaal."</td>";
    echo"<td>".$varv."</td>";
    echo"<td><a href='?kustuta=$loomId'>kustuta</a></td>";
    echo"</tr>";
}
?>
</table>
<a href="loomadelisamine.php">Lisa loom...</a>
</html>
