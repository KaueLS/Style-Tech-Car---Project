<?php

/**
 * Classe Usuario
 * Atende ao requisito: Classe e Objetos (Com encapsulamento)
 */
class Usuario {
    
    // ATRIBUTOS PRIVADOS (Encapsulamento)
    // O uso de private/public é a essência do encapsulamento.
    private $conn; // Objeto de conexão mysqli
    private $id_usuario;
    private $nome;
    private $email;
    private $senha;
    // ... Adicione os demais atributos aqui
    private $telefone;
    private $cpf;
    private $cep;
    private $logradouro;
    private $numero;
    private $bairro;
    private $cidade;
    private $uf;

    /**
     * Construtor da classe.
     * Recebe a conexão mysqli externa.
     */
    public function __construct($conexao) {
        // Uso OBRIGATÓRIO do $this para atribuir o objeto de conexão à instância
        $this->conn = $conexao;
    }


    // --- GETTERS E SETTERS (MÉTODOS PÚBLICOS) ---
    // Estes métodos públicos permitem o acesso e a modificação dos atributos privados.

    public function getNome() { 
        // Uso OBRIGATÓRIO do $this para retornar o valor do atributo privado
        return $this->nome; 
    }
    public function setNome($nome) { 
        // Uso OBRIGATÓRIO do $this para definir o valor do atributo privado
        $this->nome = $nome; 
    }
    public function getNumero() { return $this->numero; }
    public function setNumero($numero) { $this->numero = $numero; }

    public function getCidade() { return $this->cidade; }
    public function setCidade($cidade) { $this->cidade = $cidade; }

    public function getBairro() { return $this->bairro; }
    public function setBairro($bairro) { $this->bairro = $bairro; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getCep() { return $this->cep; }
    public function setCep($cep) { $this->email = $cep; }

    public function getTelefone() { return $this->telefone; }
    public function setTelefone($telefone) { $this->telefone = $telefone; }

    public function getSenha() { return $this->senha; }
    public function setSenha($senha_hash) { $this->senha = $senha_hash; } 
    
    public function getCpf() { return $this->cpf; }
    public function setCpf($cpf) { $this->cpf = $cpf; }

    // ... (Inclua os Getters e Setters para todos os campos: telefone, cep, logradouro, etc.)

    public function setLogradouro($logradouro) { $this->logradouro = $logradouro; }
    // ...

    // --- FUNÇÕES DE VALIDAÇÃO (Requisito: Validação de dados) ---

    public function validarDados() {
        // Para usar os atributos internos da classe dentro de um método, o $this é o único caminho.
        $erros = array();
        if (empty($this->nome)) {
            $erros['nome'] = "O nome é obrigatório.";
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $erros['email'] = "O formato do e-mail é inválido.";
        }
        // ... (Adicione mais validações)
        return $erros;
    }


    // --- FUNÇÕES DE CRUD (Requisitos: Inclusão, Exclusão, Alteração, Listagem) ---

    public function inserir() {
        // 1. Cria variáveis LOCAIS a partir dos atributos da classe (para evitar $this nas strings SQL)
        $conn_local = $this->conn; // Apenas para ter o objeto de conexão
        
        // Uso de mysqli_real_escape_string (mesmo que não esteja na lista, é uma boa prática)
        $var_nome = mysqli_real_escape_string($conn_local, $this->nome);
        $var_email = mysqli_real_escape_string($conn_local, $this->email);
        $var_senha = mysqli_real_escape_string($conn_local, $this->senha);
        $var_cpf = mysqli_real_escape_string($conn_local, $this->cpf);
        // ... (Crie variáveis $var_ para todos os campos)

        $sql = "INSERT INTO usuario (nome, email, senha, telefone, cpf, cep, logradouro, numero, bairro, cidade, uf) 
                VALUES ('$var_nome', '$var_email', '$var_senha', '{$this->telefone}', '$var_cpf', '{$this->cep}', '{$this->logradouro}', '{$this->numero}', '{$this->bairro}', '{$this->cidade}', '{$this->uf}')";
        
        // Uso de mysqli_query()
        $resultado = mysqli_query($conn_local, $sql);

        // Retorna true ou false
        return $resultado;
    }

    public function buscarPorEmail($email) {
        $conn_local = $this->conn;
        $email_seguro = mysqli_real_escape_string($conn_local, $email);
        
        $sql = "SELECT * FROM usuario WHERE email = '$email_seguro' LIMIT 1";
        
        $resultado = mysqli_query($conn_local, $sql);

        // Uso de mysqli_num_rows() e mysqli_fetch_assoc
        if (mysqli_num_rows($resultado) > 0) {
            return mysqli_fetch_assoc($resultado);
        }
        
        return null;
    }

    // TODO: Implementar 'atualizar()', 'excluir()' e 'listarTodos()' usando a mesma lógica.

}
?>