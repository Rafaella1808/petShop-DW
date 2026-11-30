<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro funcionario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastro de Funcionario</h1>
    
    <form action="salvar_funcionario.php" method="post">
        Nome: <br>
        <input type="text" name="nome"><br>
        
        Cargo: <br>
        <input type="text" name="cargo"><br>

        Email: <br>
        <input type="text" name="email"><br>

        Senha: <br>
        <input type="passaword" name="senha"><br>
 
        <a href="principal.php">Voltar</a>

        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>