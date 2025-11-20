<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        echo "<pre>";

            $array = [0, 1, 2, 3, 4, 5];
            
            echo "<p>Array completo</p>";
            for($i = 0; $i < count($array); $i++){
                echo $array[$i] . "\n"; 
            }
        
            echo "<p>Índice 1, valor:</p>";
            echo $array[1];

        echo "</pre>";

    ?>
</body>
</html>