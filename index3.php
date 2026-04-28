<?php
	$olhocthulhu = $_POST["olhocthulhu"];
	session_start();
	$_SESSION["olhocthulhu"] = $olhocthulhu;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>3 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index4.php" method="post">
        <h1>Qual item é considerado um dos mais raros de obter de inimigos comuns, com 0,01% de chance de queda?</h1>

        <img src="./imgs/Achievement_Slippery_Shinobi.webp" alt="slime">
        <label>
            <input type="radio" name="raroinimigo" value="Cajado de Lodo (Slime Staff) ✅" required> Cajado de Lodo (Slime Staff)
        </label>

        <label>
            <input type="radio" name="raroinimigo" value="Moeda da Sorte ❌" required> Moeda da Sorte
        </label>

        <label>
            <input type="radio" name="raroinimigo" value="Espada Encantada ❌" required> Espada Encantada
        </label>

        <label>
            <input type="radio" name="raroinimigo" value="Espelho Mágico ❌" required> Espelho Mágico
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>