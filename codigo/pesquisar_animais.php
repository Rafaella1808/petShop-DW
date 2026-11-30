<?php
if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar Animais</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
   <h2>Pesquisa de Animais</h2>

    <form action="pesquisar_animais.php">
        Nome: <br>
        <input type="text" name="valor" value="<?php echo $valor; ?>">
        <br><br>
        <input type="submit" value="Pesquisar">

        <br><br>
        <a href="tela_inicial.php">Voltar...</a>
    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = $_GET['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            // SELECT * FROM usuario WHERE nome LIKE "%z%" OR apelido LIKE "%z%";
            $sql = "SELECT * FROM animais WHERE nome LIKE ?";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "s", $valor);

            mysqli_stmt_execute($comando);
            $animal = mysqli_stmt_get_result($comando);

            while ($animais = mysqli_fetch_array($animal)) {
    ?>
                <div>
                    <p>Nome: <?php echo $animais['nome']; ?></p>
                    <p>Espécie: <?php echo $animais['especie']; ?></p>
                    <p>Raça: <?php echo $animais['raca']; ?></p>
                    <p>Idade: <?php echo $animais['idade']; ?></p>
                    <p>Sexo: <?php echo $animais['sexo']; ?></p>                  
                    <p>Dono: <?php echo $animais['idcliente']; ?></p>

                </div>
            <?php
            }
        } else {
            ?>
            <p>Digite algo para pesquisar</p>
        <?php
        }
    } else {
        $valor = "";
        ?>
        <p>Digite algo para pesquisar</p>
    <?php
    }
    ?>
</body>
</html>