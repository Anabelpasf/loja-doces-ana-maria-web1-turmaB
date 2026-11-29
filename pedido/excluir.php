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

<<<<<<< HEAD
=======
        // Primeiro os itens do pedido, depois o pedido
>>>>>>> 643484b5ce5708e60b36c3f932d1f143f27290ff
        $stmt = $pdo->prepare("DELETE FROM pedidosProdutos WHERE id_pedido = ?");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id_pedido = ?");
        $stmt->execute([$id]);

        $pdo->commit();
    } catch (PDOException $e) {
<<<<<<< HEAD
        $pdo->rollBack();
=======
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
>>>>>>> 643484b5ce5708e60b36c3f932d1f143f27290ff
        header("Location: pedido.php?erro=1");
        exit;
    }
}

header("Location: pedido.php");
exit;
