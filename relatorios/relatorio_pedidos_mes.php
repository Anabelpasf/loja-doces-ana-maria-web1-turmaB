
<?php
require_once "../conexao.php";

// Busca a quantidade de pedidos realizados em cada mês
$sql = "SELECT
            DATE_FORMAT(data_pedido, '%m/%Y') AS mes,
            COUNT(id_pedido) AS quantidade_pedidos
        FROM pedidos
        GROUP BY
            YEAR(data_pedido),
            MONTH(data_pedido),
            DATE_FORMAT(data_pedido, '%m/%Y')
        ORDER BY
            YEAR(data_pedido),
            MONTH(data_pedido)";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$meses = $stmt->fetchAll();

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
</style>

<div class="container">

    <div class="mb-4">
        <h2 class="titulo-relatorio">🍓 Relatório de pedidos por mês</h2>

        <p class="text-muted">
            Acompanhe a quantidade de pedidos realizados em cada mês.
        </p>
    </div>

    <div class="table-responsive tabela-relatorio shadow-sm">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>Mês</th>
                    <th>Quantidade de pedidos</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($meses) > 0): ?>

                    <?php foreach ($meses as $mes): ?>

                        <tr>
                            <td><?= h($mes["mes"]) ?></td>

                            <td>
                                <span class="badge rounded-pill"
                                style="background-color: #fce4ec; color: #ad1457; border: 1px solid #f8bbd0;">
                                    <?= h($mes["quantidade_pedidos"]) ?> pedidos
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="2" class="text-center py-4 text-muted">
                            Nenhum pedido cadastrado.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "../inclouds/rodape.php"; ?>
