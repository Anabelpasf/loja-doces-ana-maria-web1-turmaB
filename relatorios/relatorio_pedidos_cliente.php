
<?php
require_once "../conexao.php";

// Busca a quantidade de pedidos realizados por cliente
$sql = "SELECT
            c.id_cliente,
            c.nome_cliente,
            COUNT(p.id_pedido) AS quantidade_pedidos
        FROM clientes c
        LEFT JOIN pedidos p
            ON c.id_cliente = p.id_cliente
        GROUP BY c.id_cliente, c.nome_cliente
        ORDER BY quantidade_pedidos DESC, c.nome_cliente";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$clientes = $stmt->fetchAll();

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

<div class="container py-4">

    <div class="mb-4">
        <h2 class="titulo-relatorio">🍓 Relatório de pedidos por cliente</h2>

        <p class="text-muted">
            Consulte quantos pedidos cada cliente realizou.
        </p>
    </div>

    <div class="table-responsive tabela-relatorio shadow-sm">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>ID do cliente</th>
                    <th>Nome do cliente</th>
                    <th>Quantidade de pedidos</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($clientes) > 0): ?>

                    <?php foreach ($clientes as $cliente): ?>

                        <tr>
                            <td>#<?= h($cliente["id_cliente"]) ?></td>

                            <td><?= h($cliente["nome_cliente"]) ?></td>

                            <td>
                                <span class="badge rounded-pill"
                                style="background-color: #fce4ec; color: #ad1457; border: 1px solid #f8bbd0;">
                                    <?= h($cliente["quantidade_pedidos"]) ?> pedidos
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">
                            Nenhum cliente cadastrado.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "../inclouds/rodape.php"; ?>
