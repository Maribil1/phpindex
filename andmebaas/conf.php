<?php
$servernimi='localhost';
//$servernimi=' d141148.mysql.zonevs.eu';
//$parool='Konnagoole1!'
$kasutajanimi='Maribel';
$parool='suema1234';
$andmebaasinimi='mysql';
//$andmebaasinimi='d141148sd619734';
$yhendus= new mysqli($servernimi, $kasutajanimi, $parool, $andmebaasinimi);
$yhendus->set_charset("utf8");