<?php
// Incluir a lógica de segurança e conexão (necessário para a listagem)
require_once '../app/Conexao.php';
// require_once '../app/Usuario.php'; // Se for exibir dados de usuário

session_start();

// 1. VERIFICAÇÃO DE LOGIN (SEGURANÇA!)
// Se o usuário não estiver logado, redireciona para a página de login.
if (!isset($_SESSION['usuario_logado'])) {
    header("Location: login.php");
    exit();
}

// 2. RECUPERAÇÃO DOS DADOS DO USUÁRIO LOGADO
$usuario = $_SESSION['usuario_logado']; // Assumindo que você salva os dados completos do usuário na sessão
$nome_cliente = $usuario['nome'];

// **NOTA:** Para listar os carros do cliente, você precisará de um método
// na classe CarroCliente para buscar os carros pelo ID do usuário ($usuario['id_usuario']).

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StyleTech Car | Dashboard</title>
    <link rel="stylesheet" href="css/style4.css">
</head>

<body>

    <header>
        <h1>StyleTech Car</h1>
        <nav>
            <a href="index.php">Início</a>
            <a href="carros_venda.php">Carros Estilizados</a>
            <a href="cadastrar_carro.php">Estilize o Seu</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="container">
        <h2>👋 Bem-vindo(a), <?php echo htmlspecialchars($nome_cliente); ?>!</h2>
        <p>Este é o seu painel de controle da StyleTech Car, onde você gerencia seus dados e seus carros.</p>

        <hr>

        <section id="meus-dados">
            <h3>⚙️ Meus Dados Cadastrais</h3>
            <p><strong>E-mail:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
            <p><strong>CPF:</strong> <?php echo htmlspecialchars($usuario['cpf']); ?></p>
            <p><strong>Endereço:</strong>
                <?php echo htmlspecialchars($usuario['logradouro'] . ', ' . $usuario['numero'] . ' - ' . $usuario['cidade'] . '/' . $usuario['uf']); ?>
            </p>

            <a href="editar_usuario.php?id=<?php echo $usuario['id_usuario']; ?>" class="btn-editar">Editar Meus
                Dados</a>
        </section>

        <hr>

        <section id="meus-carros">
            <h3>🚗 Meus Carros para Customização</h3>
            <a href="cadastrar_carro.php" class="btn-novo">➕ Cadastrar Novo Carro</a>

            <?php
            // ** 3. LISTAGEM DOS CARROS DO CLIENTE (Requisito: Listagem do DB) **
            // Nesta área você chamaria a classe CarroCliente para listar os carros
            
            // Exemplo de Tabela HTML (Usando laço de repetição)
            /*
            $carros = $carroClienteModel->buscarCarrosPorUsuario($usuario['id_usuario']);
            if (!empty($carros)) {
                echo "<table>";
                echo "<tr><th>Marca</th><th>Modelo</th><th>Ano</th><th>Cor</th><th>Ações</th></tr>";
                foreach ($carros as $carro) {
                    echo "<tr>";
                    echo "<td>" . $carro['marca'] . "</td>";
                    echo "<td>" . $carro['modelo'] . "</td>";
                    echo "<td>" . $carro['ano'] . "</td>";
                    echo "<td>" . $carro['cor'] . "</td>";
                    echo "<td><a href='editar_carro.php?id=" . $carro['id_carro_cli'] . "'>Editar</a> | ";
                    // Link para Exclusão (deve usar requisição GET ou POST)
                    echo "<a href='processa_exclusao.php?id=" . $carro['id_carro_cli'] . "' onclick=\"return confirm('Tem certeza?');\">Excluir</a></td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Você ainda não cadastrou nenhum carro para customizar.</p>";
            }
            */
            ?>
        </section>

    </main>

    <script src="js/script.js"></script>

</body>

</html>