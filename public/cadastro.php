<?php


// Define as cores
$cor_principal = '#1a1a1a'; // Preto Escuro
$cor_secundaria = '#c0c0c0'; // Prata
$cor_texto = '#ffffff'; // Branco para texto no fundo escuro
$cor_destaque = '#ffcc00'; // Um toque de amarelo/ouro para destaque (opcional, pode ser prata)
 
// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e sanitiza os dados do formulário
    $nome = htmlspecialchars($_POST['nome']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $telefone = htmlspecialchars($_POST['telefone']);
    $senha = $_POST['senha'];
   
    // Processamento dos dados (aqui é onde você conectaria ao banco de dados)
    // EX: Salvar no banco, enviar email, etc.
   
    // Mensagem de Sucesso
    $mensagem = "Cadastro realizado com sucesso, $nome! Seja bem-vindo à Style Tech Car.";
} else {
    $mensagem = "";
}
?>
 
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Style Tech Car</title>
    <link rel="stylesheet" href="css/cadastro.css">
    </head>
    

    
<body>

 
<div class="cadastro-container">
<header>
        <nav style="justify-content: top;">

        <a href="../index.php">Início</a>  <!-- Estilizar depois -->
        <a href="login.php">Login</a>
        <a href="cadastrar_carro.php">Carros cadastrados</a>


        </nav>
        </header>
    <div class="logo">
        <h1>STYLE TECH CAR</h1>
    </div>

    <h2>Crie sua Conta</h2>
   
    <?php if ($mensagem): ?>
        <p class="message"><?php echo $mensagem; ?></p>
    <?php endif; ?>
 
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="nome">Nome Completo</label>
            <input type="text" id="nome" name="nome" required>
        </div>
       
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>
        </div>
       
        <div class="form-group">
            <label for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone" placeholder="(XX) XXXXX-XXXX">
        </div>
       
        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>
        </div>
       
        <div class="form-group">
            <label for="confirma_senha">Confirmar Senha</label>
            <input type="password" id="confirma_senha" name="confirma_senha" required>
        </div>
       
        <button type="submit" class="btn-submit">CADASTRAR</button>
    </form>
</div>
 
</body>
</html>