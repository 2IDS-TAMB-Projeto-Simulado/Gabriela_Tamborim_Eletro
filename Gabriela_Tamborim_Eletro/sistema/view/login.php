<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Login - Loja de Eletrodomésticos</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
            h1 { color: #333; }
            form { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 400px; margin: auto; }
            label { display: block; margin-bottom: 8px; }
            input[type="email"], input[type="password"] { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; }
            input[type="submit"] { background-color: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
            input[type="submit"]:hover { background-color: #0056b3; }
            .erro { color: red; font-weight: bold; }
        </style>
    </head>
    <body>
        <h1>Login - Loja de Eletrodomésticos</h1>
        <form action="../controller/controller_usuario.php" method="POST">
            <label>Email:</label>
            <input type="email" id="email" name="email" placeholder="Email..." required>

            <label>Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Senha..." required>

            <?php
                session_start();
                if(isset($_SESSION['erro_login'])){
                    echo "<div class='erro'>" . $_SESSION['erro_login'] . "</div>";
                    unset($_SESSION['erro_login']);
                }
            ?>

            <input type="submit" id="login" name="login" value="Acessar">
        </form>
    </body>
</html>
