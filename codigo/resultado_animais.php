<?php
session_start();
require_once "conexao.php";

// if (!isset($_SESSION['idaniamis'])) {
//     header("Location: index.php");
//     exit;
// }

$id = $_GET['id'];
$nome = $_POST['nome'];
$especie = $_POST['especie'];
$raca = $_POST['raca'];
$idade = $_POST['idade'];
$sexo = $_POST['sexo'];
$idcliente = $_POST['idcliente'];

$sql2 = "SELECT * FROM animais WHERE idanimais = ?";

$comando2 = mysqli_prepare($conexao, $sql2);

mysqli_stmt_bind_param($comando2, "i", $id);

mysqli_stmt_execute($comando2);

$resultado = mysqli_stmt_get_result($comando2);

$l = mysqli_fetch_array($resultado);


if ($_FILES['foto']['name'] != "") {

    $nome_arquivo = $_FILES['foto']['name'];

    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "foto_animais/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);

    $foto = $novo_nome;

} else {
      $foto = $l['foto'];

}


$sql = "UPDATE animais SET nome = ?, especie = ?, raca = ?, idade = ?, sexo = ?, foto = ?, idcliente = ? WHERE idanimais = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssissii", $nome, $especie, $raca, $idade, $sexo, $nome_arquivo, $idcliente, $id);

mysqli_stmt_execute($comando);

header("location: listar_animais.php");

exit;
?>