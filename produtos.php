
<?php
require_once "conexao.php";

$sql = "SELECT produtos.*, categorias.nome AS categoria
        FROM produtos
        INNER JOIN categorias
        ON produtos.id_categoria = categorias.id_categoria
        ORDER BY produtos.nome";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$produtos = $stmt->fetchAll();

include "inclouds/cabecalho.php";
?>

<style>
    .titulo-produtos {
        color: #c94f83;
        font-weight: bold;
    }

    .tabela-produtos {
        background-color: white;
        border-radius: 15px;
        overflow: hidden;
    }

    .tabela-produtos thead {
        background-color: #fce4ec;
        color: #a83265;
    }

    .foto-produto {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 10px;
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
            <h2 class="titulo-produtos">🍓 Produtos</h2>
            <p class="text-muted mb-0">
                Gerencie os produtos cadastrados na Analu Doceria.
            </p>
        </div>

        <a href="cadastrar_produto.php" class="btn botao-analu">
            + Cadastrar produto
        </a>
    </div>

    <div class="table-responsive tabela-produtos shadow-sm">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Categoria</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($produtos) > 0): ?>

                    <?php foreach ($produtos as $produto): ?>

                        <tr>
                            <td>
                                <?php if (!empty($produto['foto'])): ?>
                                    <img
                                        src="fotos/<?= h($produto['foto']) ?>"
                                        alt="<?= h($produto['nome']) ?>"
                                        class="foto-produto"
                                    >
                                <?php else: ?>
                                    <span class="text-muted">Sem foto</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= h($produto['nome']) ?>
                            </td>

                            <td>
                                <?= dinheiro($produto['preco']) ?>
                            </td>

                            <td>
                                <?= h($produto['categoria']) ?>
                            </td>

                            <td class="text-center">

                                <a
                                    href="editar_produto.php?id=<?= $produto['id_produto'] ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Editar
                                </a>

                                <a
                                    href="excluir_produto.php?id=<?= $produto['id_produto'] ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Tem certeza que deseja excluir este produto?')"
                                >
                                    Excluir
                                </a>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Nenhum produto cadastrado.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "inclouds/rodape.php"; ?>
