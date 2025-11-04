<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../controller/controller_estoque.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Gestão de Estoque</title>
        <style>
            table{
                border-collapse:collapse;
                width: 100%;
            }
            tr, td, th{
                padding: 12px;
                border: 1px solid #ddd;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            .alerta {
                color: red;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <h1>Gestão de Estoque</h1>

        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Fornecedor</th>
                <th>Categoria</th>
                <th>Quantidade no Estoque</th>
                <th>Limite Mínimo</th>
                <th>Status</th>
                <th>Ação</th>
                <th>Quantidade</th>
                <th>Data da Movimentação</th>
                <th>Movimentar Estoque</th>
            </tr>
            <?php
                if(count($eletrodomesticos) > 0){
                    foreach($eletrodomesticos as $e){
                        $status = ($e["ESTOQUE_QUANTIDADE"] <= $e["ESTOQUE_LIMITE_MINIMO"]) ? "<span class='alerta'>Abaixo do mínimo</span>" : "OK";
                        echo "<form method='POST' action='../controller/controller_estoque.php'>";
                        echo "<tr>";
                        echo "<td><input type='number' name='eletro_id' value='".$e["ELETRO_ID"]."' readonly></td>";
                        echo "<td>".$e["ELETRO_NOME"]."</td>";
                        echo "<td>".$e["ELETRO_DESCRICAO"]."</td>";
                        echo "<td>".$e["ELETRO_FORNECEDOR"]."</td>";
                        echo "<td>".$e["ELETRO_CATEGORIA"]."</td>";
                        echo "<td>".$e["ESTOQUE_QUANTIDADE"]."</td>";
                        echo "<td>".$e["ESTOQUE_LIMITE_MINIMO"]."</td>";
                        echo "<td>".$status."</td>";
                        echo "<td>
                                    <select id='acao_estoque' name='acao_estoque' required>
                                        <option value=''>Selecione...</option>
                                        <option value='entrada'>Entrada no Estoque</option>
                                        <option value='saida'>Saída do Estoque</option>
                                    </select>
                                </td>";
                        echo "<td><input type='number' id='qtd_movimentacao' name='qtd_movimentacao' min='1' required></td>";
                        echo "<td><input type='datetime-local' id='data_movimentacao' name='data_movimentacao' required></td>";
                        echo "<td><input type='submit' id='botao_movimentar' name='botao_movimentar' value='Movimentar'></td>";
                        echo "</tr>";
                        echo "</form>";
                    }
                }
                else{
                    echo "<tr>";
                    echo "<td colspan='12'>Nenhum eletrodoméstico cadastrado!</td>";
                    echo "</tr>";
                }
            ?>
        </table>
        <br>
        <br>
        <a href="inicial.php"><button>Voltar</button></a>
    </body>
</html>
