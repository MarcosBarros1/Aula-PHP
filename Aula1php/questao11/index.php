<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

    $turma = [
        
        "Kayron" => [
            "Matemática" => 8.5,
            "Português"  => 7.0,
            "Ciências"   => 9.0
        ],
        
        "Francisco" => [
            "História" => 10.0,
            "Português"  => 7.5,
            "Ciências"   => 8.0
        ],
        
        "Mário" => [
            "Matemática" => 9.5,
            "Português"  => 8.0,
            "Ciências"   => 7.5
        ]
    ];


    $aluno_selecionado = "Kayron";
    $disciplina_selecionada = "Português";

    $nota = $turma[$aluno_selecionado][$disciplina_selecionada];

    echo "A nota de $disciplina_selecionada do aluno $aluno_selecionado é: $nota\n";
    
?>
</body>
</html>
