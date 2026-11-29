
<?php
require_once "conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: produtos.php");
    exit;
}

// Verifica se o produto existe
$sql = "SELECT id_produto FROM produtos WHERE id_produto = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

if (!$stmt->fetch()) {
    header("Location: produtos.php");
    exit;
}

// Verifica se o produto está associado a algum pedido
$sql = "SELECT COUNT(*) FROM pedidosProdutos WHERE id_produto = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

$quantidade = $stmt->fetchColumn();

if ($quantidade > 0) {
    echo "<script>
        alert('Não é possível excluir este produto, pois ele está associado a um ou mais pedidos.');
        window.location.href = 'produtos.php';
    </script>";
    exit;
}

// Exclui o produto
$sql = "DELETE FROM produtos WHERE id_produto = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

echo "<script>
    alert('Produto excluído com sucesso!');
    window.location.href = 'produtos.php';
</script>";
exit;
