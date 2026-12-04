<?php
session_start();
 
// Se o usuário não estiver com o loguin correto,
// volta para a tela de login
 
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Painel</title>
</head>
<body>
    <main class="container">
        <!-- INSIRA O NOME DO USUÁRIO LOGADO AQUI -->
        <h1> Bem vindo, Otávio Costa.</h1>
        <p> Você está logado no sistema. </p>
        <p> <p><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRQpza5Nw3_1BQe-n2d0psgBM1LYI_IWMTbyXzhOKh6RA&s=10" alt="Avatar" width="300"></p></p>
        <form action="logout.php" method="post">
            <button> Sair </button>
        </form>
    </main>
</body>
</html>
 