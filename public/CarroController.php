<?php

// ✅ CORREÇÃO APLICADA: O arquivo CarroCliente.php está na mesma pasta.
require_once '../app/conexao.php';
require_once '../app/CarroCliente.php'; 

// Você precisará da sessão para armazenar mensagens de erro/sucesso
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Classe CarroController
 * Gerencia a lógica de cadastro e manipulação de carros (seja para customização ou venda).
 * Atende ao requisito: Classe e Objetos.
 */
class CarroController {

    private $carroClienteModel;

    public function __construct() {
        // Inicializa o Model que lida com o banco de dados
        // ATENÇÃO: Se CarroCliente.php falhar aqui, o problema é no require_once 'Conexao.php' DENTRO de CarroCliente.php
        $this->carroClienteModel = new CarroCliente();
    }

    /**
     * Processa a requisição de cadastro de um carro do cliente.
     * Requisito: Realização de requisições via GET.
     */
    public function cadastrarCarroCliente() {
        // Verifica se é um GET e se a ação correta foi solicitada
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['acao']) && $_GET['acao'] === 'cadastrar_carro') {
            
            // SIMULAÇÃO DE USUÁRIO LOGADO
            $id_usuario_logado = 1; 

            // 1. Coleta e sanitiza os dados do GET
            $marca = filter_input(INPUT_GET, 'marca', FILTER_SANITIZE_STRING);
            $modelo = filter_input(INPUT_GET, 'modelo', FILTER_SANITIZE_STRING);
            $ano = filter_input(INPUT_GET, 'ano', FILTER_VALIDATE_INT);
            $cor = filter_input(INPUT_GET, 'cor', FILTER_SANITIZE_STRING);

            // 2. Define os valores no Objeto (Atende ao Encapsulamento)
            $this->carroClienteModel->setIdUsuario($id_usuario_logado);
            $this->carroClienteModel->setMarca($marca);
            $this->carroClienteModel->setModelo($modelo);
            $this->carroClienteModel->setAno($ano);
            $this->carroClienteModel->setCor($cor);

            // 3. Validação dos Dados (Requisito: Validação de dados)
            $erros = $this->carroClienteModel->validarDados();

            if (empty($erros)) {
                // 4. Inserção no Banco de Dados
                if ($this->carroClienteModel->inserir()) {
                    $_SESSION['sucesso'] = "Carro cadastrado com sucesso! Em breve entraremos em contato para a customização.";
                    // Redireciona para a página de sucesso/dashboard (no public/)
                    header("Location: public/dashboard.php"); 
                    exit();
                } else {
                    $_SESSION['erro'] = "Erro interno ao cadastrar o carro. Tente novamente.";
                    // Redireciona de volta para o formulário
                    header("Location: public/cadastrar_carro.php");
                    exit();
                }
            } else {
                // 5. Erros de Validação
                $_SESSION['erros_validacao'] = $erros;
                $_SESSION['dados_formulario'] = $_GET;
                // Redireciona de volta para o formulário
                header("Location: public/cadastrar_carro.php");
                exit();
            }
        }
    }
}


// --- EXECUÇÃO DO CONTROLADOR ---

if (isset($_GET['acao'])) {
    
    $controller = new CarroController();
    $acao = $_GET['acao'];

    if ($acao === 'cadastrar_carro') {
        $controller->cadastrarCarroCliente();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    aaa
</body>
</html>
