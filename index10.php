<?php
	$modo = $_POST["modo"];
	session_start();
	$_SESSION["modo"] = $modo;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>10 Página com Session</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <form action="index11.php" method="post">
        <h1>Qual chefe é necessário derrotar para liberar o modo "Hardmode" (Modo Difícil) no Terraria?</h1>

        <img src="./imgs/Achievement_You_Can_Do_It!.webp" alt="">

        <label>
            <input type="radio" name="bosshardcore" value="Olho de Cthulhu (Eye of Cthulhu) ❌" required> Olho de Cthulhu (Eye of Cthulhu)
        </label>

        <label>
            <input type="radio" name="bosshardcore" value="Esqueletron (Skeletron) ❌" required> Esqueletron (Skeletron)
        </label>

        <label>
            <input type="radio" name="bosshardcore" value="Parede de Carne (Wall of Flesh) ✅" required> Parede de Carne (Wall of Flesh)
        </label>

        <label>
            <input type="radio" name="bosshardcore" value="Plantera ❌" required> Plantera
        </label>


        <p><input type="submit" value="Próximo"></p>
    </form>
</body>
</html>