<?php
session_start();
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM cliente WHERE idcliente = ?";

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
    <title>editar cliente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Cliente</h1>

<form action="resultado_cliente.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
    Nome:<br>
    <input type="text" name="nome"
    value="<?php echo $l['nome']; ?>">
    <br><br>

    Telefone:<br>
    <input type="text" name="telefone"
    value="<?php echo $l['telefone']; ?>">
    <br><br>

    Email:<br>
    <input type="text" name="email"
    value="<?php echo $l['email']; ?>">
    <br><br>

    Endereço:<br>
    <input type="text" name="endereco"
    value="<?php echo $l['endereco']; ?>">
    <br><br>

    <input type="submit" value="Salvar alterações">
</form>

    <a href="listar_cliente.php">Voltar</a>
</body>
</html>