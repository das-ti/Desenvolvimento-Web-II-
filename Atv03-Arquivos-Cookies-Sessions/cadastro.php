<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($nome && $email && $senha) {
        setcookie("usuario", $email, time() + 3600, "/");
        
        $log = fopen("log.txt","a");

        fwrite($log, "$nome; ");
        fwrite($log, "$email; ");
        fwrite($log, "$senha \n");

        fclose($log);

         if ($nome && $email && $senha) {
            $_COOKIE['usuario'] = [
            'email' => $email
        ];

    }
        header("Location: login.php");
        exit;
    } else {
        $erro = "Preencha todos os campos!!!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="usuario.css">
    <title>Document</title>
</head>
<body>
    <body>
    <div class="main-container"> <!-- container flex para centralizar -->
        <div class="container"> <!-- caixa branca com sombra -->
            <div id="cadastroForm" class="form-container active">
                <h2>Cadastro</h2>
                <?php if (!empty($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" id="cadastroNome" name="nome" placeholder="Digite seu nome" required>
                    </div>
                    <div class="form-group">
                        <input type="email" id="cadastroEmail" name="email" placeholder="Digite seu email" required>
                    </div>
                    <div class="form-group">
                        <input type="password" id="cadastroPassword" name="senha" placeholder="Crie uma senha" required>
                    </div>
                    <button type="submit">Cadastrar</button>
                </form>
                <div class="toggle-form">
                    Já tem uma conta? <a href="login.php">Faça login</a>
                </div>
            </div>
        </div>
    </div>
</body>

</body>
</html>