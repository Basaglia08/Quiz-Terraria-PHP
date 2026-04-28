<?php
	$bioma = $_POST["bioma"];
	session_start();
	$_SESSION["bioma"] = $bioma;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>8 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index9.php" method="post">
        <h1>O que acontece se você jogar um item no "Shimmer" (Brilho)?</h1>

        <img src="./imgs/Achievement_Gelatin_World_Tour.webp" alt="">

        <label>
            <input type="radio" name="item" value="O item é destruído ❌" required> O item é destruído
        </label>

        <label>
            <input type="radio" name="item" value="O item se transforma em lixo ❌" required> O item se transforma em lixo
        </label>

        <label>
            <input type="radio" name="item" value="O item é transmutado em outro item ✅" required> O item é transmutado em outro item
        </label>

        <label>
            <input type="radio" name="item" value="Nada acontece ❌" required> Nada acontece
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>