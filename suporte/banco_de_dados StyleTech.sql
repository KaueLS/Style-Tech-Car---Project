CREATE DATABASE StyleTechCar;
USE StyleTechCar;


CREATE TABLE `usuario` (
    `id_usuario` INT(11) NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `senha` VARCHAR(255) NOT NULL, -- Armazenar a senha HASHEADA (Ex: usando password_hash() do PHP)
    `telefone` VARCHAR(20) NULL,
    `cpf` VARCHAR(14) NOT NULL UNIQUE,
    `cep` VARCHAR(10) NOT NULL,
    `logradouro` VARCHAR(100) NOT NULL,
    `numero` VARCHAR(10) NOT NULL,
    `bairro` VARCHAR(50) NOT NULL,
    `cidade` VARCHAR(50) NOT NULL,
    `uf` CHAR(2) NOT NULL,
    PRIMARY KEY (`id_usuario`)
);
CREATE TABLE `carro_estilizado` (
    `id_carro_est` INT(11) NOT NULL AUTO_INCREMENT,
    `marca` VARCHAR(50) NOT NULL,
    `modelo` VARCHAR(50) NOT NULL,
    `ano` YEAR NOT NULL,
    `tema_estilo` VARCHAR(50) NOT NULL, -- Ex: Anime, Filmes, Esportes
    `descricao` TEXT NULL,
    `valor` DECIMAL(10,2) NOT NULL,
    `imagem_url` VARCHAR(255) NULL, -- Caminho para a imagem
    `disponivel` BOOLEAN NOT NULL DEFAULT 1,
    PRIMARY KEY (`id_carro_est`)
);

CREATE TABLE `carro_cliente` (
    `id_carro_cli` INT(11) NOT NULL AUTO_INCREMENT,
    `id_usuario` INT(11) NOT NULL, -- Chave Estrangeira
    `marca` VARCHAR(50) NOT NULL,
    `modelo` VARCHAR(50) NOT NULL,
    `ano` YEAR NOT NULL,
    `cor` VARCHAR(30) NOT NULL,
    PRIMARY KEY (`id_carro_cli`),
    -- Definindo a Chave Estrangeira (FOREIGN KEY)
    FOREIGN KEY (`id_usuario`) REFERENCES `usuario`(`id_usuario`)
        ON DELETE CASCADE -- Se o usuário for excluído, os carros dele também
        ON UPDATE CASCADE
);
-- Clientes
INSERT INTO clientes (nome, senha, telefone, email, cpf, cep) VALUES
('Eduardo','123456','1199999-9999','eduardo@gmail.com'),
('Gustavo','456123','1198888-8888','gustavo@gmail.com'),
('Kaue','789456','1197777-7777','kaue@gmail.com');
 
-- Administradores
INSERT INTO administradores (email, senha) VALUES
('Admin1','admin1','admin123'),
('Admin2','admin2','admin456'),
('Admin3','admin3','admin789');

-- ***************************************************************
-- REQUISITO 1: CRIAR, USAR E APAGAR O BANCO DE DADOS
-- ***************************************************************

-- Apagar o banco de dados (se existir)
DROP DATABASE IF EXISTS `styletech_car_completo`;

-- Criar o banco de dados (usando um nome ligeiramente diferente para evitar conflito com o setup anterior)
CREATE DATABASE IF NOT EXISTS `styletech_car_completo` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar o banco de dados
USE `styletech_car_completo`;


-- ***************************************************************
-- REQUISITO 2: CRIAR, ALTERAR E APAGAR TABELAS
-- ***************************************************************

