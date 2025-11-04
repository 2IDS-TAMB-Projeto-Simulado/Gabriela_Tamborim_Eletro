<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../controller/controller_eletrodomesticos.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Cadastro de Eletrodomésticos</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
            form { margin-bottom: 20px; }
            input[type="text"], input[type="submit"] { padding: 8px; margin: 5px 0; }
            .edit-form { display: none; }
        </style>
    </head>
    <body>
        <h1>Cadastro de Eletrodomésticos</h1>

        <!-- Formulário de Cadastro -->
        <form action="../controller/controller_eletrodomesticos.php" method="POST" id="form-cadastro">
            <label>Nome:</label><br>
            <input type="text" name="nome" placeholder="Nome do eletrodoméstico..." required><br><br>

            <label>Descrição:</label><br>
            <input type="text" name="descricao" placeholder="Descrição..." required><br><br>

            <label>Fornecedor:</label><br>
            <input type="text" name="fornecedor" placeholder="Fornecedor..." required><br><br>

            <label>Categoria:</label><br>
            <input type="text" name="categoria" placeholder="Categoria..." required><br><br>

            <label>Potência:</label><br>
            <input type="text" name="potencia" placeholder="Potência..." required><br><br>

            <label>Consumo Energético:</label><br>
            <input type="text" name="consumo_energetico" placeholder="Consumo energético..." required><br><br>

            <label>Garantia:</label><br>
            <input type="text" name="garantia" placeholder="Garantia..." required><br><br>

            <label>Prioridade de Reposição:</label><br>
            <select name="prioridade_reposicao" required>
                <option value="Baixa">Baixa</option>
                <option value="Média">Média</option>
                <option value="Alta">Alta</option>
            </select><br><br>

            <input type="submit" name="cadastrar_eletrodomestico" value="Cadastrar">
        </form>

        <!-- Formulário de Busca -->
        <form action="" method="POST">
            <label>Buscar Eletrodoméstico:</label><br>
            <input type="text" name="campo" placeholder="Digite o nome...">
            <input type="submit" name="filtrar_eletrodomesticos" value="Buscar">
        </form>

        <!-- Tabela de Listagem -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Fornecedor</th>
                    <th>Categoria</th>
                    <th>Potência</th>
                    <th>Consumo Energético</th>
                    <th>Garantia</th>
                    <th>Prioridade</th>
                    <th>Estoque</th>
                    <th>Limite Mínimo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if(isset($resultados) && !empty($resultados)): ?>
                    <?php foreach($resultados as $eletro): ?>
                        <tr>
                            <td><?php echo $eletro['ELETRO_ID']; ?></td>
                            <td><?php echo $eletro['ELETRO_NOME']; ?></td>
                            <td><?php echo $eletro['ELETRO_DESCRICAO']; ?></td>
                            <td><?php echo $eletro['ELETRO_FORNECEDOR']; ?></td>
                            <td><?php echo $eletro['ELETRO_CATEGORIA']; ?></td>
                            <td><?php echo $eletro['ELETRO_POTENCIA']; ?></td>
                            <td><?php echo $eletro['ELETRO_CONSUMO_ENERGETICO']; ?></td>
                            <td><?php echo $eletro['ELETRO_GARANTIA']; ?></td>
                            <td><?php echo $eletro['ELETRO_PRIORIDADE_REPOSICAO']; ?></td>
                            <td><?php echo $eletro['ESTOQUE_QUANTIDADE']; ?></td>
                            <td><?php echo $eletro['ESTOQUE_LIMITE_MINIMO']; ?></td>
                            <td>
                                <a href="?acao=editar_eletrodomestico&id=<?php echo $eletro['ELETRO_ID']; ?>">Editar</a> |
                                <a href="?acao=excluir_eletrodomestico&id=<?php echo $eletro['ELETRO_ID']; ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="12">Nenhum eletrodoméstico encontrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Formulário de Edição (oculto inicialmente) -->
        <?php if(isset($eletro_editar)): ?>
        <div id="edit-form" style="display: block;">
            <h2>Editar Eletrodoméstico</h2>
            <form action="../controller/controller_eletrodomesticos.php?id=<?php echo $eletro_editar['ELETRO_ID']; ?>" method="POST">
                <label>Nome:</label><br>
                <input type="text" name="nome" value="<?php echo $eletro_editar['ELETRO_NOME']; ?>" required><br><br>

                <label>Descrição:</label><br>
                <input type="text" name="descricao" value="<?php echo $eletro_editar['ELETRO_DESCRICAO']; ?>" required><br><br>

                <label>Fornecedor:</label><br>
                <input type="text" name="fornecedor" value="<?php echo $eletro_editar['ELETRO_FORNECEDOR']; ?>" required><br><br>

                <label>Categoria:</label><br>
                <input type="text" name="categoria" value="<?php echo $eletro_editar['ELETRO_CATEGORIA']; ?>" required><br><br>

                <label>Potência:</label><br>
                <input type="text" name="potencia" value="<?php echo $eletro_editar['ELETRO_POTENCIA']; ?>" required><br><br>

                <label>Consumo Energético:</label><br>
                <input type="text" name="consumo_energetico" value="<?php echo $eletro_editar['ELETRO_CONSUMO_ENERGETICO']; ?>" required><br><br>

                <label>Garantia:</label><br>
                <input type="text" name="garantia" value="<?php echo $eletro_editar['ELETRO_GARANTIA']; ?>" required><br><br>

                <label>Prioridade de Reposição:</label><br>
                <select name="prioridade_reposicao" required>
                    <option value="Baixa" <?php if($eletro_editar['ELETRO_PRIORIDADE_REPOSICAO'] == 'Baixa') echo 'selected'; ?>>Baixa</option>
                    <option value="Média" <?php if($eletro_editar['ELETRO_PRIORIDADE_REPOSICAO'] == 'Média') echo 'selected'; ?>>Média</option>
                    <option value="Alta" <?php if($eletro_editar['ELETRO_PRIORIDADE_REPOSICAO'] == 'Alta') echo 'selected'; ?>>Alta</option>
                </select><br><br>

                <input type="submit" name="editar_eletrodomestico" value="Atualizar">
                <a href="cadastro_eletrodomestico.php"><button type="button">Cancelar</button></a>
            </form>
        </div>
        <?php endif; ?>

        <br>
        <a href="inicial.php"><button>Voltar</button></a>
    </body>
</html>
