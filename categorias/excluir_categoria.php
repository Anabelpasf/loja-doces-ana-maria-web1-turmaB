
<?php
require_once "../conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: categorias.php");
    exit;
}

// Verifica se a categoria existe
$sql = "SELECT nome
        FROM categorias
        WHERE id_categoria = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

$categoria = $stmt->fetch();

if (!$categoria) {
    header("Location: categorias.php");
    exit;
}

// Só exclui quando o formulário for enviado por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verifica se existem produtos vinculados
    $sql = "SELECT COUNT(*)
            FROM produtos
            WHERE id_categoria = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $id]);

    $quantidade = $stmt->fetchColumn();

    if ($quantidade > 0) {

        $erro = "Não é possível excluir esta categoria, pois existem produtos vinculados a ela.";

    } else {

        // Exclui a categoria
        $sql = "DELETE FROM categorias
                WHERE id_categoria = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([":id" => $id]);

        header("Location: categorias.php");
        exit;
    }
}

include "../inclouds/cabecalho.php";
?>

<div class="container mt-5">

    <div class="card p-4 mx-auto text-center" style="max-width: 550px;">

        <h2 style="color: #c94f83;">Excluir categoria</h2>

        <?php if (isset($erro)): ?>

            <div class="alert alert-danger">
                <?= h($erro) ?>
            </div>

            <a href="categorias.php" class="btn btn-secondary">
                Voltar
            </a>

        <?php else: ?>

            <p>
                Tem certeza de que deseja excluir a categoria
                <strong><?= h($categoria["nome"]) ?></strong>?
            </p>

            <form method="POST">

                <button type="submit" class="btn btn-danger">
                    Sim, excluir
                </button>

                <a href="categorias.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        <?php endif; ?>

    </div>

</div>

<?php include "../inclouds/rodape.php"; ?>
