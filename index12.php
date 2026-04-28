<?php
	$code2 = $_POST["code2"];
	session_start();
	$_SESSION["code2"] = $code2;

    $pontos = 0;

if($_SESSION["olhocthulhu"] == 'Olho de Aparência Suspeita ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["raroinimigo"] == 'Cajado de Lodo (Slime Staff) ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["posgame"] == 'O mundo muda permanentemente para o Modo Difícil (Hardmode) ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["vidafull"] == '400 ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["npc"] == 'Enfermeira ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["bioma"] == 'Selva Subterrânea ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["item"] == 'O item é transmutado em outro item ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["modo"] == 'Clássico, Perito, Mestre ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["bosshardcore"] == 'Parede de Carne (Wall of Flesh) ✅') {
    $pontos = $pontos + 1;
}
if($_SESSION["code2"] == 'Comprar do Caixeiro-viajante após derrotar um chefe mecânico ✅') {
    $pontos = $pontos + 1;
}
if($pontos == 0){
    $porc = '0%';
}
if($pontos == 1){
    $porc = '10%';
}
if($pontos == 2){
    $porc = '20%';
}
if($pontos == 3){
    $porc = '30%';
}
if($pontos == 4){
    $porc = '40%';
}
if($pontos == 5){
    $porc = '50%';
}
if($pontos == 6){
    $porc = '60%';
}
if($pontos == 7){
    $porc = '70%';
}
if($pontos == 8){
    $porc = '80%';
}
if($pontos == 9){
    $porc = '90%';
}
if($pontos == 10){
    $porc = '100%';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório dos Resultados</title>
    <link rel="stylesheet" href="css/stylefinal.css">
</head>
<body>
    <div class="container">
        <h2 id="rela">Relatório dos Resultados</h2>
        <p id="per">Pergunta 1: <span class="value"><?php echo $_SESSION["olhocthulhu"]." "; ?></span></p>
        <p id="per">Pergunta 2: <span class="value"><?php echo $_SESSION["raroinimigo"]." "; ?></span></p>
        <p id="per">Pergunta 3: <span class="value"><?php echo $_SESSION["posgame"]." "; ?></span></p>
        <p id="per">Pergunta 4: <span class="value"><?php echo $_SESSION["vidafull"]." "; ?></span></p>
        <p id="per">Pergunta 5: <span class="value"><?php echo $_SESSION["npc"]." "; ?></span></p>
        <p id="per">Pergunta 6: <span class="value"><?php echo $_SESSION["bioma"]." "; ?></span></p>
        <p id="per">Pergunta 7: <span class="value"><?php echo $_SESSION["item"]." "; ?></span></p>
        <p id="per">Pergunta 8: <span class="value"><?php echo $_SESSION["modo"]." "; ?></span></p>
        <p id="per">Pergunta 9: <span class="value"><?php echo $_SESSION["bosshardcore"]." "; ?></span></p>
        <p id="per">Pergunta 10: <span class="value"><?php echo $_SESSION["code2"]." "; ?></span></p>
        <p >Resultado: <span><?php echo $pontos ?></span></p>
        <p>Porcentagem: <span><?php echo $porc ?></span></p>
        <p><a href="index.php" style="color: #e74c3c; text-decoration: none; font-weight: bold;">Tentar Novamente?</a></p>
    </div>
</body>
</html>
