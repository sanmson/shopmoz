<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Gerar token CSRF se não existir ──────────────────
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ── Se já está autenticado, redireciona ──────────────
if (isset($_SESSION['user'])) {
    header('Location: /shopmoz/index.php');
    exit;
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';

$erro   = '';
$msg_ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── Verificação CSRF ──────────────────────────────
    if (empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $erro = 'Pedido inválido. Tente novamente.';
    } else {
        // ── Sanitização ───────────────────────────────
        $nome  = trim(htmlspecialchars($_POST['nome']  ?? ''));
        $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
        $senha = $_POST['senha']     ?? '';
        $conf  = $_POST['confirmar'] ?? '';

        // ── Validações ────────────────────────────────
        if (empty($nome) || empty($email) || empty($senha)) {
            $erro = 'Por favor preencha todos os campos.';

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = 'Email inválido.';

        } elseif (strlen($senha) < 8) {
            $erro = 'A senha deve ter pelo menos 8 caracteres.';

        } elseif ($senha !== $conf) {
            $erro = 'As senhas não coincidem.';

        } else {
            // ── Verifica se email já existe ───────────
            $stmt = $pdo->prepare("SELECT id FROM utilizadores WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $erro = 'Este email já está registado.';
            } else {
                // ── Gera token de verificação ─────────
                $token_verificacao = bin2hex(random_bytes(32));
                $hash              = password_hash($senha, PASSWORD_BCRYPT);

                // ── Insere na BD (conta INACTIVA até verificar email) ──
                $stmt = $pdo->prepare("
                    INSERT INTO utilizadores
                        (nome, email, password_hash, role, ativo, token_verificacao, email_verificado)
                    VALUES
                        (?, ?, ?, 'cliente', 0, ?, 0)
                ");
                $stmt->execute([$nome, $email, $hash, $token_verificacao]);

                // ── Envia email de verificação ────────
                enviarEmailVerificacao($email, $nome, $token_verificacao);

                // ── Mostra mensagem — NÃO inicia sessão ainda ──
                $msg_ok = "Conta criada! Enviámos um email de verificação para <strong>" . htmlspecialchars($email) . "</strong>. Clique no link para activar a sua conta.";
            }
        }
    }
}

$page_title = 'Criar Conta — ShopMoz';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
  .auth-section {
    min-height: 100vh;
    background: #0d1b3e;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 32px 16px;
    position: relative;
    overflow: hidden;
  }
  .auth-section::before {
    content: '';
    position: absolute;
    top: -100px; right: -100px;
    width: 380px; height: 380px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(37,99,235,.15) 0%, transparent 70%);
    pointer-events: none;
  }
  .auth-section::after {
    content: '';
    position: absolute;
    bottom: -80px; left: -80px;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(77,127,255,.10) 0%, transparent 70%);
    pointer-events: none;
  }
  .auth-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 44px 40px;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 24px 64px rgba(0,0,0,.35);
    position: relative;
    z-index: 1;
    animation: slideUp .4s ease both;
  }
  @keyframes slideUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .auth-logo {
    text-align: center;
    margin-bottom: 28px;
  }
  .auth-logo-text {
    font-family: 'Syne', sans-serif;
    font-size: 1.9rem;
    font-weight: 800;
    color: #0d1b3e;
    letter-spacing: -.03em;
  }
  .auth-logo-text span { color: #2563eb; }
  .auth-logo-sub {
    font-size: .72rem;
    color: #6b7a9e;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    margin-top: 3px;
  }
  .auth-card h2 {
    font-family: 'Syne', sans-serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: #0d1b3e;
    margin-bottom: 4px;
  }
  .auth-card .sub {
    font-size: .85rem;
    color: #6b7a9e;
    margin-bottom: 22px;
  }
  .alert-erro {
    background: #fff1f1;
    color: #991b1b;
    border: 1px solid #fca5a5;
    border-radius: 9px;
    padding: 11px 14px;
    font-size: .84rem;
    font-weight: 600;
    margin-bottom: 18px;
  }
  .alert-ok {
    background: #eff6ff;
    color: #1e40af;
    border: 1px solid #bfdbfe;
    border-radius: 9px;
    padding: 14px 16px;
    font-size: .86rem;
    font-weight: 600;
    margin-bottom: 18px;
    line-height: 1.5;
    text-align: center;
  }
  .auth-card input[type="text"],
  .auth-card input[type="email"],
  .auth-card input[type="password"] {
    width: 100%;
    padding: 13px 16px;
    border: 1.5px solid #e2e8f5;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: .92rem;
    color: #0d1b3e;
    background: #f8faff;
    outline: none;
    transition: border .15s, box-shadow .15s, background .15s;
    margin-bottom: 12px;
    box-sizing: border-box;
  }
  .auth-card input:focus {
    border-color: #2563eb;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(37,99,235,.09);
  }
  .auth-card input::placeholder { color: #a0aec0; }
  .btn-modal-submit {
    width: 100%;
    padding: 14px;
    background: #0d1b3e;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-family: 'Syne', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: background .15s, transform .1s;
    letter-spacing: .02em;
    margin-top: 4px;
  }
  .btn-modal-submit:hover {
    background: #2563eb;
    transform: translateY(-1px);
  }
  .btn-modal-submit:active { transform: translateY(0); }
  .auth-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 20px 0;
    color: #cbd5e1;
    font-size: .75rem;
  }
  .auth-divider::before,
  .auth-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f5;
  }
  .modal-switch {
    text-align: center;
    font-size: .84rem;
    color: #6b7a9e;
  }
  .modal-switch a {
    color: #2563eb;
    font-weight: 700;
    text-decoration: none;
  }
  .modal-switch a:hover { text-decoration: underline; }
  .verificacao-info {
    background: #f0f5ff;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: .8rem;
    color: #4b6cb7;
    margin-bottom: 20px;
    line-height: 1.5;
  }
  @media (max-width: 480px) {
    .auth-card { padding: 32px 22px; }
  }
