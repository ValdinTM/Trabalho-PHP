<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Questao 9</title>
</head>
<body>

<h1>Questao 9</h1>

<?php
function validarEmail($email) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Email valido";
    } else {
        return "Email invalido";
    }
}

$email = "teste@email.com"; // voce pode mudar aqui

echo validarEmail($email);
?>

<a href="Questao_10.php">Questao 10</a>

</body>
</html>