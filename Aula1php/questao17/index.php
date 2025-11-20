<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

    $booleana_true = true;
    $booleana_false = false;

    echo "\$booleana_true = " . var_export($booleana_true, true) . "<br>"; 
    
    $int_true = (int)$booleana_true;
    $int_false = (int)$booleana_false;
    
    echo "<h3>Conversão para (int):</h3>";
    echo "TRUE convertido para int: " . $int_true . "<br>";
    echo "FALSE convertido para int: " . $int_false . "<br>";
    
    echo "<br>";

    $string_true = (string)$booleana_true;
    $string_false = (string)$booleana_false;
    
    echo "<h3>Conversão para (string):</h3>";
    echo "TRUE convertido para string: '" . $string_true . "' (Tamanho: " . strlen($string_true) . " caractere)" . "<br>";
    echo "FALSE convertido para string: '" . $string_false . "' (Tamanho: " . strlen($string_false) . " caracteres)" . "<br>";
    
    echo "<br>";

    $float_true = (float)$booleana_true;
    $float_false = (float)$booleana_false;

    echo "<h3>Conversão para (float):</h3>";
    echo "TRUE convertido para float: " . $float_true . "<br>";
    echo "FALSE convertido para float: " . $float_false . "<br>";
    
?>

</body>
</html>