create database exercicio;
use exercicio;

create table curso(
id int primary key,
nome varchar(100) not null
);

create table aluno(
rgm int primary key,
nome varchar(200) not null,
curso int not null,
constraint aluno_curso_fkey foreign key (curso)
references curso (id)
);

create table disciplina(
codigo int primary key,
nome varchar(60) not null
);

create table tiponota(
codigo int primary key,
nome varchar(60) not null
check (nome in('p1', 'p2', 'exame'))
);

create table notas(
id int primary key,
rgm_aluno int not null,
codigo_disciplina int not null,
tipo_nota int not null,
nota decimal(4,2),
constraint notas_codigo_disc_fkey foreign key
(codigo_disciplina) references disciplina (codigo),
constraint notas_rgm_aluno_fkey foreign key (rgm_aluno)
references aluno (rgm),
constraint notas_tipo_nota_fkey foreign key (tipo_nota)
references tiponota (codigo)
);

create table situacao(
id int primary key,
aluno int not null,
disciplina int not null,
situacao varchar(100)
check (situacao in('aprovado', 'reprovado', 'cursando', 'dp')),
constraint disc_fkey foreign key (disciplina)
references disciplina (codigo),
constraint alu_fkey foreign key (aluno)
references aluno (rgm)
);


insert into curso (id, nome) values (1, 'tds');
insert into curso (id, nome) values (2, 'sisinfo');


insert into aluno (rgm, nome, curso) values (1, 'bruno', 1);
insert into aluno (rgm, nome, curso) values (2, 'ze', 2);
insert into aluno (rgm, nome, curso) values (3, 'joao', 1);


insert into disciplina (codigo, nome) values (1, 'bd');
insert into disciplina (codigo, nome) values (2, 'ioo');

insert into tiponota (codigo, nome) values (1, 'p1');
insert into tiponota (codigo, nome) values (2, 'p2');

insert into notas (id, rgm_aluno, codigo_disciplina, tipo_nota, nota) values (1, 1, 1, 1, 9.00);
insert into notas (id, rgm_aluno, codigo_disciplina, tipo_nota, nota) values (2, 1, 1, 2, 7.00);
insert into notas (id, rgm_aluno, codigo_disciplina, tipo_nota, nota) values (3, 2, 1, 1, 8.00);
insert into notas (id, rgm_aluno, codigo_disciplina, tipo_nota, nota) values (4, 2, 1, 2, 6.00);

insert into situacao (aluno, situacao, disciplina, id)
values (1, 'aprovado', 1, 1);

insert into situacao (aluno, situacao, disciplina, id)
values (3, 'reprovado', 1, 2);

DROP PROCEDURE IF EXISTS sp_exibir_notas_por_tipo;
DELIMITER $$
CREATE PROCEDURE sp_exibir_notas_por_tipo(IN p_nome_tipo_nota VARCHAR(60))
BEGIN
 SELECT
	n.id,
	n.nota
 FROM
	notas n
 INNER JOIN
	tiponota tn ON n.tipo_nota = tn.codigo
 WHERE
	tn.nome = p_nome_tipo_nota;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_verificar_tipo_nota;
DELIMITER $$
CREATE PROCEDURE sp_verificar_tipo_nota(
    IN p_nome_tipo_nota VARCHAR(60),
    OUT p_existe BOOLEAN
)
BEGIN
    SELECT EXISTS (
        SELECT 1
        FROM tiponota
        WHERE nome = p_nome_tipo_nota
    ) INTO p_existe;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_inserir_nota_verificando_tipo;
DELIMITER $$
CREATE PROCEDURE sp_inserir_nota_verificando_tipo(
    IN p_id_nota INT,
    IN p_rgm_aluno INT,
    IN p_codigo_disciplina INT,
    IN p_nome_tipo_nota VARCHAR(60),
    IN p_nota DECIMAL(4,2)
)
BEGIN
    DECLARE v_tipo_nota_codigo INT;
    
    SELECT codigo INTO v_tipo_nota_codigo
    FROM tiponota
    WHERE nome = p_nome_tipo_nota;
    
    IF v_tipo_nota_codigo IS NOT NULL THEN
        INSERT INTO notas (id, rgm_aluno, codigo_disciplina, tipo_nota, nota)
        VALUES (p_id_nota, p_rgm_aluno, p_codigo_disciplina, v_tipo_nota_codigo, p_nota);
        SELECT 'Nota inserida com sucesso.' AS Mensagem;
    ELSE
        SELECT CONCAT('Erro: O tipo de nota "', p_nome_tipo_nota, '" não existe.') AS Mensagem;
    END IF;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_retornar_p1;
DELIMITER $$
CREATE PROCEDURE sp_retornar_p1(
    IN p_rgm INT,
    IN p_nome_disciplina VARCHAR(60)
)
BEGIN
    SELECT
        n.nota
    FROM
        notas n
    INNER JOIN
        aluno a ON n.rgm_aluno = a.rgm
    INNER JOIN
        disciplina d ON n.codigo_disciplina = d.codigo
    INNER JOIN
        tiponota tn ON n.tipo_nota = tn.codigo
    WHERE
        a.rgm = p_rgm
        AND d.nome = p_nome_disciplina
        AND tn.nome = 'p1';
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_retornar_p2;
DELIMITER $$
CREATE PROCEDURE sp_retornar_p2(
    IN p_rgm INT,
    IN p_nome_disciplina VARCHAR(60)
)
BEGIN
    SELECT
        n.nota
    FROM
        notas n
    INNER JOIN
        aluno a ON n.rgm_aluno = a.rgm
    INNER JOIN
        disciplina d ON n.codigo_disciplina = d.codigo
    INNER JOIN
        tiponota tn ON n.tipo_nota = tn.codigo
    WHERE
        a.rgm = p_rgm
        AND d.nome = p_nome_disciplina
        AND tn.nome = 'p2';
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_calcular_media;
DELIMITER $$
CREATE PROCEDURE sp_calcular_media(
    IN p_rgm INT,
    IN p_nome_disciplina VARCHAR(60)
)
BEGIN
    SELECT
        (
            (SELECT n.nota FROM notas n
             INNER JOIN tiponota tn ON n.tipo_nota = tn.codigo
             INNER JOIN disciplina d ON n.codigo_disciplina = d.codigo
             WHERE n.rgm_aluno = p_rgm AND d.nome = p_nome_disciplina AND tn.nome = 'p1'
            )
            +
            (SELECT n.nota FROM notas n
             INNER JOIN tiponota tn ON n.tipo_nota = tn.codigo
             INNER JOIN disciplina d ON n.codigo_disciplina = d.codigo
             WHERE n.rgm_aluno = p_rgm AND d.nome = p_nome_disciplina AND tn.nome = 'p2'
            )
        ) / 2 AS media_final;
END$$
DELIMITER ;
    

