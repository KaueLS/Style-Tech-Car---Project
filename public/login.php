<?php
// A lógica do PHP virá aqui para tratar mensagens de erro

// Verifica se existe uma mensagem de erro na sessão após uma tentativa de login
session_start();
$erro_login = $_SESSION['erro_login'] ?? '';
unset($_SESSION['erro_login']);
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StyleTech Car | Login</title>
    <link href='https://cdn.boxicons.com/3.0.3/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/style2.css">
</head>

<body>

    <div class="login-container">

        <?php if (!empty($erro_login)): ?>
            <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $erro_login; ?></p>
        <?php endif; ?>

        <form action="../app/dashboard.php" method="POST">

            <input type="hidden" name="acao" value="login">

            <div class="form-group">

                <form action="">
                    <h1>Login</h1>
                    <div class="forgot-link">
                        <label for="email"></label>
                        <input type="email" id="email" name="email" required placeholder="E-mail">
                        <i class='bx  bx-user'></i>
                    </div>

                    <div class="forgot-link">
                        <label for="senha"></label>
                        <input type="password" id="senha" name="senha" required placeholder="Senha">
                        <i class='bx bx-lock'></i>
                    </div>

                    <div class="input-box">
                        <a href="#"> Esqueceu sua senha?</a>
                    </div>

                    <button type="submit" class="btn-login">Entrar</button>
                    <br> <br>
                    <div class="forgot-link">
                        Não tem cadastro?
                        <a href="cadastro.php" class="link-cadastro"> Cadastre-se.</a>
                    </div>

                    <div class="social-icons">
                        <a href="#"><i class='bxl  bx-google'></i></a>
                        <a href="#"><i class='bxl  bx-linkedin'></i></a>
                        <a href="#"><i class='bxl  bx-github'></i></a>
                        <a href="#"><i class='bxl  bx-facebook'></i></a>
                    </div>
                </form>
            </div>


            <div class="toggle-box">
                <div class="toggle-panel toggle-left">
                    <h1>Ola, Seja Bem Vindo!</h1>
                    <p>Não possui um cadastro?</p>
                    <a href="cadastro.php" class="cadastro">
                        <button class="btn-cadastro">Cadastre-se</button>

                    </a>
                </div>
            </div>



        </form>


    </div>



    <script src="script.js"></script>

</body>

</html>