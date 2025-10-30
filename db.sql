
CREATE DATABASE gerenciador_tarefas;
USE gerenciador_tarefas;

CREATE TABLE Usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE Tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    descricao TEXT NOT NULL,
    setor VARCHAR(100) NOT NULL,
    prioridade ENUM('baixa', 'media', 'alta') NOT NULL,
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('a_fazer', 'fazendo', 'pronto') NOT NULL DEFAULT 'a_fazer',
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id) ON DELETE CASCADE
);

CREATE VIEW vw_tarefas_com_usuario AS
SELECT 
    t.id, t.descricao, t.setor, t.prioridade, t.data_cadastro, t.status,
    u.nome AS usuario_nome, u.email AS usuario_email
FROM Tarefas t
JOIN Usuarios u ON t.id_usuario = u.id;

INSERT INTO Usuarios (nome, email) VALUES ('João Silva', 'joao@email.com');
INSERT INTO Tarefas (id_usuario, descricao, setor, prioridade) VALUES (1, 'Revisar produção de leite', 'Produção', 'alta');