<?php
/**
 * Verificação de Email — ShopMoz
 * Ficheiro: /shopmoz/pages/verificar_email.php
 *
 * Acedido via link do email: ?token=...
 */

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../includes/db.php';

$token  = $_GET['token'] ?? '';
$estado = ''; // 'sucesso' | 'invalido' | 'ja_verificado'

if (!$token) {
    $estado = 'invalido';
} else {
    // Procura o token na BD
    $stmt = $pdo->prepare("
        SELECT id, nome, email, email_verificado
        FROM utilizadores
        WHERE token_verificacao = ?
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        $estado = 'invalido';

    } elseif ($user['email_verificado'] == 1) {
        $estado = 'ja_verificado';

    } else {
        // ── Activa a conta ────────────────────────────
        $pdo->prepare("
            UPDATE utilizadores
            SET ativo = 1,
                email_verificado = 1,
                token_verificacao = NULL
            WHERE id = ?
        ")->execute([$user['id']]);

        $estado = 'sucesso';

        // ── Inicia sessão automaticamente ─────────────
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'nome'  => $user['nome'],
            'email' => $user['email'],
            'role'  => 'cliente'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Verificação de Email — ShopMoz</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: #0d1b3e;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
    }
    .card {
      background: #fff;
      border-radius: 20px;
      padding: 48px 40px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 24px 64px rgba(0,0,0,.35);
      text-align: center;
      animation: slideUp .4s ease both;
    }
    @keyframes slideUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .logo {
      font-family: 'Syne', sans-serif;
      font-size: 1.8rem;
      font-weight: 800;
      color: #0d1b3e;
      margin-bottom: 28px;
      letter-spacing: -.03em;
    }
    .logo span { color: #2563eb; }
    .icon { font-size: 3.5rem; margin-bottom: 18px; }
    h2 {
      font-family: 'Syne', sans-serif;
      font-size: 1.25rem;
      color: #0d1b3e;
      margin-bottom: 12px;
    }
    p {
      font-size: .88rem;
      color: #6b7a9e;
      line-height: 1.6;
      margin-bottom: 24px;
    }
    .btn {
      display: inline-block;
      padding: 13px 28px;
      border-radius: 10px;
      font-family: 'Syne', sans-serif;
      font-size: .95rem;
      font-weight: 700;
      text-decoration: none;
      transition: background .15s, transform .1s;
      cursor: pointer;
    }
    .btn-primary {
      background: #0d1b3e;
      color: #fff;
    }
    .btn-primary:hover {
      background: #2563eb;
      transform: translateY(-1px);
    }
    .btn-secondary {
      background: #f0f5ff;
      color: #2563eb;
      margin-top: 10px;
      display: block;
      font-size: .85rem;
    }
    .btn-secondary:hover { background: #dbeafe; }
  </style>
</head>
<body>
  <div class="card">
    <div class="logo">Shop<span>Moz</span></div>

    <?php if ($estado === 'sucesso'): ?>
      <div class="icon">✅</div>
      <h2>Email Verificado!</h2>
      <p>
        A sua conta foi activada com sucesso.<br>
        Já pode começar a fazer compras na ShopMoz!
      </p>
      <a href="/shopmoz/index.php" class="btn btn-primary">Ir para a Loja</a>

    <?php elseif ($estado === 'ja_verificado'): ?>
      <div class="icon">ℹ️</div>
      <h2>Email Já Verificado</h2>
      <p>
        A sua conta já está activa.<br>
        Pode iniciar sessão normalmente.
      </p>
      <a href="/shopmoz/pages/login.php" class="btn btn-primary">Iniciar Sessão</a>

    <?php else: ?>
      <div class="icon">❌</div>
      <h2>Link Inválido</h2>
      <p>
        Este link de verificação é inválido ou já foi utilizado.<br>
        Se ainda não verificou o seu email, crie uma nova conta.
      </p>
      <a href="/shopmoz/pages/register.php" class="btn btn-primary">Criar Conta</a>
      <a href="/shopmoz/pages/login.php" class="btn btn-secondary">Iniciar Sessão</a>

    <?php endif; ?>
  </div>
</body>
</html>
