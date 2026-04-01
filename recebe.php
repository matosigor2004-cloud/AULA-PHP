<?php
    echo "Formulário OK";
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $email = $_POST['email'];
    $pais = $_POST['pais'];
    $tipo = $_POST['tipo'];
    echo "Nome " . $nome . "<br>";
    echo  "Endereço " . $endereco . "<br>";
    echo "Email". $email . "<br>";
    echo "País" . $pais . "<br>";
    echo "Tipo" . $tipo . "<br>";
?>