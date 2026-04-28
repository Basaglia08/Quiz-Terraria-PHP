<?php
	$nome = $_POST["nome"];
	session_start();
	$_SESSION["nome"] = $nome;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>2 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index3.php" method="post">
        <h1>Qual item é necessário para invocar o chefe "Olho de Cthulhu" manualmente?</h1>

        <img src="./imgs/Achievement_Eye_on_You.webp" alt="olho">
        <label>
            <input type="radio" name="olhocthulhu" value="Lente Suspeita ❌" required> Lente Suspeita
        </label>

        <label>
            <input type="radio" name="olhocthulhu" value="Olho de Aparência Suspeita ✅" required> Olho de Aparência Suspeita
        </label>

        <label>
            <input type="radio" name="olhocthulhu" value="Coração de Cristal ❌" required> Coração de Cristal
        </label>

        <label>
            <input type="radio" name="olhocthulhu" value="Coroa de Platina ❌" required> Coroa de Platina
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>