<?php
// Inicia a sessão ANTES de qualquer output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclui as classes e helpers necessários
require_once 'Usuario.php';
require_once 'Helper.php';
// ATENÇÃO: A Conexao.php é incluída PELA Usuario.php, então não precisamos dela aqui.

/**
 * Classe UsuarioController
 * Gerencia a lógica de negócios para Autenticação (Login, Cadastro, Logout).
 */
class UsuarioController {

    private $usuarioModel;

    /**
     * CONSTRUTOR CORRIGIDO
     * Usa o padrão Singleton que já definimos.
     */
    public function __construct() {
        // A classe Usuario.php já busca a conexão internamente
        $this->usuarioModel = new Usuario();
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
        
        if (empty($dados['senha'])) {
             return ['sucesso' => false, 'mensagem' => 'A senha é obrigatória.'];
        }

        // Hashear a senha
        $senha_hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $this->usuarioModel->setSenha($senha_hash);
        
        // Configurar demais dados
        $this->usuarioModel->setTelefone($dados['telefone'] ?? '');
        $this->usuarioModel->setCpf($dados['cpf'] ?? '');
        $this->usuarioModel->setCep($dados['cep'] ?? '');
        $this->usuarioModel->setLogradouro($dados['logradouro'] ?? '');
        $this->usuarioModel->setNumero($dados['numero'] ?? '');
        $this->usuarioModel->setBairro($dados['bairro'] ?? '');
        $this->usuarioModel->setCidade($dados['cidade'] ?? '');
        
        // Faltou o 'uf' no seu código original
        $this->usuarioModel->setUf($dados['uf'] ?? '');


        // 2. Validação de dados (Requisito do professor)
        $erros = $this->usuarioModel->validarDados();

        if (!empty($erros)) {
            // Se houver erros, retorna-os para o front-end
            return ['sucesso' => false, 'mensagem' => 'Erro de validação.', 'erros' => $erros];
        }

        // 3. Verifica se o e-mail já existe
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
            // 2. Verifica a senha hasheada
            if (password_verify($senha_digitada, $usuario['senha'])) {
                
                // Login bem-sucedido!
                // 3. Inicia a sessão (Já iniciamos no topo, aqui só definimos)
                $_SESSION['logado'] = true;
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nome_usuario'] = $usuario['nome'];
                
                // Nota: Verifique se sua tabela 'usuario' tem a coluna 'tipo_usuario'
                // Se não tiver, remova a linha abaixo ou adicione a coluna no MySQL
                // $_SESSION['tipo_usuario'] = $usuario['tipo_usuario']; 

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
        Helper::redirecionar('../index.php'); // Redireciona para a raiz
    }

    /**
     * Verifica se o usuário está logado.
     * @return bool
     */
    public static function estaLogado() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return (isset($_SESSION['logado']) && $_SESSION['logado'] === true);
    }
}


// ===================================================================
//
// BLOCO DE EXECUÇÃO (O "ROTEADOR")
// Esta é a parte que faltava. Ela é executada quando o formulário
// (login.php ou cadastro.php) envia dados para este arquivo.
//
// ===================================================================

// 1. Pega a 'acao' vinda do formulário (do campo <input type="hidden" name="acao" ...>)
$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';


// 2. Cria o controlador
$controller = new UsuarioController();

// 3. Decide qual método da classe chamar
switch ($acao) {

    case 'login':
        // Pega os dados do POST
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        // Tenta logar
        $sucesso = $controller->logarUsuario($email, $senha);

        if ($sucesso) {
            // SUCESSO: Redireciona para o Dashboard (que está na raiz)
            Helper::redirecionar('../dashboard.php');
        } else {
            // FALHA: Volta para o login com mensagem de erro
            Helper::definirMensagem('erro_login', 'E-mail ou senha inválidos.');
            Helper::redirecionar('../login.php');
        }
        break;

    case 'cadastro':
        // Tenta cadastrar usando todos os dados do POST
        $resultado = $controller->cadastrarUsuario($_POST);

        if ($resultado['sucesso']) {
            // SUCESSO: Redireciona para o login com mensagem de sucesso
            Helper::definirMensagem('sucesso_cadastro', $resultado['mensagem']);
            Helper::redirecionar('../login.php');
        } else {
            // FALHA: Volta para o cadastro com a mensagem de erro
            Helper::definirMensagem('erro_cadastro', $resultado['mensagem']);
            // (O ideal seria salvar os 'erros' na sessão também para exibir no form)
            Helper::redirecionar('../cadastro.php');
        }
        break;

    case 'logout':
        $controller->deslogar();
        break;

    default:
        // Se nenhuma ação válida for passada, volta para o início
        Helper::redirecionar('../index.php');
        break;
}

?>