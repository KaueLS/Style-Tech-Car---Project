<?php
// dashboard.php

// Inclui a classe Helper para redirecionamento e mensagens
require_once '../app/Helper.php';
// Inclua também a classe Usuario para buscar dados completos!
// require_once 'app/Usuario.php'; 

// 1. Sempre inicie a sessão
session_start();

// 2. BLOCO DE SEGURANÇA (CORRIGIDO)
// Verifica se a sessão 'logado' NÃO existe.
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {


}

// 3. Usuário logado: Pega os dados básicos da sessão
$nome_usuario = $_SESSION['nome_usuario'] ?? 'Cliente';
$id_usuario = $_SESSION['id_usuario'] ?? 0;

// 4. Se fosse buscar dados completos (Recomendado):
/*
$usuarioModel = new Usuario();
$usuario = $usuarioModel->buscarPorId($id_usuario);
*/

// Para fins de demonstração, vou definir um array temporário para evitar erros de variável
$usuario = [
    'nome' => $nome_usuario,
    'email' => 'cliente@styletech.com',
    'cpf' => '000.000.000-00',
    'logradouro' => 'Rua do Teste',
    'numero' => '123',
    'cidade' => 'São Paulo',
    'uf' => 'SP',
    'id_usuario' => $id_usuario
];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StyleTech Car | Dashboard</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Oswald:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
    <header class="main-header">
        <nav class="container">
            <div class="coluna-1">
                <a href="index.php" class="logo">
                    <img src="../img/logo.png" alt="">
                    <h1>StyleTech Car</h1>
                </a>
            </div>
            <div class="coluna-2">
                <ul>
                    <li><a href="index.php">Início</a></li>
                    <li><a href="carros_venda.php">Carros para Venda</a></li>
                    <li><a href="cadastrar_carro.php">Estilize o Seu</a></li>
                </ul>
            </div>
            <div class="coluna-3">
                (<?php echo htmlspecialchars($nome_usuario); ?>)</a>

            </div>
        </nav>
    </header>

    <main class="container">
        <h2 class="welcome-title">👋 Bem-vindo(a), <?php echo htmlspecialchars($nome_usuario); ?>!</h2>
        <p class="subtitle">Este é o seu painel de controle, onde você gerencia seus dados e seus carros.</p>

        <section id="meus-dados" class="card">
            <div class="card-header">
                <h3>⚙️ Meus Dados Cadastrais</h3>
            </div>
            <div class="card-body">
                <p><strong>E-mail:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
                <p><strong>CPF:</strong> <?php echo htmlspecialchars($usuario['cpf']); ?></p>
                <p><strong>Endereço:</strong>
                    <?php echo htmlspecialchars($usuario['logradouro'] . ', ' . $usuario['numero'] . ' - ' . $usuario['cidade'] . '/' . $usuario['uf']); ?>
                </p>

                <a href="editar_usuario.php?id=<?php echo $usuario['id_usuario']; ?>" class="btn-primary">
                    Editar Dados
                </a>
            </div>
        </section>

        <section id="meus-carros" class="card">
            <div class="card-header">
                <h3>🚗 Meus Carros para Customização</h3>
                <a href="cadastrar_carro.php" class="btn-secondary">➕ Cadastrar Novo Carro</a>
            </div>
            <div class="card-body">
                <?php
                // ** LÓGICA DE LISTAGEM - Onde o laço de repetição entra **
                
                // Exemplo de como usar o laço:
                $carros = []; // Array vazio de exemplo
                
                if (empty($carros)) {
                    echo "<p class='info-message'>Você ainda não cadastrou nenhum carro para customizar. Que tal começar agora?</p>";
                }

                // Se $carros não fosse vazio, o laço foreach funcionaria aqui
                /*
                echo "<table class='data-table'>";
                echo "<thead><tr><th>Marca</th><th>Modelo</th><th>Ano</th><th>Ações</th></tr></thead>";
                echo "<tbody>";
                foreach ($carros as $carro) {
                    echo "<tr>";
                    echo "<td>" . $carro['marca'] . "</td>";
                    echo "<td>" . $carro['modelo'] . "</td>";
                    echo "<td>" . $carro['ano'] . "</td>";
                    echo "<td><a href='editar_carro.php?id=" . $carro['id_carro_cli'] . "' class='btn-action'>Editar</a>";
                    echo "<a href='processa_exclusao.php?id=" . $carro['id_carro_cli'] . "' class='btn-action btn-delete' onclick=\"return confirm('Confirmar exclusão?');\">Excluir</a></td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
                */
                ?>
            </div>
        </section>

    </main>

    <footer class="dashboard-footer">
        &copy; 2024 StyleTech Car - Todos os direitos reservados.
    </footer>


    <script src="js/script.js"></script>
</body>

</html>