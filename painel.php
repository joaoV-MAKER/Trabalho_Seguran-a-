<?php
// Mostrar erros em ambiente de desenvolvimento (remova em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Proteção: se não estiver logado, redireciona para login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Função de escape mínima
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Conteúdo do painel por papel
$usuario = h($_SESSION['usuario']);
$papel = $_SESSION['papel'];

?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Painel - Blog Seguro</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body{font-family: Arial, sans-serif;padding:20px;}
        .box{max-width:600px;margin:40px auto;padding:20px;border:1px solid #ddd;border-radius:6px;}
        a{color:#0066cc;text-decoration:none;}
    </style>
</head>
<body>
    <div class="box">
        <?php
        if ($papel === 'leitor-biologia') {
            echo "<h1>Bem-vindo ao Blog de Biologia, $usuario!</h1>";
        } elseif ($papel === 'leitor-matematica') {
            echo "<h1>Bem-vindo ao Blog de Matemática, $usuario!</h1>";
        } else {
            echo "<h1>Área Administrativa, $usuario!</h1>";
        }
        ?>
        <p><a href="logout.php">Sair</a></p>
    </div>
</body>
</html>
