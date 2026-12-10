-- =====================================================
--  Loja Streetwear - Base de dados
--  Importar no phpMyAdmin (separador "Importar")
-- =====================================================
CREATE DATABASE IF NOT EXISTS loja_streetwear CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja_streetwear;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS encomenda_itens, encomendas, produto_tamanhos, produto_imagens, produtos, categorias, utilizadores, admins;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE utilizadores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  telefone VARCHAR(20) NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela SEPARADA para administradores (login próprio do gestor)
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NULL,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT NULL,
  preco DECIMAL(8,2) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  destaque TINYINT(1) NOT NULL DEFAULT 0,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Guarda apenas o NOME do ficheiro; o ficheiro fica em /uploads/produtos/
CREATE TABLE produto_imagens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produto_id INT NOT NULL,
  ficheiro VARCHAR(255) NOT NULL,
  principal TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE produto_tamanhos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produto_id INT NOT NULL,
  tamanho VARCHAR(10) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  UNIQUE KEY uq_prod_tam (produto_id, tamanho),
  FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE encomendas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilizador_id INT NOT NULL,
  nome VARCHAR(100) NOT NULL,
  telefone VARCHAR(20) NOT NULL,
  morada VARCHAR(200) NOT NULL,
  codigo_postal VARCHAR(10) NOT NULL,
  cidade VARCHAR(80) NOT NULL,
  pagamento VARCHAR(30) NOT NULL,
  total DECIMAL(9,2) NOT NULL,
  estado ENUM('pendente','paga','enviada','concluida','cancelada') NOT NULL DEFAULT 'pendente',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
) ENGINE=InnoDB;

CREATE TABLE encomenda_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  encomenda_id INT NOT NULL,
  produto_id INT NULL,
  nome_produto VARCHAR(150) NOT NULL,
  tamanho VARCHAR(10) NOT NULL,
  quantidade INT NOT NULL,
  preco DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (encomenda_id) REFERENCES encomendas(id) ON DELETE CASCADE,
  FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- Dados iniciais ----------
-- Admin por defeito:  admin@loja.pt  /  Admin123!   (MUDA A PASSWORD DEPOIS!)
INSERT INTO admins (nome, email, password) VALUES ('Administrador', 'admin@loja.pt', '$2y$10$oy2OPDrClu46ahzk8riWUeTJIAiTww8VHKcHQ8RUuDKUxD2xAx5Te');

INSERT INTO categorias (nome, slug) VALUES
 ('T-Shirts','t-shirts'), ('Hoodies','hoodies'), ('Calças','calcas'), ('Acessórios','acessorios');

INSERT INTO produtos (categoria_id, nome, descricao, preco, destaque) VALUES
 (1,'Oversized Tee Noir','T-shirt oversized em algodão 100% pesado (240gsm). Corte largo, ombros descaídos e gola reforçada.',29.90,1),
 (2,'Hoodie Shadow','Hoodie com capuz forrado, bolso canguru e interior felpudo. Estética minimalista e muito conforto.',59.90,1),
 (3,'Cargo Pants Slate','Calças cargo com bolsos laterais e cintura ajustável. Tecido resistente em cinzento escuro.',54.90,1),
 (4,'Cap Essential','Boné de aba curva em cinzento grafite com fecho ajustável.',19.90,0),
 (1,'Graphic Tee Ash','T-shirt com gráfico frontal em serigrafia. Algodão macio e corte regular.',32.90,1),
 (2,'Zip Hoodie Graphite','Hoodie com fecho total, capuz duplo e bolsos laterais.',64.90,0);

INSERT INTO produto_tamanhos (produto_id, tamanho, stock) VALUES
 (1,'S',10),(1,'M',15),(1,'L',12),(1,'XL',6),
 (2,'S',5),(2,'M',10),(2,'L',10),(2,'XL',4),
 (3,'S',6),(3,'M',8),(3,'L',8),(3,'XL',0),
 (4,'Único',20),
 (5,'S',8),(5,'M',10),(5,'L',10),
 (6,'M',7),(6,'L',7),(6,'XL',3);
