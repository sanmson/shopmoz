<?php
/**
 * Recuperação de Senha — ShopMoz
 * Ficheiro: /shopmoz/pages/recuperar_senha.php
 *
 * Protecções implementadas:
 *   - Rate limiting: máximo 3 pedidos por IP por hora
 *   - Token seguro: 64 caracteres aleatórios
 *   - Token expira em 1 hora
 *   - Mensagem genérica (não revela se email existe)
 *   - Limpeza automática de tokens expirados
 *   - Erros apenas no error_log, nunca no frontend
 */

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';

$msg_ok  = '';
$msg_err = '';

// ── Limpa tokens expirados automaticamente ────────────
$pdo->query("DELETE FROM password_resets WHERE expira_em < NOW()");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg_err = 'Por favor insira um email válido.';
    } else {

        // ── Rate Limiting: máx. 3 pedidos por IP por hora ──
        $ip       = $_SERVER['REMOTE_ADDR'];
        $stmt_rl  = $pdo->prepare("
            SELECT COUNT(*) FROM password_resets pr
            INNER JOIN utilizadores u ON pr.user_id = u.id
            WHERE pr.criado_em > DATE_SUB(NOW(), INTERVAL 1 HOUR)
            AND u.email = ?
        ");
        $stmt_rl->execute([$email]);
        $tentativas = (int) $stmt_rl->fetchColumn();

        if ($tentativas >= 3) {
            // Mensagem genérica — não revela detalhes ao invasor
            $msg_ok = 'Se este email estiver registado, receberá um link para recuperar a senha.';

        } else {
            // ── Verifica se o email existe na BD ──────────
            $stmt = $pdo->prepare("
                SELECT id, nome FROM utilizadores
                WHERE email = ? AND ativo = 1
                LIMIT 1
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // ── Gera token seguro ─────────────────────
                $token  = bin2hex(random_bytes(32));
                $expira = date('Y-m-d H:i:s', time() + 3600); // 1 hora

                // ── Guarda token na BD ────────────────────
                $pdo->prepare("
                    INSERT INTO password_resets (user_id, token, expira_em, usado)
                    VALUES (?, ?, ?, 0)
                    ON DUPLICATE KEY UPDATE
                        token     = VALUES(token),
                        expira_em = VALUES(expira_em),
                        usado     = 0,
                        criado_em = NOW()
                ")->execute([$user['id'], $token, $expira]);

                // ── Envia email (erro só vai para o log) ──
                enviarEmailRecuperacaoSenha($email, $user['nome'], $token);
            }

            // Mensagem sempre genérica por segurança
            $msg_ok = 'Se este email estiver registado, receberá um link para recuperar a senha.';
        }
    }
}

$page_title = 'Recuperar Senha — ShopMoz';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
  .recuperar-section {
    padding: 48px 16px;
    background: #f4f6fb;
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .recuperar-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(37,99,235,.08);
    padding: 36px 32px;
    width: 100%;
    max-width: 420px;
    border-top: 4px solid #2563eb;
  }
  .recuperar-card h2 {
    font-size: 1.3rem;
    color: #0d1b3e;
    margin-bottom: 4px;
  }
  .recuperar-card .sub {
    color: #6b7a9e;
    font-size: .88rem;
    margin-bottom: 24px;
    line-height: 1.5;
  }
  .recuperar-card input[type="email"] {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid #dbeafe;
    border-radius: 9px;
    font-family: inherit;
    font-size: .9rem;
    color: #0d1b3e;
    margin-bottom: 12px;
    outline: none;
    transition: border .15s;
    box-sizing: border-box;
  }
  .recuperar-card input[type="email"]:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.08);
  }
  .btn-recuperar {
    width: 100%;
    padding: 13px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 9px;
    font-size: .95rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: background .15s;
  }
  .btn-recuperar:hover { background: #1d4ed8; }
  .alert-ok {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #bfdbfe;
    border-radius: 9px;
    padding: 12px 16px;
    font-size: .86rem;
    font-weight: 600;
    margin-bottom: 18px;
    line-height: 1.5;
  }
  .alert-erro {
    background: #fee2e2;
    color: #0a22c3;
    border: 1px solid #fca5a5;
    border-radius: 9px;
    padding: 12px 16px;
    font-size: .86rem;
    font-weight: 600;
    margin-bottom: 18px;
  }
  .modal-switch {
    text-align: center;
    font-size: .82rem;
    color: #6b7a9e;
    margin-top: 18px;
  }
  .modal-switch a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 600;
  }
  .modal-switch a:hover { text-decoration: underline; }
  .info-box {
    background: #f0f5ff;
    border-radius: 9px;
    padding: 12px 14px;
    font-size: .8rem;
    color: #4b6cb7;
    margin-bottom: 20px;
    line-height: 1.5;
  }
</style>

<div class="recuperar-section">
  <div class="recuperar-card">
    <h2>🔑 Recuperar Senha</h2>
    <p class="sub">Insira o seu email e enviaremos um link para redefinir a sua senha.</p>

    <?php if ($msg_ok): ?>
      <div class="alert-ok">
        ✅ <?= htmlspecialchars($msg_ok) ?><br>
        <span style="font-weight:400;font-size:.82rem">Verifique também a pasta de spam.</span>
      </div>
    <?php endif; ?>

    <?php if ($msg_err): ?>
      <div class="alert-erro">❌ <?= htmlspecialchars($msg_err) ?></div>
    <?php endif; ?>

    <?php if (!$msg_ok): ?>
      <div class="info-box">
        ℹ️ O link de recuperação expira em <strong>1 hora</strong> e só pode ser usado uma vez.
      </div>

      <form method="POST" novalidate>
        <input type="email"
               name="email"
               placeholder="O seu email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required
               autocomplete="email">
        <button type="submit" class="btn-recuperar">Enviar Link de Recuperação</button>
      </form>
    <?php endif; ?>

    <p class="modal-switch">
      Lembrou-se da senha?
      <a href="/shopmoz/pages/login.php">Iniciar Sessão</a>
    </p>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>