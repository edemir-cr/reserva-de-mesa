-- Um banco só, usado por todos os sistemas
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS sistemas CHARACTER SET utf8mb4;
USE sistemas;
CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(80) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL, papel ENUM('cliente','admin') NOT NULL DEFAULT 'cliente');
CREATE TABLE IF NOT EXISTS produtos (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(100) NOT NULL UNIQUE, categoria VARCHAR(40) NOT NULL,
  descricao VARCHAR(200) NOT NULL DEFAULT '', preco DECIMAL(10,2) NOT NULL CHECK (preco >= 0), estoque INT NOT NULL DEFAULT 0 CHECK (estoque >= 0));
CREATE TABLE IF NOT EXISTS pedidos (id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT, origem ENUM('delivery','balcao') NOT NULL,
  endereco VARCHAR(200) NOT NULL DEFAULT '', status ENUM('recebido','preparando','saiu','entregue','cancelado') NOT NULL DEFAULT 'recebido',
  total DECIMAL(10,2) NOT NULL, criado TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (usuario_id) REFERENCES usuarios(id));
CREATE TABLE IF NOT EXISTS pedido_itens (pedido_id INT NOT NULL, produto_id INT NOT NULL, qtd INT NOT NULL CHECK (qtd > 0),
  preco DECIMAL(10,2) NOT NULL, PRIMARY KEY (pedido_id, produto_id),
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE, FOREIGN KEY (produto_id) REFERENCES produtos(id));
CREATE TABLE IF NOT EXISTS notas (id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, caderno VARCHAR(40) NOT NULL DEFAULT 'Geral',
  titulo VARCHAR(120) NOT NULL, texto TEXT NOT NULL, fixada TINYINT NOT NULL DEFAULT 0,
  atualizada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS precos (id INT AUTO_INCREMENT PRIMARY KEY, produto VARCHAR(80) NOT NULL, loja VARCHAR(80) NOT NULL,
  valor DECIMAL(10,2) NOT NULL CHECK (valor > 0), data DATE NOT NULL, UNIQUE (produto, loja));
CREATE TABLE IF NOT EXISTS conhecimento (id INT AUTO_INCREMENT PRIMARY KEY, pergunta VARCHAR(200) NOT NULL UNIQUE, resposta TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS inscricoes (id INT AUTO_INCREMENT PRIMARY KEY, tipo ENUM('maratona','vestibular') NOT NULL,
  nome VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL, telefone VARCHAR(20) NOT NULL, nascimento DATE NOT NULL, opcao VARCHAR(40) NOT NULL,
  criado TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE (tipo, email));

INSERT IGNORE INTO produtos (nome,categoria,descricao,preco,estoque) VALUES
('Pizza de calabresa','Pizzas','Massa fina, calabresa e cebola',39.90,30),('Pizza margherita','Pizzas','Tomate, muçarela e manjericão',37.90,30),
('Hambúrguer da casa','Lanches','Carne 150 g, queijo e salada',24.50,40),('Tapioca de carne de sol','Lanches','Com queijo coalho',18.00,25),
('Suco de manga','Bebidas','Copo de 400 ml',8.00,60),('Suco de uva','Bebidas','Integral, 400 ml',9.50,60),('Pudim','Sobremesas','Fatia',10.00,15);
INSERT IGNORE INTO precos (produto,loja,valor,data) VALUES
('Arroz 1 kg','Mercado A',6.49,CURDATE()),('Arroz 1 kg','Mercado B',5.99,CURDATE()),('Arroz 1 kg','Mercado C',6.79,CURDATE()),
('Feijão 1 kg','Mercado A',8.29,CURDATE()),('Feijão 1 kg','Mercado B',8.99,CURDATE()),('Café 500 g','Mercado A',28.90,CURDATE()),('Café 500 g','Mercado C',26.50,CURDATE());
INSERT IGNORE INTO conhecimento (pergunta,resposta) VALUES
('Qual o horário de atendimento?','Atendemos todos os dias, das 18h às 23h.'),
('Quais as formas de pagamento?','Dinheiro, Pix e cartão na entrega.'),
('Quanto tempo demora a entrega?','Em média de 40 a 60 minutos.');
CREATE TABLE IF NOT EXISTS mesas (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(20) NOT NULL UNIQUE, lugares INT NOT NULL);
CREATE TABLE IF NOT EXISTS reservas (id INT AUTO_INCREMENT PRIMARY KEY, mesa_id INT NOT NULL, nome VARCHAR(80) NOT NULL, telefone VARCHAR(20) NOT NULL,
  pessoas INT NOT NULL, data DATE NOT NULL, hora CHAR(5) NOT NULL, UNIQUE (mesa_id, data, hora), FOREIGN KEY (mesa_id) REFERENCES mesas(id));
INSERT IGNORE INTO mesas (nome,lugares) VALUES ('Mesa 1',2),('Mesa 2',2),('Mesa 3',4),('Mesa 4',4),('Mesa 5',6),('Mesa 6',8);
