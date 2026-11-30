drop database doceanalu_db;
CREATE DATABASE IF NOT EXISTS doceanalu_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE doceanalu_db;

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE produtos (
    id_produto INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    foto VARCHAR(255),
    id_categoria INT,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
);

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome_cliente VARCHAR(150) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(100),
    endereco TEXT
);

CREATE TABLE formaPagamento (
    id_forma_pagamento INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    data_pedido DATE NOT NULL,
    valor_pedido DECIMAL(10,2) NOT NULL DEFAULT 0,
    id_cliente INT,
    id_forma_pagamento INT,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_forma_pagamento) REFERENCES formaPagamento(id_forma_pagamento)
);

CREATE TABLE pedidosProdutos (
    id_pedido INT,
    id_produto INT,
    quantidade INT NOT NULL,
    PRIMARY KEY (id_pedido, id_produto),
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_produto) REFERENCES produtos(id_produto)
);

CREATE TABLE fornecedores (
    id_fornecedor INT AUTO_INCREMENT PRIMARY KEY,
    nome_empresa VARCHAR(150) NOT NULL,
    cnpj VARCHAR(18) not null,
    telefone VARCHAR(20) not null,
    email VARCHAR(100),
    cidade VARCHAR(100),
    descricao TEXT
);

INSERT INTO categorias (nome) VALUES 
('Bolos Caseiros e Gelados'), 
('Doces com Frutas e Coberturas'),
('Docinhos de Festa (Unidade)');

INSERT INTO produtos (nome, preco, foto, id_categoria) VALUES 
('Bolo de Laranja', 30.00, 'bolo_laranja.jpg', 1),
('Bolo de Chocolate', 35.00, 'bolo_chocolate.jpg', 1),
('Bolo Gelado de Maracujá', 9.00, 'bolo_gelado_maracuja.jpg', 1),
('Morango do Amor', 8.00, 'morango_amor.jpg', 2),
('Morango Cravejado', 14.00, 'morango_cravejado.jpg', 2),
('Brigadeiro Tradicional', 3.50, 'brigadeiro.jpg', 3),
('Brigadeiro de Leite Ninho', 4.00, 'ninho.jpg', 3);


INSERT INTO clientes (nome_cliente, email,  telefone, endereco) VALUES 
('Maria Luiza', 'maria@email.com', '41999998888', 'Rua das Flores, 123'),
('João Pedro Mota', 'joao.pedro@email.com',  '41988887777', 'Av. Central, 456'),
('Anabel', 'anabel@email.com', '41977776666', 'Rua XV de Novembro, 789'),
('Ana Silva', 'ana.silva@email.com', '(11) 98765-4321', 'Rua das Flores, 123'),
('Bruno Santos', 'bruno.santos@email.com', '(11) 91234-5678', 'Av. Paulista, 1000'),
('Carla Oliveira', 'carla.oliveira@email.com', '(21) 99887-7665', 'Rua Copacabana, 456'),
('Daniel Souza', 'daniel.souza@email.com', '(31) 98711-2233', 'Rua da Bahia, 789'),
('Eduarda Lima', 'eduarda.lima@email.com', '(41) 97655-4433', 'Av. Batel, 550'),
('Felipe Costa', 'felipe.costa@email.com', '(51) 96544-3322', 'Rua da Praia, 321'),
('Gabriela Rocha', 'gabriela.rocha@email.com', '(61) 95433-2211', 'SQS 204 Bloco A, 12'),
('Lucas Mendes', 'lucas.mendes@email.com', '(71) 94322-1100', 'Av. Oceânica, 890'),
('Mariana Dias', 'mariana.dias@email.com', '(81) 93211-0099', 'Rua do Sol, 45'),
('Nicolas Martins', 'nicolas.martins@email.com', '(31) 92100-9988', 'Av. Afonso Pena, 1500'),
('Patrícia Ramos', 'patricia.ramos@email.com', '(11) 91099-8877', 'Rua Augusta, 500'),
('Rafael Ribeiro', 'rafael.ribeiro@email.com', '(21) 90988-7766', 'Av. Rio Branco, 200'),
('Sabrina Castro', 'sabrina.castro@email.com', '(41) 89877-6655', 'Rua XV de Novembro, 100'),
('Thiago Moreira', 'thiago.moreira@email.com', '(51) 88766-5544', 'Av. Ipiranga, 3000'),
('Vanessa Cardoso', 'vanessa.cardoso@email.com', '(61) 87655-4433', 'CLN 308 Bloco B, 20');

