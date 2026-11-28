
<?php
require_once "conexao.php";

$erro = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: categorias.php");
    exit;
}

$sql = "SELECT * FROM categorias WHERE id_categoria = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

$categoria = $stmt->fetch();

if (!$categoria) {
    header("Location: categorias.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"] ?? "");

    if ($nome == "") {
        $erro = "Informe o nome da categoria.";
    } elseif (strlen($nome) > 100) {
        $erro = "O nome da categoria deve ter no máximo 100 caracteres.";
    } else {

        $sql = "UPDATE categorias
                SET nome = :nome
                WHERE id_categoria = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nome" => $nome,
            ":id" => $id
        ]);

        header("Location: categorias.php");
        exit;
    }

    $categoria["nome"] = $nome;
}

include "inclouds/cabecalho.php";
?>

<style>
    .titulo-categoria {
        color: #c94f83;
        font-weight: bold;
    }

    .formulario-analu {
        background: white;
        padding: 30px;
        border-radius: 18px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    }

    .formulario-analu label {
        color: #a83265;
        font-weight: 600;
    }

    .formulario-analu .form-control {
        border-radius: 10px;
        padding: 11px;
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

    <div class="mb-4">
        <h2 class="titulo-categoria">🍓 Editar categoria</h2>
        <p class="text-muted">
            Atualize o nome da categoria selecionada.
        </p>
    </div>

    <div class="formulario-analu">

        <?php if ($erro != ""): ?>
            <div class="alert alert-danger">
                <?= h($erro) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-4">
                <label for="nome" class="form-label">
                    Nome da categoria *
                </label>

                <input
                    type="text"
                    name="nome"
                    id="nome"
                    class="form-control"
                    maxlength="100"
                    value="<?= h($categoria['nome']) ?>"
                    required
                >
            </div>

            <button type="submit" class="btn botao-analu">
                Salvar alterações
            </button>

            <a href="categorias.php" class="btn btn-outline-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

<?php include "inclouds/rodape.php"; ?>
