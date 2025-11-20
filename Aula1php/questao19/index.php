<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
        $num1 = 10;
        $num2 = 5;


        echo "<pre>";

            print "Números: $num1 e $num2\n";
            echo "<br>";
            echo "<br>";

            print "$num1 > $num2\n";
            var_dump($num1>$num2);
            echo "<br>";
        
            print "$num1 < $num2\n";
            var_dump($num1<$num2);
            echo "<br>";

            print "$num1 >= $num2\n";
            var_dump($num1>=$num2);
            echo "<br>";

            print "$num1 <= $num2\n";
            var_dump($num1<=$num2);
            echo "<br>";

            print "$num1 % $num2\n";
            var_dump($num1%$num2);

        
        echo "</pre>";

    ?>  
</body>
</html>