INSERT INTO formaPagamento (nome) VALUES 
('Pix'), 
('Cartão de Crédito'),
('Cartão de debito'),
('Dinheiro');


INSERT INTO pedidos (data_pedido, id_cliente, id_forma_pagamento) VALUES 
('2026-11-05', 1, 1),
('2026-11-05', 2, 2),
('2026-11-05', 3, 4),
('2026-06-01', 1, 1),
('2026-06-02', 2, 4),
('2026-06-03', 3, 1),
('2026-06-04', 4, 3),
('2026-06-05', 5, 4),
('2026-06-06', 6, 1),
('2026-06-07', 7, 2),
('2026-06-08', 8, 1),
('2026-06-09', 9, 3),
('2026-06-10', 10, 4),
('2026-06-11', 11, 4),
('2026-06-12', 12, 2),
('2026-06-13', 13, 3),
('2026-06-14', 14, 1);
INSERT INTO pedidos (data_pedido, valor_pedido, id_cliente, id_forma_pagamento) VALUES
('2026-06-01', 150.50, 1, 1),
('2026-06-02', 89.90, 2, 4),
('2026-06-03', 230.00, 3, 1),
('2026-06-04', 45.00, 4, 3),
('2026-06-05', 120.75, 5, 4),
('2026-06-06', 310.00, 6, 1),
('2026-06-07', 95.50, 7, 2),
('2026-06-08', 180.00, 8, 4),
('2026-06-09', 65.25, 9, 3),
('2026-06-10', 210.00, 10, 2),
('2026-06-11', 140.00, 11, 1),
('2026-06-12', 75.50, 12, 2),
('2026-06-13', 290.00, 13, 3),
('2026-06-14', 110.00, 14, 4),
('2026-06-15', 165.30, 15, 2);

INSERT INTO fornecedores (nome_empresa, cnpj, telefone, email, cidade, descricao) VALUES
('Chocolates Serra Doce', '12.345.678/0001-90', '(41) 3333-1001', 'vendas@serradoce.com.br', 'Curitiba', 'Chocolate em barra, granulado e cobertura para brigadeiros e bolos'),
('Embalagens Bela Festa', '23.456.789/0001-01', '(41) 3333-2002', 'contato@belafesta.com.br', 'São José dos Pinhais', 'Forminhas, caixas para docinhos e sacolas personalizadas'),
('Laticínios Campo Verde', '34.567.890/0001-12', '(42) 3222-3003', 'pedidos@campoverde.com.br', 'Ponta Grossa', 'Leite condensado, creme de leite e leite em pó'),
('Frutas do Vale', '45.678.901/0001-23', '(41) 3444-4004', 'comercial@frutasdovale.com.br', 'Colombo', 'Morangos, laranjas e maracujá frescos'),
('Caixas e Fitas Presente', '56.789.012/0001-34', '(41) 3555-5005', 'atendimento@caixasefitas.com.br', 'Araucária', 'Caixas para bolos, fitas e laços decorativos'),
('Açúcar e Cia Distribuidora', '67.890.123/0001-45', '(41) 3666-6006', 'vendas@acucarecia.com.br', 'Curitiba', 'Açúcar, farinha, fermento e outros ingredientes secos');


INSERT INTO pedidosProdutos (id_pedido, id_produto, quantidade) VALUES 
(1, 1, 1), 
(1, 6, 10),
(2, 3, 3), 
(2, 7, 8), 
(3, 5, 2);

