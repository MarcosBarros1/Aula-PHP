<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

    $dado_global = "dado_global";
    

    function funcao_local_e_erro() {
        
        $dado_local_A = "dado_local_1.";
        
        echo "--- Executando Funcao 1 ---" . "<br>";
        echo "SUCESSO: Acesso ao \$dado_local_A: $dado_local_A" . "<br>";        
        echo "ERRO DE ESCOPO: Acesso direto ao \$dado_global: $dado_global" . "<br>"; 
    }

    function funcao_global_e_local_erro() {
        
        global $dado_global;
        
        echo "<br>" . "--- Executando Funcao 2 ---" . "<br>";

        echo "SUCESSO: Acesso ao \$dado_global (via 'global'): $dado_global" . "<br>";        
        echo "ERRO DE ESCOPO: Acesso à \$dado_local_A (da Função 1): $dado_local_A" . "<br>"; 
        $dado_local_B = "dado_local_2";
        echo "SUCESSO: Acesso ao \$dado_local_B: $dado_local_B" . "<br>";
    }


    echo "<h1>Questão 13: Demonstração de Escopo</h1>";

    funcao_local_e_erro();
    funcao_global_e_local_erro();

?>

</body>
</html>
