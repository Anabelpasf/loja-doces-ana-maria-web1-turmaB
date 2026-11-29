
<?php
require_once "../conexao.php";

include "../inclouds/cabecalho.php";
?>

<style>
    .titulo-relatorios {
        color: #c94f83;
        font-weight: bold;
    }

    .card-relatorio {
        background-color: #fff;
        border: 1px solid #f8d7e5;
        border-radius: 18px;
        transition: 0.3s;
        height: 100%;
    }

    .card-relatorio:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(201, 79, 131, 0.15);
    }

    .icone-relatorio {
        font-size: 38px;
        margin-bottom: 15px;
    }

    .card-relatorio h5 {
        color: #a83265;
        font-weight: bold;
    }

    .btn-relatorio {
        background-color: #c94f83;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 8px 20px;
    }

    .btn-relatorio:hover {
        background-color: #a83265;
        color: white;
    }
</style>

<div class="container py-4">

    <div class="text-center mb-5">
        <h2 class="titulo-relatorios">🍓 Central de Relatórios</h2>

        <p class="text-muted">
            Acompanhe as informações e os resultados da Analu Doceria.
        </p>
    </div>

    <div class="row g-4">

        <!-- Relatório de saída de produtos -->
        <div class="col-md-4">
            <div class="card card-relatorio shadow-sm p-4 text-center">

                <div class="icone-relatorio">🍰</div>

                <h5>Saída de produtos</h5>

                <p class="text-muted">
                    Consulte a quantidade de produtos vendidos,
                    as médias por pedido e por dia.
                </p>

                <a href="relatorio_produto_por_pedido.php"
                   class="btn btn-relatorio mt-auto">
                    Acessar relatório
                </a>

            </div>
        </div>

        <!-- Relatório de pedidos por cliente -->
        <div class="col-md-4">
            <div class="card card-relatorio shadow-sm p-4 text-center">

                <div class="icone-relatorio">👥</div>

                <h5>Pedidos por cliente</h5>

                <p class="text-muted">
                    Veja quantos pedidos foram realizados
                    por cada cliente cadastrado.
                </p>

                <a href="relatorio_pedidos_cliente.php"
                   class="btn btn-relatorio mt-auto">
                    Acessar relatório
                </a>

            </div>
        </div>

        <!-- Relatório de pedidos por mês -->
        <div class="col-md-4">
            <div class="card card-relatorio shadow-sm p-4 text-center">

                <div class="icone-relatorio">📊</div>

                <h5>Pedidos por mês</h5>

                <p class="text-muted">
                    Acompanhe a quantidade de pedidos
                    realizados em cada mês.
                </p>

                <a href="relatorio_pedidos_mes.php"
                   class="btn btn-relatorio mt-auto">
                    Acessar relatório
                </a>

            </div>
        </div>

    </div>

</div>

<?php include "../inclouds/rodape.php"; ?>
