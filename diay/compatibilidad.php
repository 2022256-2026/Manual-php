<HTML>
<HEAD>
    <LINK REL="STYLESHEET" HREF="css/compatibilidad.css" TYPE="text/css">
    <TITLE>Compatibilidad de Nombres</TITLE>    
</HEAD>
 
<?php
$nombre1= "Jostin";
$nombre2= "Valeska";
$alias= "";
$porcentaje= 0;

$porcentaje += strlen($nombre1);
$porcentaje += strlen($nombre2);

if (str_contains(strtolower($nombre1), "a")) {
    $porcentaje += 15;
}

if (str_contains(strtolower($nombre2), "a")) {
    $porcentaje += 15;
}

$porcentaje += random_int(0, 30);


$alias = substr($nombre1, 0, 2) . substr($nombre2, 0, 2);


echo "Nombre Persona 1: " . $nombre1 . PHP_EOL;
echo "\nNombre Persona 2: " . $nombre2 . "\n";
echo "Alias de la pareja: " . $alias . "\n";
echo "Porcentaje de compatibilidad: " . $porcentaje . "%\n";

?>