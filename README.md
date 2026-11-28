# loja-doces-ana-maria-web1
Vamos criar um sistema de uma loja de doces desenvolvido em PHP e MySQL e algumas novas funcionalidades extras :)


<?php include "cabecalho.php"; ?>

<h2>Página inicial</h2>
<p>Conteúdo da página.</p>

<?php include "rodape.php"; ?>

incluir icones no rodape
ajustar visual com bootstrap rodape e cabecalho



## Atualizações do projeto da parte da ana

### Cabeçalho e rodapé
Personalizado o cabeçalho da Analu Doceria
Adicionada identidade visual em tons de rosa
Incluído o Bootstrap para melhorar a organização e responsividade.
Personalizado o rodapé com informações da doceria quea maria colocou

### (index.php)
Desenvolvido o painel inicial administrativo.
Adicionada uma seção de boas-vindas
Criados indicadores de pedidos, produtos e clientes
Adicionados atalhos para as páginas administrativas
Aplicados estilos personalizados com Bootstrap e CSS que é o que escolhemos de extra
Organizado o layout para facilitar a navegação pelo sistema

### Imagens dos produtos
Temos asimagens dos doces na pasta fotos
Imagens reservadas para utilização na página de produtos


## CRUD de Produtos

Foi feito o CRUD dps produtos da Analu Doceria utilizando PHP, PDO, MySQL e Bootstrap

### Funcionalidades implementadas
- Listagem dos produtos cadastrados
- Exibição de fotos, preços e categorias
- Agora a gente pode cadastrar novos produtos
- Podemos editar as informações dos produtos tambiem
- Podemos excluir produtos
- Validação dos campos obrigatórios
- Proteção contra exclusão de produtos vinculados a pedidos
- Utilização de consultas preparadas com PDO

### Arquivos criados
- 'produtos.php'
- 'cadastrar_produto.php'
- 'editar_produto.php'
- 'excluir_produto.php'
