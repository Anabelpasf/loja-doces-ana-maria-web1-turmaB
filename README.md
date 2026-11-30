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
Temos as imagens dos doces na pasta fotos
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

### CRUD de fornecedores (pasta fornecedor/)
Criada a tabela fornecedores no banco, com nome da empresa, CNPJ, telefone, e-mail, cidade e descrição do que o fornecedor vende
Adicionados fornecedores de exemplo (chocolates, embalagens, laticínios, frutas, caixas e fitas, açúcar) no banco.sql
Criada a pasta fornecedor com a listagem (fornecedor.php), o formulário (form.php) e a exclusão (excluir.php), no mesmo padrão dos outros módulos
Utilizada a conexão com PDO (conexao.php), o layout padrão da pasta inclouds e prepared statements em todas as consultas

### Listagem de fornecedores (fornecedor.php)
Tabela com ID, empresa, CNPJ, telefone, e-mail, cidade e descrição
Ordenação ao clicar nos títulos das colunas, alternando entre crescente e decrescente com seta indicando a ordem atual
Paginação com 10 fornecedores por página e botões Anterior, Próxima e números das páginas
Coluna e direção validadas com uma lista de valores permitidos
Botões Cadastrar Novo Fornecedor, Editar e Excluir, com mensagem de sucesso ao salvar e aviso quando não é possível excluir

### Cadastro e edição de fornecedores (form.php)
Cadastro e edição unificados em um único formulário
Com id na URL o formulário carrega os dados e faz UPDATE; sem id abre em branco e faz INSERT
Validação do nome da empresa (obrigatório), do CNPJ (14 números, se informado) e do e-mail
Campo de descrição para registrar o que o fornecedor vende

### Exclusão de fornecedores (excluir.php)
Exclusão do fornecedor pelo id, com confirmação antes de excluir
Após excluir, continua na tela de fornecedores

### Painel inicial (index.php)
Corrigidos os contadores do resumo (pedidos, produtos, clientes e categorias) para usarem a conexão PDO e a tabela clientes
Adicionado o acesso rápido para Fornecedores, com ícone de caminhão, no mesmo padrão visual rosa

## Atualizações do projeto

### Organização dos arquivos e funcionalidades CRUD

Foi realizada a reorganização da estrutura do projeto, separando os arquivos em pastas específicas para cada entidade do banco de dados (porque tava tudo espalhado kkk)

**Produtos:**
- 'produtos.php': listagem dos produtos (READ).
- 'form_produto.php': cadastro e edição dos produtos (CREATE e UPDATE).
- 'excluir_produto.php': exclusão dos produtos (DELETE).

**Categorias:**
- 'categorias.php': listagem das categorias (READ).
- 'form_categoria.php': cadastro e edição das categorias (CREATE e UPDATE).
- 'excluir_categoria.php': exclusão das categorias (DELETE).

### Melhorias que eu ana fiz
- Organização dos arquivos em pastas específicas certinhas
- Unificação dos formulários de cadastro e edição (poruqe tinha feito separadomas agora estão juntos no form, como o prof ensinou)
- Ajuste dos caminhos de conexão com o banco de dados e dos arquivos compartilhados
- Implementação de páginas de confirmação antes da exclusão
- Verificação de registros relacionados antes de permitir exclusões, respeitando as chaves estrangeiras lá do banco de dados

### Próximas etapas pra Maria:
Ver meu codigo pra se situar e ver se esta certo
e o desenvolvimento e organização das funcionalidades de clientes, pedidos e formas de pagamento
*Ainda preciso resolver os relatorios



