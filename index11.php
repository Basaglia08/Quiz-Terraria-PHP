<?php
	$bosshardcore = $_POST["bosshardcore"];
	session_start();
	$_SESSION["bosshardcore"] = $bosshardcore;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>9 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index12.php" method="post">
        <h1>Qual é a maneira correta de obter o item "Código 2" (Code 2) no Terraria?</h1>

        <img src="./imgs/Achievement_Til_Death....webp" alt="">

        <label>
            <input type="radio" name="code2" value="Encontrar em baús de Ouro na masmorra ❌" required> Encontrar em baús de Ouro na masmorra
        </label>

        <label>
            <input type="radio" name="code2" value="Comprar do Caixeiro-viajante após derrotar um chefe mecânico ✅" required> Comprar do Caixeiro-viajante após derrotar um chefe mecânico
        </label>

        <label>
            <input type="radio" name="code2" value="Criar com Lingotes de Clorofita na Bigorna de Mitril ❌" required> Criar com Lingotes de Clorofita na Bigorna de Mitril
        </label>

        <label>
            <input type="radio" name="code2" value="Drop raro do Mago na Masmorra ❌" required> Drop raro do Mago na Masmorra
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>