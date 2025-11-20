<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

    function contar_chamadas() {
        
        static $estatica = 0; 
        
        $normal = 0;
        
        $estatica++;
        $normal++; 
        
        echo "Chamada: \$estatica = $estatica | \$normal = $normal" . "<br>";
    }

    echo "<h1>Questão 14: Variável Estática</h1>" . "<br>";
    
    echo "Primeira Chamada:" . "<br>";
    contar_chamadas(); 
    
    echo "Segunda Chamada:" . "<br>";
    contar_chamadas(); 
    
    echo "Terceira Chamada:" . "<br>";
    contar_chamadas(); 
?>

</body>
</html>