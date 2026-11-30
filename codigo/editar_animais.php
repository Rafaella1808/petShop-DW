<?php
session_start();
require_once "conexao.php";

$sql = "SELECT * FROM animais WHERE idanimais = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$l = mysqli_fetch_array($resultado);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>editar animais</title>
</head>
<body>
    <h1>Editar Animais</h1>

<form action="resultado_animais.php" method="post" enctype="multipart/form-data"> 

    Nome:<br>
    <input type="text" name="nome"
    value="<?php echo $l['nome']; ?>">
    <br><br>

    Especie:<br>
    <input type="text" name="especie"
    value="<?php echo $l['especie']; ?>">
    <br><br>

    Raça:<br>
    <input type="text" name="raca"
    value="<?php echo $l['raca']; ?>">
    <br><br>

    Idade:<br>
<input type="text" name="raca">
<br><br>

 
    Sexo:<br>
 <input type="radio" name="sexo" value="Feminino"> Feminino
    <br>

    <input type="radio" name="sexo" value="Masculino"> Masculino 
    <br> <br>

    Cliente:<br>
    <input type="" name="cliente">
    <br><br>

    <input type="submit" value="Salvar alterações">

</form>
    <br>
    <a href="tela_inicial.php">Voltar</a>
</body>
</html>