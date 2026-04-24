<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Questao 10</title>
</head>
<body>

<h1>Questao 10</h1>

<?php
$numeros = [1, 2, 3, 4, 5];

// funcao lambda (arrow function)
$dobro = array_map(fn($n) => $n * 2, $numeros);

// exibindo resultado
foreach ($dobro as $valor) {
    echo "$valor <br>";
}
?>

<a href="index.php">index.php</a>

</body>
</html>