<?php
include_once 'initi.php';
//include 'data.php';
//print '<pre>';
//print_r($categorias);
//print_r($produtos_base);
//print '<>'

if (isset($_GET['produtoadd'])&& $_GET['prodtuoadd ===1']) {
    print '<p class="aviso">Produto adicionado com sucesso!!!</p>';
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <title>Top Gear- <?php print $nomeLoja; ?></title>
</head>

<body>
    <?php
    require 'partials/header.php';
    ?>
   <header>
    <nav>
        <div class="container">
            <!-- Logo (coloque sua logo aqui) -->
            <a href="#" class="logo">
                <h2 style="color: #0000ff;">TOP GEAR</h2>
            </a>

            <ul class="menu">
                <li><a href="#sobre-nos">Sobre nós</a></li>
                <li><a href="#carros">Carros</a></li>
                <li><a href="#motos">Motos</a></li>
                <li><a href="cadastroProduto.php">Contato</a></li>
            </ul>

            <button class="btn-mobile">☰</button>
        </div>
    </nav>
</header>
   
    <main>
    <div class="produtos-grid">
        <?php foreach ($produtos_base as $produto): ?>
            <div class="card">
                <div class="cima">
                    <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" 
                         alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                </div>
                <div class="baixo">
                    <p><?php echo htmlspecialchars($produto['descricao_curta']); ?></p>
                    <p style="font-size: 1.3rem; font-weight: bold; color: #00ff9d;">
                        R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                    </p>
                    <button>comprar</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Hero -->
    <section class="hero">
        <h1>Top Gear – A Arte de Dirigir sem Limites</h1>
        <p>Bem vindo ao nosso site!</p>
        <button class="cta-button">Saiba mais</button>
    </section>

    <section class="conteudo">
        <h1>Top Gear. Onde a estrada acaba… a diversão começa.</h1>
        <p>Na Top Gear, não vendemos apenas carros. Vendemos adrenalina, status e histórias para contar depois da acelerada.</p>
    </section>
</main>
   <!-- FORMULÁRIO DE CONTATO -->
    <section>
        
        <h2 style="text-align: center; color: white; margin: 40px 0 20px;">Formulário de Contato</h2>
        
        <form class="formulario" action="recebe.php" method="POST">
            <input type="text" name="nome" placeholder="Digite seu nome" required>
            <input type="text" name="endereco" placeholder="Digite seu endereço" required>
            <input type="email" name="email" placeholder="Digite seu email" required>
            <select name="pais">
                <option>Escolha um país</option>
                <option value="Brasil">Brasil</option>
                <option value="Chile">Chile</option>
                <option value="Bolívia">Bolívia</option>
            </select>
            
            <div class="radio-group">
                <label>
                    <input type="radio" name="tipo" value="Sim" required> SIM
                </label>
                <label>
                    <input type="radio" name="tipo" value="Não"> NÃO
                </label>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </section>

    <?php require 'partials/footer.php'; ?>
</body>

</html>