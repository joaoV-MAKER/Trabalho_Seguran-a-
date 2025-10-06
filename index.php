<?php
// Mostrar erros em ambiente de desenvolvimento (remova em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inicia sessão
session_start();

// Conexão PDO (arquivo conexao.php deve definir $conn como PDO)
require_once 'conexao.php';

// Proteção mínima contra XSS ao exibir mensagens
function h($str){ return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pega e normaliza os dados do formulário
    $usuario = isset($_POST['username']) ? trim($_POST['username']) : '';
    $senha   = isset($_POST['password']) ? $_POST['password'] : '';

    if ($usuario === '' || $senha === '') {
        $mensagem = 'Preencha usuário e senha.';
    } else {
        try {
            // Prepara e executa com PDO (named param)
            $stmt = $conn->prepare("SELECT id, username, senha_hash, papel FROM usuarios WHERE username = :username LIMIT 1");
            $stmt->bindParam(':username', $usuario, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Verifica a senha usando password_verify
                if (password_verify($senha, $user['senha_hash'])) {
                    // Login bem sucedido: guarda dados na sessão (somente o necessário)
                    $_SESSION['usuario'] = $user['username'];
                    $_SESSION['papel']   = $user['papel'];

                    // Redireciona para o painel
                    header('Location: painel.php');
                    exit;
                } else {
                    $mensagem = 'Senha incorreta!';
                }
            } else {
                $mensagem = 'Usuário não encontrado!';
            }
        } catch (PDOException $e) {
            // Em dev mostramos a mensagem; em produção registre e mostre genérico
            $mensagem = 'Erro no servidor: ' . h($e->getMessage());
        }
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Login - Blog Seguro</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family: Arial, sans-serif;padding:20px}
    .box{max-width:400px;margin:40px auto;padding:20px;border:1px solid #ddd;border-radius:6px}
    label{display:block;margin-top:10px}
    input[type=text], input[type=password]{width:100%;padding:8px;margin-top:4px}
    .msg{margin:10px 0;padding:8px;background:#fee;border:1px solid #fbb;color:#700;border-radius:4px}
    button{margin-top:12px;padding:10px 16px}
  </style>
</head>
<body>
  <div class="box">
    <h2>Entrar</h2>

    <?php if ($mensagem): ?>
      <div class="msg"><?= h($mensagem) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label for="username">Usuário</label>
      <input id="username" name="username" type="text" required>

      <label for="password">Senha</label>
      <input id="password" name="password" type="password" required>

      <button type="submit">Entrar</button>
    </form>
  </div>
</body>
</html>
