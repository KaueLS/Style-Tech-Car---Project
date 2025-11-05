<?php

// Inclui a classe Model do Usuário
require_once 'Usuario.php';
// Inclui o Helper para funções utilitárias (redirecionar, mensagens)
require_once 'Helper.php';

/**
 * Classe UsuarioController
 * Gerencia a lógica de negócios para Autenticação (Login, Cadastro, Logout).
 * Lida com as requisições POST vindas dos formulários.
 */
class UsuarioController {

    private $usuarioModel;

    /**
     * CONSTRUTOR CORRIGIDO
     * Recebe o objeto de conexão do banco de dados e o passa para o Model.
     * @param mysqli $conexao Objeto de conexão mysqli ativo.
     */
    public function __construct($conexao) {
        // CORREÇÃO: Inicializa $usuarioModel passando o objeto de conexão, 
        // o que era a causa do erro de conexão.
        $this->usuarioModel = new Usuario($conexao);
    }

    
    /**
     * Processa o cadastro de um novo usuário.
     * @param array $dados Os dados do formulário de cadastro (POST).
     * @return array Resultado da operação (sucesso ou erros).
     */
    public function cadastrarUsuario($dados) {
        
        // 1. Configurar o Model com os dados (uso de setters)
        $this->usuarioModel->setNome($dados['nome'] ?? '');
        $this->usuarioModel->setEmail($dados['email'] ?? '');
        
        // Validação básica da senha antes de hashear
        if (empty($dados['senha'])) {
             return ['sucesso' => false, 'mensagem' => 'A senha é obrigatória.'];
        }

        // Importante: A senha recebida (POST) DEVE ser hasheada antes de ser definida no Model
        $senha_hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $this->usuarioModel->setSenha($senha_hash);
        
        // Configurar demais dados (Garantindo que todos os setters do Model sejam chamados)
        $this->usuarioModel->setTelefone($dados['telefone'] ?? '');
        $this->usuarioModel->setCpf($dados['cpf'] ?? '');
        $this->usuarioModel->setCep($dados['cep'] ?? '');
        $this->usuarioModel->setLogradouro($dados['logradouro'] ?? '');
        $this->usuarioModel->setNumero($dados['numero'] ?? '');
        $this->usuarioModel->setBairro($dados['bairro'] ?? '');
        $this->usuarioModel->setCidade($dados['cidade'] ?? '');
        

        // 2. Validação de dados (Requisito do professor)
        $erros = $this->usuarioModel->validarDados();

        if (!empty($erros)) {
            // Se houver erros, retorna-os para o front-end
            return ['sucesso' => false, 'mensagem' => 'Erro de validação.', 'erros' => $erros];
        }

        // 3. Verifica se o e-mail já existe (Regra de Negócio)
        // Note: A função buscarPorEmail foi feita para retornar um array ou null, então a checagem é direta
        if ($this->usuarioModel->buscarPorEmail($this->usuarioModel->getEmail())) {
             return ['sucesso' => false, 'mensagem' => 'Este e-mail já está cadastrado.'];
        }

        // 4. Tenta inserir no banco de dados (CRUD - Inclusão)
        if ($this->usuarioModel->inserir()) {
            return ['sucesso' => true, 'mensagem' => 'Cadastro realizado com sucesso!'];
        } else {
            return ['sucesso' => false, 'mensagem' => 'Erro ao salvar no banco de dados.'];
        }
    }

    /**
     * Processa a tentativa de login do usuário.
     * @param string $email
     * @param string $senha_digitada
     * @return bool Retorna true se o login for bem-sucedido.
     */
    public function logarUsuario($email, $senha_digitada) {
        
        // 1. Busca o usuário no banco
        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if ($usuario) {
            // 2. Verifica a senha hasheada (Segurança)
            if (password_verify($senha_digitada, $usuario['senha'])) {
                
                // Login bem-sucedido!
                // 3. Inicia a sessão (Requisito: usar funções básicas)
                session_start();
                $_SESSION['logado'] = true;
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nome_usuario'] = $usuario['nome'];
                // Salva o tipo de usuário (admin/cliente) para controle de acesso
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario']; 

                return true; // Login OK

            } else {
                return false; // Senha incorreta
            }
        } else {
            return false; // Usuário não encontrado
        }
    }

    /**
     * Encerra a sessão do usuário.
     */
    public function deslogar() {
        if (session_status() === PHP_SESSION_NONE) {
             session_start();
        }
        session_unset();
        session_destroy();
        // Usa a função do Helper para evitar o header() direto no Controller
        Helper::redirecionar('index.php');
    }

    /**
     * Verifica se o usuário está logado.
     * @return bool
     */
    public static function estaLogado() {
        // Função estática para ser chamada de qualquer lugar
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return (isset($_SESSION['logado']) && $_SESSION['logado'] === true);
    }
}
?>
