<?php
// Inclui o modelo do carro
require_once '../app/CarroEstilizado.php';

// 1. Instancia a classe e chama o método de listagem
$carroModel = new CarroEstilizado();
$carros = $carroModel->listarDisponiveis();

// Formatação do valor para moeda BRL
function formatarValor($valor)
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StyleTech Car | Carros Estilizados à Venda</title>
    <link rel="stylesheet" href="css/carros_venda.css">
</head>

<body>

    <header>
        <nav>
            <h1>StyleTech Car</h1>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="carros_venda.php">Carros Estilizados</a></li>
                <li><a href="cadastrar_carro.php">Estilize o Seu</a></li>
                <li><a href="login.php">Login / Cadastro</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>✨ Vitrine StyleTech Car: Exclusividade e Performance</h2>

        <?php if (empty($carros)): ?>
            <p class="aviso">Nenhum carro estilizado disponível para venda no momento. Volte em breve!</p>
        <?php else: ?>
            <div class="lista-carros">
                <?php
                // 2. Itera sobre a lista de carros (resultado da listagem do DB)
                foreach ($carros as $carro):
                    ?>
                    <div class="card-carro">
                        <img src="<?php echo htmlspecialchars($carro->getImagemUrl() ?: 'img/default.jpg'); ?>"
                            alt="Foto do <?php echo htmlspecialchars($carro->getModelo()); ?>">

                        <div class="info">
                            <h3><?php echo htmlspecialchars($carro->getMarca() . ' ' . $carro->getModelo()); ?>
                                (<?php echo $carro->getAno(); ?>)</h3>
                            <p class="tema">**Tema:** <?php echo htmlspecialchars($carro->getTemaEstilo()); ?></p>
                            <p class="descricao"><?php echo htmlspecialchars($carro->getDescricao()); ?></p>
                            <p class="valor">**Preço:** <span><?php echo formatarValor($carro->getValor()); ?></span></p>

                            <a href="#" class="btn-comprar">Ver Detalhes e Comprar</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> StyleTech Car. Todos os direitos reservados.</p>
    </footer>

    <script src="js/script.js"></script>

    
</body>

</html>