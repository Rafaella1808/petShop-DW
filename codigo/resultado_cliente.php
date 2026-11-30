<?php
require_once "conexao.php";

$id = $_GET['id'];
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email= $_POST['email'];
$endereco = $_POST['endereco'];

$sql2 = "SELECT * FROM cliente WHERE idcliente = ?";

$comando2 = mysqli_prepare($conexao, $sql2);

mysqli_stmt_bind_param($comando2, "i", $id);

mysqli_stmt_execute($comando2);

$resultado = mysqli_stmt_get_result($comando2);

$l = mysqli_fetch_array($resultado);


$sql = "UPDATE cliente SET nome = ?, telefone = ?, email = ?, endereco = ? WHERE idcliente = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ssssi", $nome, $telefone, $email, $endereco, $id);
mysqli_stmt_execute($comando);
header("location: listar_cliente.php");

exit;
?>