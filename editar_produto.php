
<?php
require_once "conexao.php";

$erro = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: produtos.php");
    exit;
}

$sql = "SELECT * FROM produtos WHERE id_produto = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

$produto = $stmt->fetch();

if (!$produto) {
    header("Location: produtos.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $preco = str_replace(",", ".", $_POST["preco"]);
    $foto = trim($_POST["foto"]);
    $id_categoria = filter_input(INPUT_POST, "id_categoria", FILTER_VALIDATE_INT);

    if ($nome == "" || $preco == "" || !$id_categoria) {
        $erro = "Preencha todos os campos obrigatórios.";
    } elseif (!is_numeric($preco) || $preco <= 0) {
        $erro = "Informe um preço válido.";
    } else {

        $sql = "UPDATE produtos
                SET nome = :nome,
                    preco = :preco,
                    foto = :foto,
                    id_categoria = :id_categoria
                WHERE id_produto = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nome" => $nome,
            ":preco" => $preco,
            ":foto" => $foto,
            ":id_categoria" => $id_categoria,
            ":id" => $id
        ]);

        header("Location: produtos.php");
        exit;
    }

    $produto["nome"] = $nome;
    $produto["preco"] = $preco;
    $produto["foto"] = $foto;
    $produto["id_categoria"] = $id_categoria;
}

$sql = "SELECT * FROM categorias ORDER BY nome";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$categorias = $stmt->fetchAll();

include "inclouds/cabecalho.php";
?>

<style>
    .titulo-editar {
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

    .formulario-analu .form-control,
    .formulario-analu .form-select {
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
        <h2 class="titulo-editar">🍓 Editar produto</h2>
        <p class="text-muted">
            Atualize as informações do produto selecionado.
        </p>
    </div>

    <div class="formulario-analu">

        <?php if ($erro != ""): ?>
            <div class="alert alert-danger">
                <?= h($erro) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label for="nome" class="form-label">Nome do produto *</label>
                <input
                    type="text"
                    name="nome"
                    id="nome"
                    class="form-control"
                    maxlength="100"
                    value="<?= h($produto['nome']) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="preco" class="form-label">Preço (R$) *</label>
                <input
                    type="text"
                    name="preco"
                    id="preco"
                    class="form-control"
                    value="<?= h($produto['preco']) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Nome da foto</label>
                <input
                    type="text"
                    name="foto"
                    id="foto"
                    class="form-control"
                    value="<?= h($produto['foto'] ?? '') ?>"
                >
                <small class="text-muted">
                    Informe o nome de um arquivo que esteja na pasta fotos.
                </small>
            </div>

            <div class="mb-4">
                <label for="id_categoria" class="form-label">Categoria *</label>

                <select
                    name="id_categoria"
                    id="id_categoria"
                    class="form-select"
                    required
                >
                    <option value="">Selecione uma categoria</option>

                    <?php foreach ($categorias as $categoria): ?>

                        <option
                            value="<?= $categoria['id_categoria'] ?>"
                            <?= ($produto['id_categoria'] == $categoria['id_categoria']) ? 'selected' : '' ?>
                        >
                            <?= h($categoria['nome']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn botao-analu">
                Salvar alterações
            </button>

            <a href="produtos.php" class="btn btn-outline-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

<?php include "inclouds/rodape.php"; ?>
