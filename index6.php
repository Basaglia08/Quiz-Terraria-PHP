<?php
	$vidafull = $_POST["vidafull"];
	session_start();
	$_SESSION["vidafull"] = $vidafull;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>6 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index7.php" method="post">
        <h1>Qual destes NPCs não vende itens, mas oferece um serviço de limpeza?</h1>

            <label>
                <input type="radio" name="npc" value="Mercador ❌" required> <img src="./imgs/Merchant.png" alt=""> Mercador
            </label>
            <label>
                <input type="radio" name="npc" value="Pintor ❌" required> <img src="./imgs/Painter.webp" alt=""> Pintor
            </label>
            <label>
                <input type="radio" name="npc" value="Enfermeira ✅" required> <img src="./imgs/Enfermeira.png" alt=""> Enfermeira
            </label>
            <label>
                <input type="radio" name="npc" value="Garota Festeira ❌" required> <img src="./imgs/Party_Girl.png" alt=""> Garota Festeira
            </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>