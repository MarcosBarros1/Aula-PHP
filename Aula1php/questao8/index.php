<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Digite o raio do círculo e receba a área</h1>

    <form method="POST" action="">
        <label for="raio">Raio:</label><br>
        <input type="number" id="raio" name="raio" required><br><br>
        
        <input type="submit" value="Calcular">
    </form>

    <?php
        
        $raio = filter_input(INPUT_POST, 'raio', FILTER_SANITIZE_STRING);

        echo "<div class='resultado'>";
        echo "<h2> Resultado </h2>";
        echo "<hr>";
        
        $area = M_PI * ($raio * $raio);
        echo "<p>Área: " . number_format($area, 2) . "</p>";
        
        echo "</div>";

    ?>

</body>
</html>