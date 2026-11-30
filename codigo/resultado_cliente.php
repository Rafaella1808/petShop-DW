<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email= $_POST['email'];
$endereco = $_POST['endereco'];

$sql = "UPDATE cliente SET nome = ?, telefone = ?, email = ?, endereco = ? WHERE idcliente = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ssssi", $nome, $telefone, $email, $endereco, $id);
mysqli_stmt_execute($comando);
header("location: listar_cliente.php");

exit;
?>