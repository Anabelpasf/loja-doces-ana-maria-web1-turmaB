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
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        header("Location: cliente.php?erro=1");
        exit;
    }
}

header("Location: cliente.php");
exit;