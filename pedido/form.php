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
$quantidades = [];
$erro = "";

// Listas usadas nos selects e na tabela de produtos
$clientes = $pdo->query("SELECT id_cliente, nome_cliente FROM clientes ORDER BY nome_cliente")->fetchAll();
$formas = $pdo->query("SELECT id_forma_pagamento, nome FROM formaPagamento ORDER BY nome")->fetchAll();
$produtos = $pdo->query("SELECT id_produto, nome, preco FROM produtos ORDER BY nome")->fetchAll();

// Modo edição: carrega o pedido e as quantidades dos itens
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

    $stmt = $pdo->prepare("SELECT id_produto, quantidade FROM pedidosProdutos WHERE id_pedido = ?");
    $stmt->execute([$id]);
    foreach ($stmt->fetchAll() as $item) {
        $quantidades[$item["id_produto"]] = $item["quantidade"];
    }
}

// Envio do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idCliente = (int) $_POST["id_cliente"];
    $idForma = (int) $_POST["id_forma_pagamento"];
    $data = trim($_POST["data_pedido"]);

    // Guarda só as quantidades maiores que zero
    if (isset($_POST["quantidade"]) && is_array($_POST["quantidade"])) {
        foreach ($_POST["quantidade"] as $idProduto => $qtd) {
            $qtd = (int) $qtd;
            if ($qtd > 0) {
                $quantidades[(int) $idProduto] = $qtd;
            }
        }
    }

    // O total é calculado aqui, com o preço que está no banco
    $itens = [];
    $total = 0;
    foreach ($produtos as $p) {
        $idProduto = (int) $p["id_produto"];
        if (isset($quantidades[$idProduto])) {
            $itens[] = ["id" => $idProduto, "quantidade" => $quantidades[$idProduto]];
            $total = $total + $p["preco"] * $quantidades[$idProduto];
        }
    }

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

    elseif (count($itens) == 0) {
        $erro = "Informe a quantidade de pelo menos um produto.";
    }

    if ($erro == "") {
        try {
            $pdo->beginTransaction();

            $valor = number_format($total, 2, ".", "");
            $idPedido = $id;

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "UPDATE pedidos
                     SET data_pedido = ?, valor_pedido = ?, id_cliente = ?, id_forma_pagamento = ?
                     WHERE id_pedido = ?"
                );
                $stmt->execute([$data, $valor, $idCliente, $idForma, $id]);

                // Na edição, apaga os itens antigos e grava os novos
                $stmt = $pdo->prepare("DELETE FROM pedidosProdutos WHERE id_pedido = ?");
                $stmt->execute([$id]);
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO pedidos (data_pedido, valor_pedido, id_cliente, id_forma_pagamento)
                     VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$data, $valor, $idCliente, $idForma]);
                $idPedido = $pdo->lastInsertId();
            }

            $stmt = $pdo->prepare(
                "INSERT INTO pedidosProdutos (id_pedido, id_produto, quantidade) VALUES (?, ?, ?)"
            );
            foreach ($itens as $item) {
                $stmt->execute([$idPedido, $item["id"], $item["quantidade"]]);
            }

            $pdo->commit();

            header("Location: pedido.php?salvo=1");
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erro = "Não foi possível salvar o pedido.";
        }
    }
}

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

    <h5 class="mt-4">Produtos</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço</th>
                    <th style="width: 120px;">Quantidade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $p) { ?>
                    <?php
                    $qtd = 0;
                    if (isset($quantidades[$p["id_produto"]])) {
                        $qtd = $quantidades[$p["id_produto"]];
                    }
                    ?>
                    <tr>
                        <td><?php echo h($p["nome"]); ?></td>
                        <td><?php echo dinheiro($p["preco"]); ?></td>
                        <td>
                            <input type="number" min="0" max="999"
                                   class="form-control form-control-sm qtd"
                                   name="quantidade[<?php echo $p["id_produto"]; ?>]"
                                   data-preco="<?php echo $p["preco"]; ?>"
                                   value="<?php echo $qtd; ?>">
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <p class="fs-5">Total: <strong id="total">R$ 0,00</strong></p>

    <button type="submit" class="btn btn-danger">Salvar</button>
    <a href="pedido.php" class="btn btn-outline-secondary">Cancelar</a>
</form>

<script>
    // Mostra o total na tela enquanto as quantidades mudam
    var campos = document.querySelectorAll(".qtd");
    var totalTela = document.getElementById("total");

    function calcularTotal() {
        var total = 0;
        for (var i = 0; i < campos.length; i++) {
            var qtd = parseInt(campos[i].value);
            if (isNaN(qtd) || qtd < 0) {
                qtd = 0;
            }
            total = total + qtd * parseFloat(campos[i].dataset.preco);
        }
        totalTela.textContent = "R$ " + total.toFixed(2).replace(".", ",");
    }

    for (var i = 0; i < campos.length; i++) {
        campos[i].addEventListener("input", calcularTotal);
    }
    calcularTotal();
</script>

<?php include "../inclouds/rodape.php"; ?>
