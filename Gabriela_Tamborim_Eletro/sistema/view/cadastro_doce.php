<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">       
        <title>Cadastro de Doces</title>
    </head>
    <body>
        <h1>Cadastro de Doces</h1>
        <form action="./../controller/controller_doces.php" method="POST">
            <label>Título:</label>
            <br>
            <input type="text" id="titulo" name="titulo" placeholder="Título..." required>

            <br>
            <br>

            <label>Descrição:</label>
            <br>
            <input type="text" id="descricao" name="descricao" placeholder="Descricao..." required>

            <br>
            <br>

            <label>Autor:</label>
            <br>
            <input type="text" id="autor" name="autor" placeholder="Autor..." required>

            <br>
            <br>

            <input type="submit" id="cadastrar_doce" name="cadastrar_doce" value="Cadastrar">
        </form>
        <br>
        <a href="inicial.php"><button>Voltar</button></a>
    </body>
</html>