
<?php
require_once "conexao.php";

$sql = "SELECT
            c.id_categoria,
            c.nome,
            COUNT(p.id_produto) AS quantidade_produtos
        FROM categorias c
        LEFT JOIN produtos p
            ON c.id_categoria = p.id_categoria
        GROUP BY c.id_categoria, c.nome
        ORDER BY c.nome";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$categorias = $stmt->fetchAll();

include "inclouds/cabecalho.php";
?>

<style>
    .titulo-categorias {
        color: #c94f83;
        font-weight: bold;
    }

    .tabela-categorias {
        background-color: white;
        border-radius: 15px;
        overflow: hidden;
    }

    .tabela-categorias thead {
        background-color: #fce4ec;
        color: #a83265;
    }

    .botao-analu {
        background-color: #d96b9b;
        color: white;
        border: none;
    }

    .botao-analu:hover {
        background-color: #bd4f80;
        color: white;
    }
</style>

<div class="container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="titulo-categorias">🍓 Categorias</h2>
            <p class="text-muted mb-0">
                Organize os produtos por categorias.
            </p>
        </div>

        <a href="cadastrar_categoria.php" class="btn botao-analu">
            + Cadastrar categoria
        </a>

    </div>

    <div class="table-responsive tabela-categorias shadow-sm">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome da categoria</th>
                    <th>Quantidade de produtos</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($categorias) > 0): ?>

                    <?php foreach ($categorias as $categoria): ?>

                        <tr>

                            <td>
                                #<?= h($categoria['id_categoria']) ?>
                            </td>

                            <td>
                                <?= h($categoria['nome']) ?>
                            </td>

                            <td>
                                <span class="badge rounded-pill"
                                style="background-color: #fce4ec; color: #ad1457; border: 1px solid #f8bbd0;">
                                <?= $categoria['quantidade_produtos'] ?> produtos
                            </span>
                            </td>

                            <td class="text-center">

                                <a
                                    href="editar_categoria.php?id=<?= h($categoria['id_categoria']) ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Editar
                                </a>

                                <a
                                    href="excluir_categoria.php?id=<?= h($categoria['id_categoria']) ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Tem certeza que deseja excluir esta categoria?')"
                                >
                                    Excluir
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            Nenhuma categoria cadastrada.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "inclouds/rodape.php"; ?>
