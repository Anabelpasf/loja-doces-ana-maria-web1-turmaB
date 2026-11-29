# loja-doces-ana-maria-web1
Vamos criar um sistema de uma loja de doces desenvolvido em PHP e MySQL e algumas novas funcionalidades extras :)


Usamos IA para

ajudar a montar rodapé e cabeçalho;
usamos ia para ordenação, ao clicar em cima dod atributo que queremos ordenas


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
## Atualizações do projeto da parte da Maria

### CRUD de clientes (pasta cliente/)
Criada a pasta cliente com os arquivos do CRUD da tabela clientes
Aplicado o layout padrão com cabeçalho e rodapé da pasta inclouds
Utilizados prepared statements em todas as consultas para evitar SQL Injection

### Listagem de clientes (cliente.php)
Criada a tabela com os clientes cadastrados
Adicionados os botões Novo Cliente, Editar e Excluir
Adicionada mensagem de sucesso ao salvar e aviso quando não é possível excluir

### Cadastro e edição (form.php)
Cadastro e edição unificados em um único formulário
Com id na URL o formulário carrega os dados do cliente e faz UPDATE
Sem id o formulário abre em branco e faz INSERT
Adicionada validação do nome (obrigatório) e do e-mail
Após salvar, volta para a lista de clientes

### Exclusão (excluir.php)
Exclusão do cliente pelo id, enviado por POST com confirmação antes de excluir
Tratado o erro de clientes que possuem pedidos (chave estrangeira)
Após excluir, continua na tela de clientes

### Ordenação e paginação (usamos IA para conseguir implementar ambos)
Ordenação ao clicar nos títulos das colunas (ID, Nome, Telefone, E-mail e Endereço)
Alternância entre crescente e decrescente com seta indicando a ordem atual
Paginação com 5 clientes por página e botões Anterior, Próxima e números das páginas
Coluna e direção validadas com uma lista de valores permitidos, e LIMIT e OFFSET com parâmetros inteiros

### CRUD de pedidos (pasta pedido/)
Criada a pasta pedido com a listagem (pedido.php), o formulário (form.php) e a exclusão (excluir.php), no mesmo padrão dos clientes
Listagem com ID, cliente, data, forma de pagamento e total do pedido, calculado pela soma dos itens
Ordenação pelos títulos das colunas e paginação de 10 pedidos por página
Cadastro e edição unificados, com select de clientes e de formas de pagamento preenchidos pelo banco
Validação do cliente, da forma de pagamento e da data
Exclusão do pedido junto com seus itens, usando transação para não deixar dados pela metade
