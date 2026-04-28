<?php
	$posgame = $_POST["posgame"];
	session_start();
	$_SESSION["posgame"] = $posgame;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>5 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index6.php" method="post">
        <h1>Quantos de vida máxima um jogador pode ter usando Cristais de Vida (Life Crystals) no pré-Hardmode?</h1>

        <img src="./imgs/Achievement_Get_a_Life.webp" alt="vida">
        <label>
            <input type="radio" name="vidafull" value="200 ❌" required> 200
        </label>

        <label>
            <input type="radio" name="vidafull" value="300 ❌" required> 300
        </label>

        <label>
            <input type="radio" name="vidafull" value="400 ✅" required> 400
        </label>

        <label>
            <input type="radio" name="vidafull" value="500 ❌" required> 500
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>