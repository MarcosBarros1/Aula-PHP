<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    $string = "123";
    $inteiro = intval($string);
    $string = "123.45";
    $flutuante = (float) $string;
    $string = "1";
    $booleano = (bool) $string; // Retorna true

    $string = "0";
    $booleano = (bool) $string; // Retorna false

    echo "<pre>";
    echo "numero: $string\n";
    echo "numero: $inteiro\n";
    echo "numero: $flutuante\n";
    echo "numero: $booleano\n";
    echo "</pre>";
    ?>
   

</body>
</html>