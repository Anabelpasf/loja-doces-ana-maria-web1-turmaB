<?php
require "../conexao.php";

// Colunas permitidas para ordenar (chave da URL => coluna do banco)
$colunas = [
    "id" => "id_fornecedor",
    "empresa" => "nome_empresa",
    "cnpj" => "cnpj",
    "telefone" => "telefone",
    "email" => "email",
    "cidade" => "cidade",
    "descricao" => "descricao"
];

$titulos = [
    "id" => "ID",
    "empresa" => "Empresa",
    "cnpj" => "CNPJ",
    "telefone" => "Telefone",
    "email" => "E-mail",
    "cidade" => "Cidade",
    "descricao" => "Descrição"
];

// Coluna e direção: qualquer valor fora da lista usa o padrão
$coluna = "empresa";
if (isset($_GET["coluna"]) && isset($colunas[$_GET["coluna"]])) {
    $coluna = $_GET["coluna"];
}

$ordem = "asc";
if (isset($_GET["ordem"]) && $_GET["ordem"] == "desc") {
    $ordem = "desc";
}

// Paginação
$porPagina = 10;
$total = (int) $pdo->query("SELECT COUNT(*) FROM fornecedores")->fetchColumn();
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

$sql = "SELECT id_fornecedor, nome_empresa, cnpj, telefone, email, cidade, descricao
        FROM fornecedores
        ORDER BY " . $colunas[$coluna] . " " . strtoupper($ordem) . ", id_fornecedor ASC
        LIMIT :limite OFFSET :offset";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":limite", $porPagina, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$fornecedores = $stmt->fetchAll();

// Link do título: clicar de novo na mesma coluna inverte a ordem
function urlOrdenar($chave, $coluna, $ordem) {
    $novaOrdem = "asc";
    if ($chave == $coluna && $ordem == "asc") {
        $novaOrdem = "desc";
    }
    return "fornecedor.php?coluna=" . $chave . "&ordem=" . $novaOrdem;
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

$base = "fornecedor.php?coluna=" . $coluna . "&ordem=" . $ordem . "&pagina=";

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
    <h2 class="mb-0">Fornecedores</h2>
    <a href="form.php" class="btn btn-danger">Cadastrar Novo Fornecedor</a>
</div>

<?php if (isset($_GET["salvo"])) { ?>
    <div class="alert alert-success">Fornecedor salvo com sucesso.</div>
<?php } ?>

<?php if (isset($_GET["erro"])) { ?>
    <div class="alert alert-warning">Não foi possível excluir este fornecedor.</div>
<?php } ?>

<?php if ($total == 0) { ?>
    <p>Nenhum fornecedor cadastrado.</p>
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
                <?php foreach ($fornecedores as $f) { ?>
                    <tr>
                        <td><?php echo $f["id_fornecedor"]; ?></td>
                        <td><?php echo h((string) $f["nome_empresa"]); ?></td>
                        <td><?php echo h((string) $f["cnpj"]); ?></td>
                        <td><?php echo h((string) $f["telefone"]); ?></td>
                        <td><?php echo h((string) $f["email"]); ?></td>
                        <td><?php echo h((string) $f["cidade"]); ?></td>
                        <td><?php echo h(mb_strimwidth((string) $f["descricao"], 0, 60, "...")); ?></td>
                        <td class="text-end">
                            <a href="form.php?id=<?php echo $f["id_fornecedor"]; ?>"
                               class="btn btn-sm btn-outline-secondary">Editar</a>

                            <form action="excluir.php" method="post" class="d-inline"
                                  onsubmit="return confirm('Excluir este fornecedor?');">
                                <input type="hidden" name="id" value="<?php echo $f["id_fornecedor"]; ?>">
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
        (<?php echo $total; ?> fornecedores)
    </p>
<?php } ?>

<?php include "../inclouds/rodape.php"; ?>
