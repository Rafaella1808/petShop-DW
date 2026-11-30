<?php
session_start();
require_once "conexao.php";

$id = $_GET['id'];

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
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Animais</h1>

<form action="resultado_animais.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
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
    <input type="text" name="idade"
    value="<?php echo $l['idade']; ?>">
    <br><br>

 
    Sexo:<br>
    <input type="radio" name="sexo" value="Feminino"> Feminino
    <br>

    <input type="radio" name="sexo" value="Masculino"> Masculino 
    <br> <br>

    Cliente:
    <br>
    <select name="idcliente">
        <?php
        require_once "conexao.php";
        $sql = "SELECT * FROM cliente";
        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);
        while ($linha = mysqli_fetch_array($resultados)) {
            $idcliente = $linha['idcliente'];
            $nome = $linha['nome'];
            echo "<option value='$idcliente'>$nome</option>";
        }
        ?> 
    </select>
    <br> <br>


    Foto atual:<br>
    <img src="<?php echo htmlspecialchars($l['foto']); ?>"
        width="150" alt="Foto atual do animal">
    <br><br>
    Escolher nova foto:<br>
    <input type="file" name="foto" accept="image/*">
    <br><br>

    <input type="submit" value="Salvar alterações">

</form>
    <br>
    <a href="tela_inicial.php">Voltar</a>
</body>
</html>