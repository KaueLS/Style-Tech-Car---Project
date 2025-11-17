<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StyleTech Car - Sua Loja de Carros Estilizados</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Oswald:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">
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
                <a href="login.php" class="btn btn-primary">Login / Cadastro</a>

            </div>
        </nav>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Transforme Seu Sonho em Realidade Automotiva!</h2>
                <p>Na StyleTech Car, seu carro ganha uma nova identidade. Compre carros estilizados ou personalize o seu
                    próprio com temas únicos!</p>
                <a href="carros_venda.php" class="btn btn-secondary">Ver Carros à Venda</a>
                <a href="cadastrar_carro.php" class="btn btn-tertiary">Estilizar Meu Carro</a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h3>Por que escolher a StyleTech Car?</h3>
            <div class="feature-grid">
                <div class="feature-item">
                    <img src="../img/verde.png" alt="Design Exclusivo">
                    <h4>Design Exclusivo</h4>
                    <p>Estilos únicos baseados em animes, filmes, esportes e muito mais.</p>
                </div>
                <div class="feature-item">
                    <img src="../img/ferramenta.png" alt="Qualidade Premium">
                    <h4>Qualidade Premium</h4>
                    <p>Materiais de ponta e artesãos experientes garantem o melhor acabamento.</p>
                </div>
                <div class="feature-item">
                    <img src="../img/branco.png" alt="Personalização Total">
                    <h4>Personalização Total</h4>
                    <p>Seu carro, do seu jeito. Crie a customização perfeita para você.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="showcase">
        <div class="container">
            <h2>Nossos Carros Estilizados em Destaque</h2>
            <div class="car-grid">
                <div class="car-item">
                    <img src="../img/anime.png" alt="Carro Estilizado Anime">
                    <h3>Carro Tema Anime</h3>
                    <p>Um clássico com arte japonesa vibrante.</p>
                </div>
                <div class="car-item">
                    <img src="../img/lamborghini.png" alt="Carro Estilizado Esportivo">
                    <h3>Esportivo de Luxo</h3>
                    <p>Aerodinâmica e estilo para as pistas.</p>
                </div>
                <div class="car-item">
                    <img src="../img/skyline.png" alt="Carro Estilizado Filme">
                    <h3>Edição Limitada Filme</h3>
                    <p>Inspirado nos maiores sucessos do cinema.</p>
                </div>
            </div>
            <a href="carros_venda.php" class="btn btn-primary btn-centered">Ver Todos os Carros</a>
        </div>
    </section>

    <section class="call-to-action">
        <div class="container">
            <h2>Quer Estilizar o Seu Próprio Carro?</h2>
            <p>Deixe-nos transformar seu veículo em uma obra de arte única!</p>
            <a href="cadastrar_carro.php" class="btn btn-secondary btn-large">Começar a Personalizar Agora!</a>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> StyleTech Car. Todos os direitos reservados.</p>
            <div class="social-links">
                <a href="#">Facebook</a> | <a href="#">Instagram</a> | <a href="#">Twitter</a>
            </div>
        </div>
    </footer>



    <script src="js/script.js"></script>


</body>

</html>