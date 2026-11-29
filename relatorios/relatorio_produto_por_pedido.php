
<?php
require_once "../conexao.php";

$inicio = "";
$fim = "";
$resultado = null;
$erro = "";

if (isset($_GET["inicio"]) && isset($_GET["fim"]) && $_GET["inicio"] !== "" && $_GET["fim"] !== "") {

    $inicio = $_GET["inicio"];
    $fim = $_GET["fim"];

    if ($inicio > $fim) {
        $erro = "A data inicial não pode ser maior que a data final.";
    } else {

        $sql = "SELECT
                    produtos.nome,
                    SUM(pedidosProdutos.quantidade) AS total_saiu,
                    AVG(pedidosProdutos.quantidade) AS media_por_pedido,
                    SUM(pedidosProdutos.quantidade) / COUNT(DISTINCT pedidos.data_pedido) AS media_por_dia
                FROM pedidosProdutos
                INNER JOIN produtos
                    ON produtos.id_produto = pedidosProdutos.id_produto
                INNER JOIN pedidos
                    ON pedidos.id_pedido = pedidosProdutos.id_pedido
                WHERE pedidos.data_pedido BETWEEN :inicio AND :fim
                GROUP BY produtos.id_produto, produtos.nome
                ORDER BY total_saiu DESC";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":inicio" => $inicio,
            ":fim" => $fim
        ]);

        $resultado = $stmt->fetchAll();
    }
}

include "../inclouds/cabecalho.php";
?>

<style>
    .titulo-relatorio {
        color: #c94f83;
        font-weight: bold;
    }

    .tabela-relatorio {
        background-color: white;
        border-radius: 15px;
        overflow: hidden;
    }

    .tabela-relatorio thead {
        background-color: #fce4ec;
        color: #a83265;
    }

    .filtro-relatorio {
        background-color: white;
        border-radius: 15px;
        padding: 20px;
    }
</style>

<div class="container">

    <div class="mb-4">
        <h2 class="titulo-relatorio">🍓 Relatório de saída de produtos</h2>

        <p class="text-muted">
            Consulte a quantidade de produtos vendidos em determinado período.
        </p>
    </div>

    <div class="filtro-relatorio shadow-sm mb-4">

        <form method="get" class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label">De:</label>
                <input
                    type="date"
                    name="inicio"
                    class="form-control"
                    value="<?= h($inicio) ?>"
                    required
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Até:</label>
                <input
                    type="date"
                    name="fim"
                    class="form-control"
                    value="<?= h($fim) ?>"
                    required
                >
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">
                    Gerar relatório
                </button>
            </div>

        </form>

    </div>

    <?php if ($erro !== ""): ?>

        <div class="alert alert-warning">
            <?= h($erro) ?>
        </div>

    <?php elseif ($resultado !== null): ?>

        <?php if (count($resultado) === 0): ?>

            <div class="alert alert-info">
                Nenhuma saída encontrada nesse período.
            </div>

        <?php else: ?>

            <div class="table-responsive tabela-relatorio shadow-sm">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Total vendido</th>
                            <th>Média por pedido</th>
                            <th>Média por dia</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($resultado as $linha): ?>

                            <tr>
                                <td><?= h($linha["nome"]) ?></td>

                                <td>
                                    <?= h($linha["total_saiu"]) ?>
                                </td>

                                <td>
                                    <?= number_format($linha["media_por_pedido"], 2, ",", ".") ?>
                                </td>

                                <td>
                                    <?= number_format($linha["media_por_dia"], 2, ",", ".") ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<?php include "../inclouds/rodape.php"; ?>
