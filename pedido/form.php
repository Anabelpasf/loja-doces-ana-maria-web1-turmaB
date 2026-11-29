<?php
require "../conexao.php";

$id = 0;
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

$idCliente = 0;
$idForma = 0;
$data = date("Y-m-d");
$erro = "";

// Modo edição: carrega os dados do pedido
if ($id > 0 && $_SERVER["REQUEST_METHOD"] != "POST") {
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id_pedido = ?");
    $stmt->execute([$id]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        header("Location: pedido.php");
        exit;
    }

    $idCliente = (int) $pedido["id_cliente"];
    $idForma = (int) $pedido["id_forma_pagamento"];
    $data = $pedido["data_pedido"];
}

// Envio do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idCliente = (int) $_POST["id_cliente"];
    $idForma = (int) $_POST["id_forma_pagamento"];
    $data = trim($_POST["data_pedido"]);

    $dataValida = DateTime::createFromFormat("Y-m-d", $data);

    if ($idCliente <= 0) {
        $erro = "Selecione o cliente.";
    } elseif ($idForma <= 0) {
        $erro = "Selecione a forma de pagamento.";
    } elseif (!$dataValida || $dataValida->format("Y-m-d") != $data) {
        $erro = "Informe uma data válida.";
    }

    if ($erro == "") {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE pedidos
                 SET data_pedido = ?, id_cliente = ?, id_forma_pagamento = ?
                 WHERE id_pedido = ?"
            );
            $stmt->execute([$data, $idCliente, $idForma, $id]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO pedidos (data_pedido, id_cliente, id_forma_pagamento)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$data, $idCliente, $idForma]);
        }

        header("Location: pedido.php?salvo=1");
        exit;
    }
}

$clientes = $pdo->query("SELECT id_cliente, nome_cliente FROM clientes ORDER BY nome_cliente")->fetchAll();
$formas = $pdo->query("SELECT id_forma_pagamento, nome FROM formaPagamento ORDER BY nome")->fetchAll();

include "../inclouds/cabecalho.php";
?>

<?php if ($id > 0) { ?>
    <h2 class="mb-3">Editar Pedido</h2>
<?php } else { ?>
    <h2 class="mb-3">Novo Pedido</h2>
<?php } ?>

<?php if ($erro != "") { ?>
    <div class="alert alert-danger"><?php echo h($erro); ?></div>
<?php } ?>

<form method="post">
    <div class="mb-3">
        <label for="id_cliente" class="form-label">Cliente</label>
        <select class="form-select" id="id_cliente" name="id_cliente" required>
            <option value="">Selecione</option>
            <?php foreach ($clientes as $c) { ?>
                <option value="<?php echo $c["id_cliente"]; ?>"
                    <?php if ($c["id_cliente"] == $idCliente) { echo "selected"; } ?>>
                    <?php echo h($c["nome_cliente"]); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="data_pedido" class="form-label">Data do pedido</label>
        <input type="date" class="form-control" id="data_pedido" name="data_pedido"
               value="<?php echo h($data); ?>" required>
    </div>

    <div class="mb-3">
        <label for="id_forma_pagamento" class="form-label">Forma de pagamento</label>
        <select class="form-select" id="id_forma_pagamento" name="id_forma_pagamento" required>
            <option value="">Selecione</option>
            <?php foreach ($formas as $f) { ?>
                <option value="<?php echo $f["id_forma_pagamento"]; ?>"
                    <?php if ($f["id_forma_pagamento"] == $idForma) { echo "selected"; } ?>>
                    <?php echo h($f["nome"]); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <button type="submit" class="btn btn-danger">Salvar</button>
    <a href="pedido.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<?php include "../inclouds/rodape.php"; ?>
