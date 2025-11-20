<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

    class Carro {
        public $marca;
        public $modelo;
        public $cor;
        
        public function exibirDetalhes() {
            return "Marca: " . $this->marca . ", Modelo: " . $this->modelo . ", Cor: " . $this->cor . "<br>";
        }

        public function ligar() {
            return "O carro " . $this->modelo . " está ligando..." . "<br>";
        }
    }

    $meuCarro = new Carro();
    
    $meuCarro->marca = "Toyota";
    $meuCarro->modelo = "Corolla";
    $meuCarro->cor = "Prata";
    
    echo "Detalhes do Objeto \$meuCarro:" . "<br>";
    echo $meuCarro->exibirDetalhes();
    echo $meuCarro->ligar();

?>

</body>
</html>