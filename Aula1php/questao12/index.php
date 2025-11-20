<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

    $texto_original = "MeU nOmE É CHIco.";

    echo "Texto Original: " . $texto_original . "<br><br>";

    $texto_maiusculo = strtoupper($texto_original);
    echo "Resultado de strtoupper(): " . $texto_maiusculo . "<br>";

    $texto_minusculo = strtolower($texto_original);
    echo "Resultado de strtolower(): " . $texto_minusculo . "<br>";
    
    $comprimento = strlen($texto_original);
    echo "Resultado de strlen(): $comprimento caracteres" . "<br>";

    $texto_substituido = str_replace("script", "programação", $texto_original);
    echo "Resultado de str_replace('script' por 'programação'): " . $texto_substituido . "<br>";

?>

</body>
</html>
