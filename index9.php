<?php
	$item = $_POST["item"];
	session_start();
	$_SESSION["item"] = $item;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>9 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index10.php" method="post">
        <h1>Qual é a ordem correta de dificuldade dos modos de jogo?</h1>

        <img src="./imgs/Achievement_Still_Hungry.webp" alt="">

        <label>
            <input type="radio" name="modo" value="Mestre, Clássico, Perito ❌" required> Mestre, Clássico, Perito
        </label>

        <label>
            <input type="radio" name="modo" value="Clássico, Perito, Mestre ✅" required> Clássico, Perito, Mestre
        </label>

        <label>
            <input type="radio" name="modo" value="Novato, Veterano, Elite ❌" required> Novato, Veterano, Elite
        </label>

        <label>
            <input type="radio" name="modo" value="Fácil, Médio, Hardcore ❌" required> Fácil, Médio, Hardcore
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>