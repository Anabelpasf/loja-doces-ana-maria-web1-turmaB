<?php
require "../conexao.php";

// Colunas permitidas para ordenar (chave da URL => coluna do banco)
$colunas = [
    "id" => "p.id_pedido",
    "cliente" => "c.nome_cliente",
    "data" => "p.data_pedido",
    "pagamento" => "f.nome",
    "total" => "total"
];

$titulos = [
    "id" => "ID",
    "cliente" => "Cliente",
    "data" => "Data",
    "pagamento" => "Pagamento",
    "total" => "Total"
];

$coluna = "id";
if (isset($_GET["coluna"]) && isset($colunas[$_GET["coluna"]])) {
    $coluna = $_GET["coluna"];
}

$ordem = "desc";
if (isset($_GET["ordem"]) && $_GET["ordem"] == "asc") {
    $ordem = "asc";
}

$porPagina = 10;
$total = (int) $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$totalPaginas = (int) ceil($total / $porPagina);
if ($totalPaginas < 1) {
    $totalPaginas = 1;
}

$pagina = 1;
if (isset($_GET["pagina"])) {
    $pagina = (int) $_GET["pagina"];
}
if ($pagina < 1) {
    $pagina = 1;
}
if ($pagina > $totalPaginas) {
    $pagina = $totalPaginas;
}
$offset = ($pagina - 1) * $porPagina;

// O total de cada pedido é a soma de quantidade x preço dos itens
$sql = "SELECT p.id_pedido, p.data_pedido, c.nome_cliente, f.nome AS forma_pagamento,
               COALESCE(SUM(pp.quantidade * pr.preco), 0) AS total
        FROM pedidos p
        LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
        LEFT JOIN formaPagamento f ON f.id_forma_pagamento = p.id_forma_pagamento
        LEFT JOIN pedidosProdutos pp ON pp.id_pedido = p.id_pedido
        LEFT JOIN produtos pr ON pr.id_produto = pp.id_produto
        GROUP BY p.id_pedido, p.data_pedido, c.nome_cliente, f.nome
        ORDER BY " . $colunas[$coluna] . " " . strtoupper($ordem) . ", p.id_pedido ASC
        LIMIT :limite OFFSET :offset";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":limite", $porPagina, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$pedidos = $stmt->fetchAll();

function urlOrdenar($chave, $coluna, $ordem) {
    $novaOrdem = "asc";
    if ($chave == $coluna && $ordem == "asc") {
        $novaOrdem = "desc";
    }
    return "pedido.php?coluna=" . $chave . "&ordem=" . $novaOrdem;
}

function seta($chave, $coluna, $ordem) {
    if ($chave != $coluna) {
        return "";
    }
    if ($ordem == "asc") {
        return " ▲";
    }
    return " ▼";
}

$base = "pedido.php?coluna=" . $coluna . "&ordem=" . $ordem . "&pagina=";

$inicio = $pagina - 2;
if ($inicio < 1) {
    $inicio = 1;
}
$fim = $pagina + 2;
if ($fim > $totalPaginas) {
    $fim = $totalPaginas;
}

include "../inclouds/cabecalho.php";
?>

<style>
    .pagination {
        --bs-pagination-color: #b74770;
        --bs-pagination-hover-color: #963858;
        --bs-pagination-focus-color: #963858;
        --bs-pagination-active-bg: #b74770;
        --bs-pagination-active-border-color: #b74770;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Pedidos</h2>
    <a href="form.php" class="btn btn-danger">Novo Pedido</a>
</div>

<?php if (isset($_GET["salvo"])) { ?>
    <div class="alert alert-success">Pedido salvo com sucesso.</div>
<?php } ?>

<?php if (isset($_GET["erro"])) { ?>
    <div class="alert alert-warning">Não foi possível excluir este pedido.</div>
<?php } ?>

<?php if ($total == 0) { ?>
    <p>Nenhum pedido cadastrado.</p>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <?php foreach ($titulos as $chave => $titulo) { ?>
                        <th>
                            <a href="<?php echo urlOrdenar($chave, $coluna, $ordem); ?>"
                               class="text-decoration-none text-dark">
                                <?php echo $titulo . seta($chave, $coluna, $ordem); ?>
                            </a>
                        </th>
                    <?php } ?>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $p) { ?>
                    <tr>
                        <td><?php echo $p["id_pedido"]; ?></td>
                        <td><?php echo h((string) $p["nome_cliente"]); ?></td>
                        <td><?php echo date("d/m/Y", strtotime($p["data_pedido"])); ?></td>
                        <td><?php echo h((string) $p["forma_pagamento"]); ?></td>
                        <td><?php echo dinheiro($p["total"]); ?></td>
                        <td class="text-end">
                            <a href="form.php?id=<?php echo $p["id_pedido"]; ?>"
                               class="btn btn-sm btn-outline-secondary">Editar</a>

                            <form action="excluir.php" method="post" class="d-inline"
                                  onsubmit="return confirm('Excluir este pedido?');">
                                <input type="hidden" name="id" value="<?php echo $p["id_pedido"]; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPaginas > 1) { ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php if ($pagina > 1) { ?>
                    <li class="page-item">
                        <a class="page-link" href="<?php echo $base . ($pagina - 1); ?>">Anterior</a>
                    </li>
                <?php } else { ?>
                    <li class="page-item disabled">
                        <span class="page-link">Anterior</span>
                    </li>
                <?php } ?>

                <?php for ($i = $inicio; $i <= $fim; $i++) { ?>
                    <?php if ($i == $pagina) { ?>
                        <li class="page-item active">
                            <span class="page-link"><?php echo $i; ?></span>
                        </li>
                    <?php } else { ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo $base . $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php } ?>
                <?php } ?>

                <?php if ($pagina < $totalPaginas) { ?>
                    <li class="page-item">
                        <a class="page-link" href="<?php echo $base . ($pagina + 1); ?>">Próxima</a>
                    </li>
                <?php } else { ?>
                    <li class="page-item disabled">
                        <span class="page-link">Próxima</span>
                    </li>
                <?php } ?>
            </ul>
        </nav>
    <?php } ?>

    <p class="text-center text-muted">
        Página <?php echo $pagina; ?> de <?php echo $totalPaginas; ?>
        (<?php echo $total; ?> pedidos)
    </p>
<?php } ?>

<?php include "../inclouds/rodape.php"; ?>
