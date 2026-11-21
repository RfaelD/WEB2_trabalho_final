-- apaga as tabelas antigas (a ordem importa por causa das chaves estrangeiras)
DROP TABLE IF EXISTS visitas;
DROP TABLE IF EXISTS imoveis;
DROP TABLE IF EXISTS usuarios;

-- ----------------------------------------------------------
-- Tabela de usuários (perfil 'cliente' ou 'admin')
-- ----------------------------------------------------------
CREATE TABLE usuarios (
    id         INT          NOT NULL AUTO_INCREMENT,
    perfil     VARCHAR(10)  NOT NULL DEFAULT 'cliente',
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(120) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- Tabela dos itens do domínio: imóveis
-- ----------------------------------------------------------
CREATE TABLE imoveis (
    id         INT           NOT NULL AUTO_INCREMENT,
    nome       VARCHAR(100)  NOT NULL,
    categoria  VARCHAR(30)   NOT NULL,
    valor      DECIMAL(10,2) NOT NULL,
    disponivel TINYINT(1)    NOT NULL DEFAULT 1,
    descricao  TEXT          NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- Tabela das solicitações: visitas agendadas
-- (ligada a usuarios e a imoveis)
-- ----------------------------------------------------------
CREATE TABLE visitas (
    id          INT         NOT NULL AUTO_INCREMENT,
    usuario_id  INT         NOT NULL,
    imovel_id   INT         NOT NULL,
    data_visita DATE        NOT NULL,
    observacoes TEXT        NULL,
    protocolo   VARCHAR(20) NOT NULL,
    status      VARCHAR(15) NOT NULL DEFAULT 'pendente',
    criado_em   DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE (protocolo),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (imovel_id)  REFERENCES imoveis(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------
-- Dados de teste
-- admin@quadrivago.com / admin123   (administrador)
-- maria@email.com      / cliente123 (cliente)
-- joao@email.com       / cliente123 (cliente)
-- As senhas estão guardadas com password_hash().
-- ----------------------------------------------------------
INSERT INTO usuarios (perfil, nome, email, senha_hash) VALUES
('admin',   'Administrador', 'admin@quadrivago.com', '$2y$10$xvY1nehS28bndQknrJVgOuIVl06lDnm.I8.dseYdf0.uIWNczl5fq'),
('cliente', 'Maria Silva',   'maria@email.com',      '$2y$10$Q0rrYRar/OeFF9H9JXob/OSRiD2JERvOXFFENHkvOhDpUcHqtRaOa'),
('cliente', 'João Souza',    'joao@email.com',       '$2y$10$InidVOkmPqiornkqQaM4IuNDivEcm2npMbUyWrRgP/DsImOpdzZoi');

-- os mesmos imóveis do 1º bimestre (dados.php), agora no banco
INSERT INTO imoveis (nome, categoria, valor, disponivel, descricao) VALUES
('Casa simples 2 quartos',            'Casa',           1200.00, 1, 'Casa com 2 quartos, sala, cozinha e quintal.'),
('Sala Comercial, 28m² no Centro',    'Sala-Comercial', 4000.00, 0, 'Sala pequena no centro, com banheiro.'),
('Casa com piscina, 3 quartos',       'Casa',           3500.00, 0, 'Casa com área de lazer e piscina.'),
('Mansão 5 quartos, piscina e suíte', 'Casa',           9000.00, 1, 'Mansão com 5 quartos, suíte master e piscina.'),
('Sala Comercial, 42m² no Centro',    'Sala-Comercial', 1500.00, 1, 'Sala comercial com recepção.'),
('Apartamento Studio Centro',         'Apartamento',    1800.00, 1, 'Studio mobiliado perto do metrô.'),
('Casa simples 2 quartos e suíte',    'Casa',           2400.00, 0, 'Casa com 2 quartos, sendo 1 suíte.'),
('Apartamento 2 quartos Bairro Nobre','Apartamento',    2800.00, 1, 'Apartamento com 2 quartos e vaga de garagem.'),
('Sala Comercial, 60m² no Shopping',  'Sala-Comercial', 4000.00, 1, 'Sala dentro do shopping, ótima para loja.'),
('Apartamento Studio',                'Apartamento',    1100.00, 0, 'Studio compacto.');

-- duas visitas de exemplo (uma da Maria e uma do João)
INSERT INTO visitas (usuario_id, imovel_id, data_visita, observacoes, protocolo, status) VALUES
(2, 1, '2026-12-05', 'Prefiro pela manhã.', 'QUAD_A1B2C3D4E5', 'pendente'),
(3, 4, '2026-12-10', '',                    'QUAD_F6E7D8C9B0', 'pendente');
