<?php
// Inclui o controlador que fará a lógica de inserção
// O caminho '../app/conexao.php está correto se 'public' e 'app' estiverem na mesma pasta raiz.
include '../app/conexao.php';
 
// Inicia a sessão para lidar com mensagens de erro/sucesso (PHP)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
 
// Resgata mensagens de erro e dados antigos da sessão, se houver
$erros = $_SESSION['erros_validacao'] ?? [];
$sucesso = $_SESSION['sucesso'] ?? '';
$dados = $_SESSION['dados_formulario'] ?? [];
 
// Limpa as mensagens/dados após resgatá-las para que não apareçam novamente
unset($_SESSION['erros_validacao']);
unset($_SESSION['sucesso']);
unset($_SESSION['dados_formulario']);
?>
 
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastrar Carro | StyleTech Car</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
<nav>
<a href="index.php">Início</a> |
<a href="carros_venda.php">Carros Estilizados</a> |
<a href="login.php">Login</a>
</nav>
<h1>Cadastre o Seu Carro para a Customização Exclusiva StyleTech</h1>
</header>
 
    <main class="container">
<?php if ($sucesso): ?>
<div class="alert success">✅ <?php echo htmlspecialchars($sucesso); ?></div>
<?php endif; ?>
 
        <h2>Informações do Veículo</h2>
 
        <form action='../public/CarroController.php' method="POST" class="carro-form">
<input type="hidden" name="acao" value="cadastrar_carro">
 
            <div class="form-group">
<label for="marca">Marca:</label>
<input type="text" id="marca" name="marca"
                       value="<?php echo htmlspecialchars($dados['marca'] ?? ''); ?>"
                       placeholder="Ex: Honda, BMW, Ford" required>
<?php if (isset($erros['marca'])): ?>
<p class="error-message">⚠️ <?php echo htmlspecialchars($erros['marca']); ?></p>
<?php endif; ?>
</div>
 
            <div class="form-group">
<label for="modelo">Modelo:</label>
<input type="text" id="modelo" name="modelo"
                       value="<?php echo htmlspecialchars($dados['modelo'] ?? ''); ?>"
                       placeholder="Ex: Civic, M3, Mustang" required>
<?php if (isset($erros['modelo'])): ?>
<p class="error-message">⚠️ <?php echo htmlspecialchars($erros['modelo']); ?></p>
<?php endif; ?>
</div>
 
            <div class="form-group">
<label for="ano">Ano:</label>
<input type="number" id="ano" name="ano" min="1900" max="<?php echo date("Y") + 1; ?>"
                       value="<?php echo htmlspecialchars($dados['ano'] ?? date("Y")); ?>"
                       placeholder="Ex: 2020" required>
<?php if (isset($erros['ano'])): ?>
<p class="error-message">⚠️ <?php echo htmlspecialchars($erros['ano']); ?></p>
<?php endif; ?>
</div>
 
            <div class="form-group">
<label for="cor">Cor Atual:</label>
<input type="text" id="cor" name="cor"
                       value="<?php echo htmlspecialchars($dados['cor'] ?? ''); ?>"
                       placeholder="Ex: Preto, Azul Metálico" required>
<?php if (isset($erros['cor'])): ?>
<p class="error-message">⚠️ <?php echo htmlspecialchars($erros['cor']); ?></p>
<?php endif; ?>
</div>
 
            <button type="submit" class="btn-submit">Cadastrar Carro e Iniciar Cotação</button>
</form>
</main>
 
    <script src="js/script.js"></script>
</body>
</html>
 