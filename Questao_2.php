<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title> Questao 2 </title>
</head>
<body>
     <H1> Questao 2 </H1>
    <?php
    $num1 = 15;
    $num2 = 3;

    $soma = $num1 + $num2;
    $subtracao = $num1 - $num2;
    $multiplicacao = $num1 * $num2;

    echo "Soma: $soma <br>";
    echo "Subtracao: $subtracao <br>";
    echo "Multiplicacao: $multiplicacao <br>";

    if ($num2 != 0) {
        $divisao = $num1 / $num2;
        echo "Divisao: $divisao";
    } else {
        echo "Divisao: nao e possivel dividir por zero";
    }
    ?>
    <a href="Questao_3.php">Questao 3</a>
</body>
</html>