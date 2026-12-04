<?php
require "conexao.php";
$mensagem = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
 
    if ($nome == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $senha == "") {
        $mensagem = "Preencha todos os campos corretamente.";
    } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
 
        try {
            // Passando $hash em vez de $senha para salvar criptografado
            $stmt->execute([$nome, $email, $hash]);
            $mensagem = "Cadastro realizado com sucesso!";
        } catch (PDOException $e) {
            // Código 23000 indica violação de chave única (ex: e-mail já cadastrado)
            if (($e->errorInfo[1] ?? 0) == 1062) {
                $mensagem = "Este e-mail já está cadastrado.";
            } else {
                throw $e;
            }
 
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro</title>
</head>
 
<body>
    <main class="container">
        <p class="mensagem"><?= $mensagem ?> </p>
        <form method="post">
            <label> Nome: <input name="nome" maxlength="100" required></label>
 
            <label> E-Mail: <input type="email" name="email" maxlength="150" required></label>
 
            <label> Senha: <input type="password" name="senha" maxlength="100" required></label>
 
            <button>Cadastrar</button>
        </form>
        <p><a href="login.php"> Ir para o login</a></p>
    </main>
</body>
 
 