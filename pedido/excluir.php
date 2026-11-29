<?php
require "../conexao.php";

$id = 0;
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
} elseif (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

if ($id > 0) {
    try {
        $pdo->beginTransaction();

        // Primeiro os itens do pedido, depois o pedido
        $stmt = $pdo->prepare("DELETE FROM pedidosProdutos WHERE id_pedido = ?");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id_pedido = ?");
        $stmt->execute([$id]);

        $pdo->commit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        header("Location: pedido.php?erro=1");
        exit;
    }
}

header("Location: pedido.php");
exit;
