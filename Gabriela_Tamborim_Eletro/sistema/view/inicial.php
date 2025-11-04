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
        <title>Página Inicial - Loja de Eletrodomésticos</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            h1, h2, h3 { color: #333; }
            button { padding: 10px 20px; margin: 10px; background-color: #007bff; color: white; border: none; cursor: pointer; }
            button:hover { background-color: #0056b3; }
        </style>
    </head>
    <body>
        <h1>Página Inicial</h1>
        <h2>Loja de Eletrodomésticos</h2>
        <h3>Bem vindo, <?php echo $_SESSION['usuario']['USU_NOME']; ?>!</h3>
        <a href="cadastro_eletrodomestico.php"><button>Cadastro de Eletrodomésticos</button></a>
        <a href="gestao_estoque.php"><button>Gestão de Estoque</button></a>
        <a href="../controller/controller_usuario.php?acao=logout"><button>Logout</button></a>
    </body>
</html>
