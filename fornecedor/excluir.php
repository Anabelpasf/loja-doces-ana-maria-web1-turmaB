<?php
require "../conexao.php";

// Recebe o id por POST (botão da listagem) ou por GET
$id = 0;
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
} elseif (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM fornecedores WHERE id_fornecedor = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        header("Location: fornecedor.php?erro=1");
        exit;
    }
}

header("Location: fornecedor.php");
exit;
