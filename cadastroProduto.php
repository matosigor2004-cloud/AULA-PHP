<?php
include_once 'initi.php';
print_r($_POST);

if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    $ids = array_column($_SESSION['produtos_base'], 'id');
    $novoId = $ids ? max($ids) + 1 : 1;

    $_SESSION['produtos_base'][] = [
    
         'nome' => $_POST['nome'],
         'preco'=> $_POST['preco'],
         'categoria' => $_POST['categoria'],
         'descricao' => $_POST['descricao'],
         'imagem' => $_POST['imagem'],
    ];
    header('Location: produtos.php?produtoadd=1');
exit;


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
                <li><a href="#acessorios">Contato</a></li>
            </ul>

            <button class="btn-mobile">☰</button>
        </div>
    </nav>
</header>
    <section>
        <h2 style="text-align: center; color: white; margin: 40px 0 20px;">Formulário de Contato</h2>
        
        <form class="formulario" action="recebe.php" method="POST">
            <input type="text" name="nome" placeholder="Digite seu nome" required>
            <input type="text" name="preco" placeholder="Digite seu nome" required>
            <input type="text" name="categoria" placeholder="Digite seu endereço" required>
            <input type="email" name="descricao" placeholder="Digite seu email" required>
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