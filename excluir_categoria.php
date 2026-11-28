
<?php
require_once "conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: categorias.php");
    exit;
}

// Verifica se a categoria existe
$sql = "SELECT id_categoria
        FROM categorias
        WHERE id_categoria = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

if (!$stmt->fetch()) {
    header("Location: categorias.php");
    exit;
}

// Verifica se existem produtos vinculados
$sql = "SELECT COUNT(*)
        FROM produtos
        WHERE id_categoria = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

$quantidade = $stmt->fetchColumn();

if ($quantidade > 0) {

    echo "<script>
        alert('Não é possível excluir esta categoria, pois existem produtos vinculados a ela.');
        window.location.href = 'categorias.php';
    </script>";

    exit;
}

// Exclui a categoria
$sql = "DELETE FROM categorias
        WHERE id_categoria = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);

echo "<script>
    alert('Categoria excluída com sucesso!');
    window.location.href = 'categorias.php';
</script>";

exit;
