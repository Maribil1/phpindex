<?php
require ('conf.php');
//lisamine
global $yhendus;
if(isset($_Request['loomanimi']) && $_Request['loomanimi']!==0){
$kask=$yhendus->prepare("Insert into loomad(loomanimi, kaal, varv)values(?,?,?)");
$kask->bind_param('sis', $_Request['loomanimi'], $_Request['kaal'], $_Request['varv']);
$kask->execute();
header('Location:loomadekuvamine.php');
}
//i = int s=string
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <title>Looma lisamine SQL tabeli sisse</title>
</head>
<body>
<h1>Looma lisamine</h1>
<form action="" name="loom">
    <label for="loomanimi">Sisesta looma nimi</label>
    <input type="text" name="loomanimi" id="loomanimi">
    <br>
    <label for="kaal">Sisesta looma nimi</label>
    <input type="number" name="kaal" id="kaal">kg
    <br>
    <label for="varv">Sisesta looma nimi</label>
    <input type="color" name="varv" id="varv">
    <br>
    <input type="submit" value="Lisa">
</form>
</body>

</html>
