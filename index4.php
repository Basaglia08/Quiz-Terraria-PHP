<?php
	$raroinimigo = $_POST["raroinimigo"];
	session_start();
	$_SESSION["raroinimigo"] = $raroinimigo;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>4 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index5.php" method="post">
        <h1>O que acontece com o mundo após a derrota da Parede de Carne (Wall of Flesh)?</h1>

        <img src="./imgs/Achievement_It's_Hard!.webp" alt="zerado">

        <label>
            <input type="radio" name="posgame" value="O mundo é apagado ❌" required> O mundo é apagado
        </label>

        <label>
            <input type="radio" name="posgame" value="O jogo acaba ❌" required> O jogo acaba
        </label>

        <label>
            <input type="radio" name="posgame" value="O mundo muda permanentemente para o Modo Difícil (Hardmode) ✅" required> O mundo muda permanentemente para o Modo Difícil (Hardmode)
        </label>

        <label>
            <input type="radio" name="posgame" value="O tempo para de passar ❌" required> O tempo para de passar
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>