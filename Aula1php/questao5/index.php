<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
 <h1>Cálculos</h1>

    	<form method="POST" action="">
        <label for="num1">Número 1:</label><br>
        <input type="number" id="num1" name="num1" required><br><br>
        
        <label for="num2">Número 2:</label><br>
        <input type="number" id="num2" name="num2" required><br><br>
        
        <input type="submit" value="Enviar Variáveis">
    </form>

    <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $num1 = filter_input(INPUT_POST, 'num1', FILTER_SANITIZE_STRING);
            $num2 = filter_input(INPUT_POST, 'num2', FILTER_SANITIZE_NUMBER_INT);

            echo "<div class='resultado'>";
            echo "<h2> Resultados </h2>";
            echo "<hr>";
            
            echo "<p><strong>Subtração: </strong> " . ($num1-$num2) . "</p>";
            echo "<p><strong>Soma: </strong> " . ($num1+$num2) . "</p>";
            echo "<p><strong>Multiplicação: </strong> " . ($num1*$num2) . "</p>";
            echo "<p><strong>Divisão: </strong> " . ($num1/$num2) . "</p>";
            echo "<p><strong>Módulo: </strong> " . ($num1%$num2) . "</p>";
            
            echo "</div>";
        }

    ?> 
</body>
</html>