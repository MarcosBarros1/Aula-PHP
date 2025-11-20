<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

    $var_nao_definida;
    $var_null = null;
    $var_string_vazia = "";
    $var_zero_int = 0;
    $var_zero_string = "0";
    $var_valor = "Algum valor";
    
    echo "<h2>Análise de Variáveis:</h2>" . "<br>";
    
    function testar_variavel($nome, $variavel) {
        $esta_definida = isset($variavel) ? "TRUE" : "FALSE";
        $esta_vazia = empty($variavel) ? "TRUE" : "FALSE";
        
        echo "Variável: \$" . $nome . "<br>";
        echo "  - isset(): " . $esta_definida . "<br>";
        echo "  - empty(): " . $esta_vazia . "<br>";
    }
    
    
    testar_variavel("var_null", $var_null); 
    echo "<br>";

    testar_variavel("var_string_vazia", $var_string_vazia); 
    echo "<br>";

    testar_variavel("var_zero_int", $var_zero_int);
    echo "<br>";

    testar_variavel("var_zero_string", $var_zero_string); 
    echo "<br>";

    testar_variavel("var_valor", $var_valor);

?>

</body>
</html>