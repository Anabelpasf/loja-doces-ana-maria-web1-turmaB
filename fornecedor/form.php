<?php
require "../conexao.php";

// Com id na URL é edição; sem id é cadastro
$id = 0;
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

$nome = "";
$cnpj = "";
$telefone = "";
$email = "";
$cidade = "";
$descricao = "";
$erro = "";

// Modo edição: carrega os dados do fornecedor
if ($id > 0 && $_SERVER["REQUEST_METHOD"] != "POST") {
    $stmt = $pdo->prepare("SELECT * FROM fornecedores WHERE id_fornecedor = ?");
    $stmt->execute([$id]);
    $fornecedor = $stmt->fetch();

    if (!$fornecedor) {
        header("Location: fornecedor.php");
        exit;
    }

    $nome = (string) $fornecedor["nome_empresa"];
    $cnpj = (string) $fornecedor["cnpj"];
    $telefone = (string) $fornecedor["telefone"];
    $email = (string) $fornecedor["email"];
    $cidade = (string) $fornecedor["cidade"];
    $descricao = (string) $fornecedor["descricao"];
}

// Envio do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome_empresa"]);
    $cnpj = trim($_POST["cnpj"]);
    $telefone = trim($_POST["telefone"]);
    $email = trim($_POST["email"]);
    $cidade = trim($_POST["cidade"]);
    $descricao = trim($_POST["descricao"]);

    // O CNPJ, se informado, precisa ter 14 números (com ou sem pontuação)
    $numerosCnpj = preg_replace("/[^0-9]/", "", $cnpj);

    if ($nome == "") {
        $erro = "Informe o nome da empresa.";
    } elseif ($cnpj != "" && strlen($numerosCnpj) != 14) {
        $erro = "O CNPJ deve ter 14 números.";
    } elseif ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Informe um e-mail válido.";
    }

    if ($erro == "") {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE fornecedores
                 SET nome_empresa = ?, cnpj = ?, telefone = ?, email = ?, cidade = ?, descricao = ?
                 WHERE id_fornecedor = ?"
            );
            $stmt->execute([$nome, $cnpj, $telefone, $email, $cidade, $descricao, $id]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO fornecedores (nome_empresa, cnpj, telefone, email, cidade, descricao)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$nome, $cnpj, $telefone, $email, $cidade, $descricao]);
        }

        header("Location: fornecedor.php?salvo=1");
        exit;
    }
}

include "../inclouds/cabecalho.php";
?>

<?php if ($id > 0) { ?>
    <h2 class="mb-3">Editar Fornecedor</h2>
<?php } else { ?>
    <h2 class="mb-3">Novo Fornecedor</h2>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="alert alert-danger"><?php echo h($erro); ?></div>
<?php } ?>

<form method="post">
    <div class="mb-3">
        <label for="nome_empresa" class="form-label">Nome da empresa</label>
        <input type="text" class="form-control" id="nome_empresa" name="nome_empresa"
               maxlength="150" value="<?php echo h($nome); ?>" required>
    </div>

    <div class="mb-3">
        <label for="cnpj" class="form-label">CNPJ</label>
        <input type="text" class="form-control" id="cnpj" name="cnpj"
               maxlength="18" placeholder="00.000.000/0000-00" value="<?php echo h($cnpj); ?>">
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
        <label for="cidade" class="form-label">Cidade</label>
        <input type="text" class="form-control" id="cidade" name="cidade"
               maxlength="100" value="<?php echo h($cidade); ?>">
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">O que o fornecedor vende</label>
        <textarea class="form-control" id="descricao" name="descricao" rows="3"><?php echo h($descricao); ?></textarea>
    </div>

    <button type="submit" class="btn btn-danger">Salvar</button>
    <a href="fornecedor.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php include "../inclouds/rodape.php"; ?>