-- 1. Criação da tabela USUARIOS (Ajustada para o novo banco)
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id_usuario` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `senha` VARCHAR(255) NOT NULL,
    `tipo_usuario` ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente',
    `cpf` VARCHAR(14) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Criação da tabela SERVICOS
CREATE TABLE IF NOT EXISTS `servicos` (
    `id_servico` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nome_servico` VARCHAR(100) NOT NULL UNIQUE,
    `descricao` TEXT,
    `preco_base` DECIMAL(10, 2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Criação da tabela CARROS
CREATE TABLE IF NOT EXISTS `carros` (
    `id_carro` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_usuario` INT UNSIGNED NOT NULL, -- FK para o dono do carro
    `marca` VARCHAR(50),
    `modelo` VARCHAR(100) NOT NULL,
    `ano` YEAR,
    `placa` VARCHAR(8) NOT NULL UNIQUE,
    FOREIGN KEY (`id_usuario`) REFERENCES `usuarios`(`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. Criação da tabela PEDIDOS (Tabela de Junção/Transação)
CREATE TABLE IF NOT EXISTS `pedidos` (
    `id_pedido` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_usuario` INT UNSIGNED NOT NULL, -- FK para quem fez o pedido (o cliente)
    `id_carro` INT UNSIGNED NOT NULL,
    `id_servico` INT UNSIGNED NOT NULL,
    `data_pedido` DATE NOT NULL,
    `status_pedido` ENUM('Pendente', 'Em Andamento', 'Concluído', 'Cancelado') NOT NULL DEFAULT 'Pendente',
    `valor_total` DECIMAL(10, 2) NOT NULL,
    
    FOREIGN KEY (`id_usuario`) REFERENCES `usuarios`(`id_usuario`) ON DELETE RESTRICT,
    FOREIGN KEY (`id_carro`) REFERENCES `carros`(`id_carro`) ON DELETE RESTRICT,
    FOREIGN KEY (`id_servico`) REFERENCES `servicos`(`id_servico`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Exemplo de Alterar Tabela (Adicionando uma coluna)
ALTER TABLE `servicos` ADD COLUMN `tempo_estimado_horas` INT NULL DEFAULT 8 AFTER `preco_base`;

-- Exemplo de Apagar Tabela (Se fosse necessário, mas não apagaremos as tabelas principais)
-- DROP TABLE IF EXISTS `alguma_tabela_antiga`;


-- O script foi feito para simular um grupo de 3 integrantes, com 3 registros por integrante (total de 9)
-- (Manteremos 9 registros no total para simplificar o script)

-- INSERIR DADOS NA TABELA USUARIOS (3 clientes + 1 admin)
-- Senhas HASH para 'senha123', 'senha456', 'senha789', 'admin123'
INSERT INTO `usuarios` (`nome`, `email`, `senha`, `tipo_usuario`, `cpf`) VALUES
('João Silva (Cliente)', 'joao@cliente.com', '$2y$10$wT.f/xOqZ0YfWn/N1XoE.u/m7.g3.yN5X8y2uN7X2Q5H0p3A6r9d.', 'cliente', '111.111.111-11'),
('Maria Souza (Cliente)', 'maria@cliente.com', '$2y$10$wT.f/xOqZ0YfWn/N1XoE.u/m7.g3.yN5X8y2uN7X2Q5H0p3A6r9d.', 'cliente', '222.222.222-22'),
('Pedro Santos (Cliente)', 'pedro@cliente.com', '$2y$10$wT.f/xOqZ0YfWn/N1XoE.u/m7.g3.yN5X8y2uN7X2Q5H0p3A6r9d.', 'cliente', '333.333.333-33'),
('Admin Master', 'admin@style.com', '$2y$10$QO0pW8fL05hY7tH0bW1Zl.p7.w8fL05hY7tH0bW1Zl', 'admin', '000.000.000-00');

-- INSERIR DADOS NA TABELA SERVICOS
INSERT INTO `servicos` (`nome_servico`, `descricao`, `preco_base`, `tempo_estimado_horas`) VALUES
('Envelopamento Completo', 'Muda a cor do veículo com vinil premium.', 3500.00, 24),
('Polimento Cristalizado', 'Restauração de brilho e proteção da pintura.', 500.00, 4),
('Tuning de Motor N1', 'Ajuste de performance básico (reprogramação da ECU).', 1800.00, 6),
('Instalação de Rodas', 'Montagem e balanceamento de um novo conjunto de rodas.', 350.00, 2),
('Higienização Interna', 'Limpeza detalhada de estofados e carpetes.', 450.00, 5);


-- INSERIR DADOS NA TABELA CARROS (Relacionado aos usuários acima)
INSERT INTO `carros` (`id_usuario`, `marca`, `modelo`, `ano`, `placa`) VALUES
(1, 'Ford', 'Focus Titanium', 2018, 'ABC-1234'), -- Carro do João
(1, 'Chevrolet', 'Onix Plus', 2021, 'DEF-5678'), -- Carro do João
(2, 'BMW', '320i', 2020, 'GHI-9012'),      -- Carro da Maria
(2, 'Renault', 'Kwid', 2022, 'JKL-3456'),   -- Carro da Maria
(3, 'Toyota', 'Corolla XEi', 2019, 'MNO-7890'), -- Carro do Pedro
(3, 'Volkswagen', 'Golf GTI', 2017, 'PQR-1357'); -- Carro do Pedro


-- INSERIR DADOS NA TABELA PEDIDOS (Relacionado a todos)
INSERT INTO `pedidos` (`id_usuario`, `id_carro`, `id_servico`, `data_pedido`, `status_pedido`, `valor_total`) VALUES
(1, 1, 1, '2025-10-01', 'Em Andamento', 3500.00), -- João, Focus, Envelopamento
(1, 2, 2, '2025-10-05', 'Concluído', 500.00),    -- João, Onix, Polimento
(2, 3, 3, '2025-10-10', 'Pendente', 1800.00),     -- Maria, BMW, Tuning
(2, 4, 4, '2025-10-12', 'Cancelado', 350.00),   -- Maria, Kwid, Rodas
(3, 5, 2, '2025-10-15', 'Em Andamento', 500.00), -- Pedro, Corolla, Polimento
(3, 6, 1, '2025-10-20', 'Pendente', 3500.00);    -- Pedro, Golf, Envelopamento


-- ATUALIZAR REGISTROS
-- Atualiza o CPF do cliente Maria
UPDATE `usuarios` SET `cpf` = '222.111.000-99' WHERE `id_usuario` = 2;

-- Atualiza o preço do Polimento
UPDATE `servicos` SET `preco_base` = 550.00 WHERE `id_servico` = 2;

-- Atualiza o status do pedido do Pedro
UPDATE `pedidos` SET `status_pedido` = 'Concluído', `valor_total` = 550.00 WHERE `id_pedido` = 5;

-- DELETAR REGISTROS
-- Deleta o serviço de Tuning de Motor N1, pois foi substituído por outro
DELETE FROM `servicos` WHERE `id_servico` = 3; 

-- Deleta o carro Kwid da Maria, pois ela o vendeu
DELETE FROM `carros` WHERE `id_carro` = 4;

-- Backup da tabela USUARIOS
CREATE TABLE `usuarios_backup` LIKE `usuarios`;
INSERT INTO `usuarios_backup` SELECT * FROM `usuarios`;

-- Backup da tabela SERVICOS
CREATE TABLE `servicos_backup` LIKE `servicos`;
INSERT INTO `servicos_backup` SELECT * FROM `servicos`;

-- Backup da tabela CARROS
CREATE TABLE `carros_backup` LIKE `carros`;
INSERT INTO `carros_backup` SELECT * FROM `carros`;

-- Backup da tabela PEDIDOS
CREATE TABLE `pedidos_backup` LIKE `pedidos`;
INSERT INTO `pedidos_backup` SELECT * FROM `pedidos`;


-- 1. Consultar todos os dados da tabela USUARIOS
SELECT * FROM `usuarios`; 

-- 2. Consultar todos os dados da tabela SERVICOS
SELECT * FROM `servicos`;

-- 3. Consultar todos os dados da tabela CARROS
SELECT * FROM `carros`;

-- 4. Consultar todos os dados da tabela PEDIDOS
SELECT * FROM `pedidos`;


-- 1. Nome, Email e Tipo de todos os usuários
SELECT `nome`, `email`, `tipo_usuario` FROM `usuarios` ORDER BY `nome` ASC;

-- 2. Nome do Serviço e Preço Base (serviços acima de R$ 500)
SELECT `nome_servico`, `preco_base` FROM `servicos` WHERE `preco_base` > 500.00;

-- 3. Marca e Modelo dos carros do ano 2020 em diante
SELECT `marca`, `modelo`, `ano` FROM `carros` WHERE `ano` >= 2020;

-- 4. ID do Pedido, Status e Valor Total, ordenados por data
SELECT `id_pedido`, `status_pedido`, `valor_total` FROM `pedidos` ORDER BY `data_pedido` DESC;

-- 5. Contagem de clientes por tipo de usuário (Agrupamento)
SELECT `tipo_usuario`, COUNT(`id_usuario`) AS total_usuarios FROM `usuarios` GROUP BY `tipo_usuario`;


-- 1. Quais serviços cada cliente solicitou (usando JOIN implícito - vírgula)
SELECT 
    U.nome AS Cliente,
    S.nome_servico AS Servico_Solicitado,
    P.status_pedido AS Status
FROM 
    usuarios U, pedidos P, servicos S
WHERE 
    U.id_usuario = P.id_usuario AND P.id_servico = S.id_servico;

-- 2. Carros e seus donos
SELECT 
    C.marca, C.modelo, C.placa, U.nome AS Dono
FROM 
    carros C, usuarios U
WHERE 
    C.id_usuario = U.id_usuario;

-- 3. Pedidos que estão 'Em Andamento' com nome do cliente e modelo do carro
SELECT 
    U.nome AS Cliente, 
    C.modelo AS Carro, 
    P.data_pedido
FROM 
    usuarios U, carros C, pedidos P
WHERE 
    P.id_usuario = U.id_usuario AND P.id_carro = C.id_carro
    AND P.status_pedido = 'Em Andamento';

-- 4. Serviços e quantos pedidos cada um recebeu
SELECT
    S.nome_servico,
    COUNT(P.id_servico) AS Total_Pedidos
FROM
    servicos S, pedidos P
WHERE
    S.id_servico = P.id_servico
GROUP BY S.nome_servico;

-- 5. Clientes que nunca tiveram um pedido cancelado (LEFT JOIN com verificação NULL)
SELECT
    U.nome
FROM
    usuarios U
LEFT JOIN
    pedidos P ON U.id_usuario = P.id_usuario AND P.status_pedido = 'Cancelado'
WHERE
    P.id_usuario IS NULL AND U.tipo_usuario = 'cliente';

-- 1. Detalhes completos do pedido (cliente, carro, serviço, valor)
SELECT
    U.nome AS Cliente,
    C.marca,
    C.modelo,
    S.nome_servico AS Servico,
    P.valor_total
FROM
    pedidos P
INNER JOIN usuarios U ON P.id_usuario = U.id_usuario
INNER JOIN carros C ON P.id_carro = C.id_carro
INNER JOIN servicos S ON P.id_servico = S.id_servico;

-- 2. Quais carros já receberam o serviço de 'Envelopamento Completo'
SELECT
    C.marca, C.modelo, C.placa
FROM
    carros C
INNER JOIN pedidos P ON C.id_carro = P.id_carro
INNER JOIN servicos S ON P.id_servico = S.id_servico
WHERE
    S.nome_servico = 'Envelopamento Completo';

-- 3. Pedidos concluídos e seus valores
SELECT
    P.id_pedido, U.nome AS Cliente, P.valor_total, P.data_pedido
FROM
    pedidos P
INNER JOIN usuarios U ON P.id_usuario = U.id_usuario
WHERE
    P.status_pedido = 'Concluído';

-- 4. Carros de clientes (excluindo o admin)
SELECT
    C.modelo, U.nome AS Dono
FROM
    carros C
INNER JOIN usuarios U ON C.id_usuario = U.id_usuario
WHERE
    U.tipo_usuario = 'cliente';

-- 5. Serviços que foram pedidos mais de uma vez
SELECT
    S.nome_servico,
    COUNT(P.id_servico) AS Total_Solicitacoes
FROM
    servicos S
INNER JOIN pedidos P ON S.id_servico = P.id_servico
GROUP BY S.nome_servico
HAVING Total_Solicitacoes > 1;

-- 1. View de Clientes Ativos (exclui o admin)
CREATE VIEW `vw_clientes_ativos` AS
SELECT 
    id_usuario, nome, email, cpf 
FROM 
    usuarios 
WHERE 
    tipo_usuario = 'cliente';

-- 2. View de Pedidos em Andamento (Detalhado)
CREATE VIEW `vw_pedidos_andamento` AS
SELECT
    P.id_pedido, U.nome AS Cliente, C.modelo AS Carro, S.nome_servico AS Servico, P.valor_total
FROM
    pedidos P
INNER JOIN usuarios U ON P.id_usuario = U.id_usuario
INNER JOIN carros C ON P.id_carro = C.id_carro
INNER JOIN servicos S ON P.id_servico = S.id_servico
WHERE
    P.status_pedido = 'Em Andamento';

-- 3. View de Serviços Caros (Preço acima da média)
CREATE VIEW `vw_servicos_caros` AS
SELECT
    nome_servico, preco_base, tempo_estimado_horas
FROM
    servicos
WHERE
    preco_base > (SELECT AVG(preco_base) FROM servicos);

-- 4. View de Carros Antigos (Anos 2018 ou anteriores)
CREATE VIEW `vw_carros_antigos` AS
SELECT
    marca, modelo, ano, placa, id_usuario
FROM
    carros
WHERE
    ano <= 2018;

-- 5. View de Resumo de Vendas por Serviço
CREATE VIEW `vw_resumo_vendas_servico` AS
SELECT
    S.nome_servico,
    COUNT(P.id_pedido) AS Total_Pedidos,
    SUM(P.valor_total) AS Receita_Total
FROM
    servicos S
LEFT JOIN pedidos P ON S.id_servico = P.id_servico
GROUP BY S.nome_servico;


-- Testando as Views
SELECT * FROM `vw_clientes_ativos`;
SELECT * FROM `vw_pedidos_andamento`;
SELECT * FROM `vw_servicos_caros`;

-- Configuração do delimitador para Procedures e Functions
DELIMITER //

-- PROCEDURES (MÍNIMO 5)

-- 1. Procedure SEM parâmetro: Lista todos os serviços e preços
CREATE PROCEDURE `sp_listar_servicos_e_precos` ()
BEGIN
    SELECT nome_servico, preco_base FROM servicos ORDER BY preco_base DESC;
END //

-- 2. Procedure COM parâmetro: Busca pedidos por status
CREATE PROCEDURE `sp_buscar_pedidos_por_status` (IN p_status ENUM('Pendente', 'Em Andamento', 'Concluído', 'Cancelado'))
BEGIN
    SELECT 
        P.id_pedido, U.nome AS Cliente, C.modelo AS Carro, P.data_pedido
    FROM 
        pedidos P
    INNER JOIN usuarios U ON P.id_usuario = U.id_usuario
    INNER JOIN carros C ON P.id_carro = C.id_carro
    WHERE 
        P.status_pedido = p_status;
END //

-- 3. Procedure COM parâmetro: Atualiza o preço de um serviço
CREATE PROCEDURE `sp_ajustar_preco_servico` (IN p_id INT, IN p_novo_preco DECIMAL(10, 2))
BEGIN
    UPDATE servicos SET preco_base = p_novo_preco WHERE id_servico = p_id;
    SELECT nome_servico, preco_base FROM servicos WHERE id_servico = p_id;
END //

-- 4. Procedure SEM parâmetro: Contagem total de clientes (não-admin)
CREATE PROCEDURE `sp_contar_clientes` (OUT o_total_clientes INT)
BEGIN
    SELECT COUNT(id_usuario) INTO o_total_clientes FROM usuarios WHERE tipo_usuario = 'cliente';
END //

-- 5. Procedure COM parâmetro: Muda o status de um pedido
CREATE PROCEDURE `sp_mudar_status_pedido` (IN p_id INT, IN p_novo_status ENUM('Pendente', 'Em Andamento', 'Concluído', 'Cancelado'))
BEGIN
    UPDATE pedidos SET status_pedido = p_novo_status WHERE id_pedido = p_id;
END //


-- FUNÇÕES (MÍNIMO 5)

-- 1. Função SEM parâmetro: Retorna o valor médio dos serviços
CREATE FUNCTION `fn_preco_medio_servicos` ()
RETURNS DECIMAL(10, 2)
READS SQL DATA
BEGIN
    DECLARE v_media DECIMAL(10, 2);
    SELECT AVG(preco_base) INTO v_media FROM servicos;
    RETURN v_media;
END //

-- 2. Função COM parâmetro: Calcula o valor total de pedidos de um cliente
CREATE FUNCTION `fn_valor_gasto_cliente` (p_id_usuario INT)
RETURNS DECIMAL(10, 2)
READS SQL DATA
BEGIN
    DECLARE v_total DECIMAL(10, 2);
    SELECT SUM(valor_total) INTO v_total FROM pedidos WHERE id_usuario = p_id_usuario AND status_pedido <> 'Cancelado';
    RETURN COALESCE(v_total, 0.00);
END //

-- 3. Função COM parâmetro: Retorna o ID do cliente pelo nome
CREATE FUNCTION `fn_get_id_cliente_por_nome` (p_nome VARCHAR(255))
RETURNS INT UNSIGNED
READS SQL DATA
BEGIN
    DECLARE v_id INT UNSIGNED;
    SELECT id_usuario INTO v_id FROM usuarios WHERE nome = p_nome AND tipo_usuario = 'cliente' LIMIT 1;
    RETURN v_id;
END //

-- 4. Função COM parâmetro: Retorna a descrição do status do pedido
CREATE FUNCTION `fn_descricao_status_pedido` (p_status ENUM('Pendente', 'Em Andamento', 'Concluído', 'Cancelado'))
RETURNS VARCHAR(50)
DETERMINISTIC
BEGIN
    CASE p_status
        WHEN 'Pendente' THEN RETURN 'Aguardando aprovação/pagamento inicial';
        WHEN 'Em Andamento' THEN RETURN 'O serviço está sendo executado';
        WHEN 'Concluído' THEN RETURN 'Serviço finalizado e pronto para entrega';
        ELSE RETURN 'O pedido foi cancelado ou não realizado';
    END CASE;
END //

-- 5. Função SEM parâmetro: Retorna a data do pedido mais antigo
CREATE FUNCTION `fn_data_primeiro_pedido` ()
RETURNS DATE
READS SQL DATA
BEGIN
    DECLARE v_data DATE;
    SELECT MIN(data_pedido) INTO v_data FROM pedidos;
    RETURN v_data;
END //


-- Resetar o delimitador
DELIMITER ;


-- Testando Procedures e Functions
CALL `sp_listar_servicos_e_precos`();
CALL `sp_buscar_pedidos_por_status`('Concluído');
CALL `sp_ajustar_preco_servico`(4, 400.00); -- Ajusta o preço da Instalacao de Rodas
SELECT `fn_preco_medio_servicos`() AS Preco_Medio;
SELECT `fn_valor_gasto_cliente`(1) AS Total_Gasto_Joao;

DELIMITER //

-- Exemplo 1: Inserção de Novo Carro (Commit se a placa for única)
CREATE PROCEDURE `sp_inserir_novo_carro` (
    IN p_id_usuario INT UNSIGNED, 
    IN p_marca VARCHAR(50), 
    IN p_modelo VARCHAR(100), 
    IN p_ano YEAR, 
    IN p_placa VARCHAR(8),
    OUT o_status VARCHAR(50)
)
BEGIN
    DECLARE EXIT HANDLER FOR 1062 -- Código de erro para UNIQUE constraint violation (duplicidade)
    BEGIN
        SET o_status = 'ERRO: Placa ou usuário inválido. ROLLBACK executado.';
        ROLLBACK;
    END;

    START TRANSACTION;
    
    INSERT INTO `carros` (`id_usuario`, `marca`, `modelo`, `ano`, `placa`) 
    VALUES (p_id_usuario, p_marca, p_modelo, p_ano, p_placa);
    
    -- Exemplo de lógica condicional simples:
    IF ROW_COUNT() > 0 THEN
        SET o_status = 'SUCESSO: Novo carro inserido. COMMIT executado.';
        COMMIT;
    ELSE
        SET o_status = 'ERRO: Falha na inserção. ROLLBACK executado.';
        ROLLBACK;
    END IF;
END //

-- Exemplo 2: Inserção de Pedido com Checagem de Preço
CREATE PROCEDURE `sp_inserir_pedido_seguro` (
    IN p_id_usuario INT UNSIGNED,
    IN p_id_carro INT UNSIGNED,
    IN p_id_servico INT UNSIGNED,
    IN p_data DATE,
    IN p_valor_total DECIMAL(10, 2),
    OUT o_status VARCHAR(100)
)
BEGIN
    DECLARE v_preco_base DECIMAL(10, 2);
    
    -- Busca o preço base do serviço
    SELECT preco_base INTO v_preco_base FROM servicos WHERE id_servico = p_id_servico;
    
    -- Se o valor total for muito baixo (ex: menos de 50% do preço base), impede a inserção
    IF p_valor_total < (v_preco_base * 0.5) THEN
        SET o_status = 'ERRO: Valor total muito baixo. ROLLBACK executado.';
        -- Não inicia a transação, ou faz um ROLLBACK imediato se a transação já tivesse começado
    ELSE
        START TRANSACTION;
        
        INSERT INTO `pedidos` (`id_usuario`, `id_carro`, `id_servico`, `data_pedido`, `valor_total`)
        VALUES (p_id_usuario, p_id_carro, p_id_servico, p_data, p_valor_total);
        
        IF ROW_COUNT() > 0 THEN
            SET o_status = 'SUCESSO: Pedido inserido com COMMIT.';
            COMMIT;
        ELSE
            SET o_status = 'ERRO: Falha na inserção do pedido. ROLLBACK executado.';
            ROLLBACK;
        END IF;
    END IF;
END //

-- Exemplo 3, 4 e 5: Implementação de Procedures de Inserção com validação adicional (Exemplo em Bloco)

-- Exemplo 3: Inserir Serviço (Validando se o preço é positivo)
CREATE PROCEDURE `sp_inserir_servico_valido` (
    IN p_nome VARCHAR(100), 
    IN p_descricao TEXT, 
    IN p_preco DECIMAL(10, 2),
    OUT o_status VARCHAR(50)
)
BEGIN
    IF p_preco <= 0 THEN
        SET o_status = 'ERRO: Preço deve ser positivo. ROLLBACK.';
    ELSE
        START TRANSACTION;
        INSERT INTO `servicos` (`nome_servico`, `descricao`, `preco_base`) 
        VALUES (p_nome, p_descricao, p_preco);
        
        IF ROW_COUNT() > 0 THEN
            SET o_status = 'SUCESSO: Serviço inserido. COMMIT.';
            COMMIT;
        ELSE
            SET o_status = 'ERRO: Falha na inserção. ROLLBACK.';
            ROLLBACK;
        END IF;
    END IF;
END //

-- Exemplo 4: Tentativa de Inserção de Usuário (Com rollback caso o CPF já exista - 1062)
CREATE PROCEDURE `sp_inserir_usuario_seguro` (
    IN p_nome VARCHAR(255), 
    IN p_email VARCHAR(255), 
    IN p_senha VARCHAR(255), 
    IN p_cpf VARCHAR(14),
    OUT o_status VARCHAR(50)
)
BEGIN
    DECLARE EXIT HANDLER FOR 1062 -- UNIQUE constraint
    BEGIN
        SET o_status = 'ERRO: Email ou CPF já existe. ROLLBACK.';
        ROLLBACK;
    END;

    START TRANSACTION;
    INSERT INTO `usuarios` (`nome`, `email`, `senha`, `tipo_usuario`, `cpf`) 
    VALUES (p_nome, p_email, p_senha, 'cliente', p_cpf);
    
    IF ROW_COUNT() > 0 THEN
        SET o_status = 'SUCESSO: Usuário inserido. COMMIT.';
        COMMIT;
    ELSE
        SET o_status = 'ERRO: Falha na inserção. ROLLBACK.';
        ROLLBACK;
    END IF;
END //

-- Exemplo 5: Inserir Pedido Apenas se o Carro for Antigo (Ano <= 2017)
CREATE PROCEDURE `sp_pedido_carros_antigos` (
    IN p_id_usuario INT UNSIGNED,
    IN p_id_carro INT UNSIGNED,
    IN p_id_servico INT UNSIGNED,
    OUT o_status VARCHAR(100)
)
BEGIN
    DECLARE v_ano YEAR;
    
    SELECT ano INTO v_ano FROM carros WHERE id_carro = p_id_carro;
    
    IF v_ano <= 2017 THEN
        START TRANSACTION;
        INSERT INTO `pedidos` (`id_usuario`, `id_carro`, `id_servico`, `data_pedido`, `valor_total`)
        VALUES (p_id_usuario, p_id_carro, p_id_servico, CURDATE(), (SELECT preco_base FROM servicos WHERE id_servico = p_id_servico));
        
        IF ROW_COUNT() > 0 THEN
            SET o_status = 'SUCESSO: Pedido para carro antigo inserido. COMMIT.';
            COMMIT;
        ELSE
            SET o_status = 'ERRO: Falha. ROLLBACK.';
            ROLLBACK;
        END IF;
    ELSE
        SET o_status = 'ERRO: Carro muito novo (Ano > 2017). Não inserido. ROLLBACK.';
    END IF;
END //

DELIMITER ;

-- Testando os Procedimentos com Commit/Rollback
-- Chamada de teste 1: Sucesso (Placa Única)
CALL `sp_inserir_novo_carro`(3, 'Tesla', 'Model 3', 2024, 'TES-0001', @status_carro1);
SELECT @status_carro1;
-- Chamada de teste 2: Falha (Placa Duplicada)
CALL `sp_inserir_novo_carro`(3, 'Tesla', 'Model 3', 2024, 'TES-0001', @status_carro2); 
SELECT @status_carro2;

DELIMITER //

-- 1. Trigger: Define o valor total do pedido como o preço base do serviço ANTES de inserir
CREATE TRIGGER `trg_set_valor_total_pedido`
BEFORE INSERT ON `pedidos`
FOR EACH ROW
BEGIN
    DECLARE v_preco DECIMAL(10, 2);
    -- Busca o preço base do serviço
    SELECT preco_base INTO v_preco FROM servicos WHERE id_servico = NEW.id_servico;
    SET NEW.valor_total = v_preco;
END //

-- 2. Trigger: Garante que o tipo de usuário seja 'cliente' se não for 'admin' (Antes de Inserir em Usuarios)
CREATE TRIGGER `trg_padronizar_tipo_usuario_insert`
BEFORE INSERT ON `usuarios`
FOR EACH ROW
BEGIN
    IF NEW.tipo_usuario IS NULL OR NEW.tipo_usuario NOT IN ('admin', 'cliente') THEN
        SET NEW.tipo_usuario = 'cliente';
    END IF;
END //

-- 3. Trigger: Log de atualização de preço de Serviço (Criação de Tabela de Log)
CREATE TABLE IF NOT EXISTS `log_preco_servicos` (
    `id_log` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_servico` INT UNSIGNED NOT NULL,
    `preco_antigo` DECIMAL(10, 2),
    `preco_novo` DECIMAL(10, 2),
    `data_alteracao` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TRIGGER `trg_log_update_preco_servico`
AFTER UPDATE ON `servicos`
FOR EACH ROW
BEGIN
    IF OLD.preco_base <> NEW.preco_base THEN
        INSERT INTO `log_preco_servicos` (`id_servico`, `preco_antigo`, `preco_novo`)
        VALUES (OLD.id_servico, OLD.preco_base, NEW.preco_base);
    END IF;
END //

-- 4. Trigger: Alerta sobre o status do pedido ser cancelado (Após a Atualização em Pedidos)
-- Esta trigger simula uma ação, como enviar um e-mail de alerta, gravando em uma tabela de notificação.
CREATE TABLE IF NOT EXISTS `notificacoes_cancelamento` (
    `id_notificacao` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_pedido` INT UNSIGNED NOT NULL,
    `mensagem` VARCHAR(255),
    `data_notificacao` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TRIGGER `trg_alerta_cancelamento`
AFTER UPDATE ON `pedidos`
FOR EACH ROW
BEGIN
    IF OLD.status_pedido <> 'Cancelado' AND NEW.status_pedido = 'Cancelado' THEN
        INSERT INTO `notificacoes_cancelamento` (`id_pedido`, `mensagem`)
        VALUES (NEW.id_pedido, CONCAT('O pedido ', NEW.id_pedido, ' foi cancelado e precisa de atenção.'));
    END IF;
END //

-- 5. Trigger: Impede a exclusão de clientes que possuem pedidos ativos (Em Andamento ou Pendente)
CREATE TRIGGER `trg_nao_deletar_cliente_ativo`
BEFORE DELETE ON `usuarios`
FOR EACH ROW
BEGIN
    DECLARE pedidos_ativos INT;
    
    SELECT COUNT(*) INTO pedidos_ativos FROM pedidos 
    WHERE id_usuario = OLD.id_usuario AND status_pedido IN ('Pendente', 'Em Andamento');
    
    IF pedidos_ativos > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Não é possível excluir cliente com pedidos Pendentes ou Em Andamento.';
    END IF;
END //

DELIMITER ;


-- Testando Triggers
-- Teste 3: Atualiza o preço e verifica o log
UPDATE `servicos` SET `preco_base` = 600.00 WHERE `id_servico` = 2;
SELECT * FROM `log_preco_servicos`;
-- Teste 4: Atualiza um pedido para Cancelado e verifica a notificação
UPDATE `pedidos` SET `status_pedido` = 'Cancelado' WHERE `id_pedido` = 1;
SELECT * FROM `notificacoes_cancelamento`;

-- 1. Clientes que fizeram pedidos com valor acima do preço médio de todos os serviços
SELECT 
    nome, email 
FROM 
    usuarios
WHERE 
    id_usuario IN (
        SELECT id_usuario FROM pedidos WHERE valor_total > (SELECT AVG(preco_base) FROM servicos)
    ) AND tipo_usuario = 'cliente';

-- 2. Serviços que nunca foram pedidos
SELECT 
    nome_servico 
FROM 
    servicos 
WHERE 
    id_servico NOT IN (
        SELECT DISTINCT id_servico FROM pedidos
    );

-- 3. Carros cujo dono tem mais de 1 carro cadastrado
SELECT 
    marca, modelo 
FROM 
    carros 
WHERE 
    id_usuario IN (
        SELECT id_usuario FROM carros GROUP BY id_usuario HAVING COUNT(*) > 1
    );

-- 4. Detalhes dos pedidos que foram feitos para o carro mais antigo
SELECT 
    P.id_pedido, U.nome AS Cliente, C.modelo AS Carro
FROM 
    pedidos P
INNER JOIN carros C ON P.id_carro = C.id_carro
INNER JOIN usuarios U ON P.id_usuario = U.id_usuario
WHERE 
    C.ano = (SELECT MIN(ano) FROM carros);

-- 5. Nome do cliente e a quantidade de pedidos que ele tem (usando subconsulta escalável no SELECT)
SELECT 
    nome,
    (SELECT COUNT(*) FROM pedidos P WHERE P.id_usuario = U.id_usuario) AS Total_Pedidos
FROM 
    usuarios U
WHERE
    tipo_usuario = 'cliente';

-- Tabela USUARIOS: CPF e Email já são UNIQUE, que funcionam como índices.
-- Criando índice composto para busca por Nome e Tipo (ex: listar todos os clientes pelo nome)
CREATE INDEX `idx_nome_tipo` ON `usuarios` (`nome`, `tipo_usuario`);

-- Tabela SERVICOS: Índice no nome do serviço (já é UNIQUE, mas um INDEX para consultas LIKE é bom)
CREATE INDEX `idx_nome_servico` ON `servicos` (`nome_servico`);
-- Índice no preço base (para consultas de faixa de preço)
CREATE INDEX `idx_preco_base` ON `servicos` (`preco_base`);

-- Tabela CARROS: Placa já é UNIQUE.
-- Criando índice para busca rápida por Modelo e Marca
CREATE INDEX `idx_modelo_marca` ON `carros` (`modelo`, `marca`);

-- Tabela PEDIDOS: Índice na Data e Status (para relatórios)
CREATE INDEX `idx_data_status` ON `pedidos` (`data_pedido`, `status_pedido`);