</style>

<section class="auth-section">
  <div class="auth-card">

    <!-- Logo -->
    <div class="auth-logo">
      <div class="auth-logo-text">Shop<span>Moz</span></div>
      <div class="auth-logo-sub">A sua loja online em Moçambique</div>
    </div>

    <?php if ($msg_ok): ?>
      <!-- ── Estado: email enviado ── -->
      <div style="text-align:center;padding:10px 0">
        <div style="font-size:3rem;margin-bottom:16px">📧</div>
        <h2 style="margin-bottom:12px">Verifique o seu email!</h2>
        <div class="alert-ok"><?= $msg_ok ?></div>
        <p style="font-size:.82rem;color:#6b7a9e;line-height:1.6;margin-bottom:20px">
          Não recebeu o email? Verifique a pasta de <strong>spam</strong>.<br>
          O link de verificação expira em <strong>24 horas</strong>.
        </p>
        <a href="/shopmoz/pages/login.php"
           style="display:inline-block;padding:12px 28px;background:#0d1b3e;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;font-size:.9rem;transition:background .15s"
           onmouseover="this.style.background='#2563eb'"
           onmouseout="this.style.background='#0d1b3e'">
          Ir para o Login
        </a>
      </div>

    <?php else: ?>
      <!-- ── Formulário de registo ── -->
      <h2>✚ Criar Conta</h2>
      <p class="sub">Junte-se à ShopMoz hoje!</p>

      <div class="verificacao-info">
        🔒 Após o registo, enviaremos um email de verificação para activar a sua conta.
      </div>

      <?php if ($erro): ?>
        <div class="alert-erro">❌ <?= htmlspecialchars($erro) ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="text"
               name="nome"
               placeholder="Nome completo"
               value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
               required
               autocomplete="name">

        <input type="email"
               name="email"
               placeholder="Email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required
               autocomplete="email">

        <input type="password"
               name="senha"
               placeholder="Palavra-passe (mín. 8 caracteres)"
               required
               autocomplete="new-password">

        <input type="password"
               name="confirmar"
               placeholder="Confirmar palavra-passe"
               required
               autocomplete="new-password">

        <button type="submit" class="btn-modal-submit">Criar Conta</button>
      </form>

      <div class="auth-divider">ou</div>

      <p class="modal-switch">
        Já tem conta?
        <a href="/shopmoz/pages/login.php">Iniciar sessão</a>
      </p>

    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>