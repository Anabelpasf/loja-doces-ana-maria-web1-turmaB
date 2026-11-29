<?php
require "../conexao.php";

$id = 0;
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

$nome = "";
$telefone = "";
$email = "";
$endereco = "";
$erro = "";

// Modo edição: carrega os dados do cliente
if ($id > 0 && $_SERVER["REQUEST_METHOD"] != "POST") {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();

    if (!$cliente) {
        header("Location: cliente.php");
        exit;
    }

    $nome = (string) $cliente["nome_cliente"];
    $telefone = (string) $cliente["telefone"];
    $email = (string) $cliente["email"];
    $endereco = (string) $cliente["endereco"];
}

// Envio do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome_cliente"]);
    $telefone = trim($_POST["telefone"]);
    $email = trim($_POST["email"]);
    $endereco = trim($_POST["endereco"]);

    if ($nome == "") {
        $erro = "Informe o nome do cliente.";
    } elseif ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Informe um e-mail válido.";
    }

    if ($erro == "") {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE clientes
                 SET nome_cliente = ?, telefone = ?, email = ?, endereco = ?
                 WHERE id_cliente = ?"
            );
            $stmt->execute([$nome, $telefone, $email, $endereco, $id]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO clientes (nome_cliente, telefone, email, endereco)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$nome, $telefone, $email, $endereco]);
        }

        header("Location: cliente.php?salvo=1");
        exit;
    }
}

include "../inclouds/cabecalho.php";
?>

<?php if ($id > 0) { ?>
    <h2 class="mb-3">Editar Cliente</h2>
<?php } else { ?>
    <h2 class="mb-3">Novo Cliente</h2>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="alert alert-danger"><?php echo h($erro); ?></div>
<?php } ?>

<form method="post">
    <div class="mb-3">
        <label for="nome_cliente" class="form-label">Nome</label>
        <input type="text" class="form-control" id="nome_cliente" name="nome_cliente"
               maxlength="150" value="<?php echo h($nome); ?>" required>
    </div>

    <div class="mb-3">
        <label for="telefone" class="form-label">Telefone</label>
        <input type="text" class="form-control" id="telefone" name="telefone"
               maxlength="20" value="<?php echo h($telefone); ?>">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email"
               maxlength="100" value="<?php echo h($email); ?>">
    </div>

    <div class="mb-3">
        <label for="endereco" class="form-label">Endereço</label>
        <textarea class="form-control" id="endereco" name="endereco" rows="3"><?php echo h($endereco); ?></textarea>
    </div>

    <button type="submit" class="btn btn-danger">Salvar</button>
    <a href="cliente.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php include "../inclouds/rodape.php"; ?>
