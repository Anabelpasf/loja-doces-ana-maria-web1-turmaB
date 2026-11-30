
<?php
require_once "../conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: produtos.php");
    exit;
}

// Busca o produto
$sql = "SELECT nome FROM produtos WHERE id_produto = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

$produto = $stmt->fetch();

if (!$produto) {
    header("Location: produtos.php");
    exit;
}

// Só exclui quando o formulário for enviado por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verifica se está associado a algum pedido
    $sql = "SELECT COUNT(*) FROM pedidosProdutos WHERE id_produto = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $id]);

    $quantidade = $stmt->fetchColumn();

    if ($quantidade > 0) {
        $erro = "Não é possível excluir este produto, pois ele está associado a um ou mais pedidos.";
    } else {
        $sql = "DELETE FROM produtos WHERE id_produto = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":id" => $id]);

        header("Location: produtos.php");
        exit;
    }
}

include "../inclouds/cabecalho.php";
?>

<div class="container mt-5">
    <div class="card p-4 mx-auto text-center" style="max-width: 550px;">
        <h2 style="color: #c94f83;">Excluir produto</h2>

        <?php if (isset($erro)): ?>
            <div class="alert alert-danger">
                <?= h($erro) ?>
            </div>
        <?php else: ?>
            <p>
                Tem certeza de que deseja excluir o produto
                <strong><?= h($produto["nome"]) ?></strong>?
            </p>

            <form method="POST">
                <button type="submit" class="btn btn-danger">
                    Sim, excluir
                </button>

                <a href="produtos.php" class="btn btn-secondary">
                    Cancelar
                </a>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include "../inclouds/rodape.php"; ?>
