<?php
require_once "./../controller/controller_doces.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Editar Doce</title>
    </head>
    <body>
        <h1>Editar Doce</h1>
        <form action="" method="POST">
            <label>Titulo:</label>
            <br>
            <input type="text" id="titulo" name="titulo" value="<?php echo $doce_editar["DOCE_TITULO"]; ?>" required>

            <br>
            <br>

            <label>Descrição:</label>
            <br>
            <input type="text" id="descricao" name="descricao" value="<?php echo $doce_editar["DOCE_DESCRICAO"]; ?>" required>

            <br>
            <br>

            <label>Autor:</label>
            <br>
            <input type="text" id="autor" name="autor" value="<?php echo $doce_editar["DOCE_AUTOR"]; ?>" required>

            <br>
            <br>

            <input type="submit" id="editar_doce" name="editar_doce" value="Salvar Alterações">
        </form>
        <br>
        <a href="inicial.php"><button>Voltar</button></a>
    </body>
</html>