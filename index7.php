<?php
	$npc = $_POST["npc"];
	session_start();
	$_SESSION["npc"] = $npc;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>7 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index8.php" method="post">
        <h1>Qual bioma é conhecido por ter inimigos muito fortes no subsolo e ser essencial para o progresso?</h1>

        <img src="./imgs/Achievement_Worm_Fodder.webp" alt="">

        <label>
            <input type="radio" name="bioma" value="Floresta ❌" required> Floresta
        </label>

        <label>
            <input type="radio" name="bioma" value="Selva Subterrânea ✅" required> Selva Subterrânea
        </label>

        <label>
            <input type="radio" name="bioma" value="Neve ❌" required> Neve
        </label>

        <label>
            <input type="radio" name="bioma" value="Oceano ❌" required> Oceano
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>