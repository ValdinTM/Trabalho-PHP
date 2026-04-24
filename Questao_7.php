<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Questao</title>
</head>
<body>

<H1> Questao 7 </H1>

<?php
$produtos = [
    "Feijao" => 7.99,
    "Arroz" => 22.49,
    "Farinha" => 4.49
];

$total = 0;

foreach ($produtos as $nome => $preco) {
    echo "$nome: R$ $preco <br>";
    $total += $preco;
}

echo "<br>Total: R$ $total";
?>

<a href="Questao_8.php">Questao 8</a>

</body>
</html>