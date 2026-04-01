<?php
session_start();
require_once 'data.php';

// Inicializa os produtos na sessão
if (!isset($_SESSION['produtos']) || empty($_SESSION['produtos'])) {
    $_SESSION['produtos'] = $produtos_base;
}

// Cadastro de novo produto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar_produto'])) {

    $nome            = trim($_POST['nome'] ?? '');
    $preco           = trim($_POST['preco'] ?? '');
    $descricao_curta = trim($_POST['descricao_curta'] ?? '');
    $descricao       = trim($_POST['descricao'] ?? '');
    $imagem          = trim($_POST['imagem'] ?? 'endereco_da_imagem');

    if ($nome && $preco && $descricao_curta) {
        $novo_produto = [
            'id'              => count($_SESSION['produtos']) + 1,
            'nome'            => $nome,
            'preco'           => (float) str_replace(['.', ','], ['', '.'], $preco),
            'descricao_curta' => $descricao_curta,
            'descricao'       => $descricao ?: $descricao_curta,
            'imagem'          => $imagem
        ];

        $_SESSION['produtos'][] = $novo_produto;

        $mensagem = "✅ Produto cadastrado com sucesso!";
    } else {
        $mensagem = "❌ Preencha pelo menos: Nome, Preço e Descrição curta.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Top Gear - <?php echo htmlspecialchars($nomeLoja ?? 'Top Gear'); ?></title>
</head>
<body>

    <?php require 'partials/header.php'; ?>

    <header>
        <nav>
            <div class="container">
                <a href="#" class="logo">
                    <h2 style="color: #00ff9d;">TOP GEAR</h2>
                </a>
                <ul class="menu">
                    <li><a href="#produtos">Produtos</a></li>
                    <li><a href="#cadastro">Cadastrar Produto</a></li>
                    <li><a href="#sobre-nos">Sobre nós</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <?php if (isset($mensagem)): ?>
            <div style="text-align:center; padding:15px; margin:20px auto; max-width:800px; background:#1a1a1a; 
                        color:<?php echo strpos($mensagem,'✅') !== false ? '#00ff9d' : '#ff5555'; ?>; border-radius:8px;">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <section id="produtos">
            <h1 style="text-align:center; color:#00ff9d; margin:50px 0 30px;">Nossos Produtos</h1>
            <div class="produtos-grid">
                <?php foreach ($_SESSION['produtos'] as $produto): ?>
                    <div class="card">
                        <div class="cima">
                            <img src="<?php echo htmlspecialchars($produto['imagem'] ?? './imagemcol/col-img7.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                        </div>
                        <div class="baixo">
                            <p class="descricao"><?php echo htmlspecialchars($produto['descricao_curta']); ?></p>
                            <p class="preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                            <button class="btn-comprar">Comprar</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="cadastro" style="padding: 80px 20px; background:#111;">
            <h2 style="text-align:center; color:white; margin-bottom:40px;">Cadastrar Novo Produto</h2>
            <form class="formulario" method="POST" action="">
                <input type="text" name="nome" placeholder="Nome do Produto *" required>
                <input type="text" name="preco" placeholder="Preço (ex: 300000) *" required>
                <input type="text" name="descricao_curta" placeholder="Descrição curta *" required>
                <textarea name="descricao" rows="4" placeholder="Descrição completa (opcional)"></textarea>
                <input type="text" name="imagem" placeholder="URL da imagem (opcional)" value="endereco_da_imagem">
                <button type="submit" name="cadastrar_produto">Cadastrar Produto</button>
            </form>
        </section>
    </main>

    <?php require 'partials/footer.php'; ?>
</body>
</html>