-- cria o banco de dados

CREATE DATABASE sistema_simples_m1;

-- utilização do banco
USE sistema_simples_m1;


-- desenvolve a tabela de usuário com senha
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(87) NOT NULL,
    senha VARCHAR(255) NOT NULL
);


-- insere um nome de usuario e senha
INSERT INTO usuarios (usuario, senha) VALUES ('admin','123');