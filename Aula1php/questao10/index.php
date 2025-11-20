<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
        $pessoa = [
            "nome"      => "Marcos",
            "idade"     => 20,
            "cidade"    => "Madalena",
            "profissao" => "Desenvolvedor "
        ];
        
        echo "<div class='resultado'>";
        echo "<h2>Dados da Pessoa:</h2>";

        echo "<pre>";

        foreach($pessoa as $chave => $valor){
            echo ucfirst($chave) . ": " . $valor . "\n";
        }
        
        echo "</pre>";

        echo "<hr>";

        echo "<pre>";
        print_r($pessoa);
        echo "</pre>";
        
        echo "</div>";

    ?> 
</body>
</html>