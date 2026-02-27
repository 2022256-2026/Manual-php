<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de edad</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body> 
    
<div >
    <form method="post" intro="intro.php">
        <label for="edad">Ingrese su edad:</label><br>
        <input type="number" name="edad" PLACEHOLDER="Escriba su edad">
        <br>
        <input type="submit" value="Calcular ">
 <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $edad = $_POST["edad"];
    
$dias = $edad * 365;
$horas = $dias * 24;
$minutos = $horas * 60;
$segundos = $minutos * 60;

echo "Usted ha vivido aproximadamente " ,
$dias, " días,<br> " ,
$horas, " horas,<br> ",
$minutos, " minutos y<br> " ,
$segundos," segundos<br>.";
}
?>


</div>
</body>
</html>