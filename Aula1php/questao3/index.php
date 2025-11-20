<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    echo "<pre>";
    $nome = "Mundo";

    // Com aspas duplas: a variável é interpretada
    echo "Olá, $nome!\n"; 

    

    // Com aspas simples: a variável não é interpretada
    echo 'Olá, $nome!';

    ?>
   

</body>
</html>