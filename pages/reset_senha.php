<?php
/**
 * Redefinir Senha — ShopMoz
 * Ficheiro: /shopmoz/pages/reset_senha.php
 *
 * Acedido via link do email: ?token=...
 */

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../includes/db.php';

$msg_ok  = '';
$msg_err = '';
$token   = $_GET['token'] ?? '';
$valido  = false;
$user_id = null;

// Valida o token
if ($token) {
    $stmt = $pdo->prepare("
        SELECT pr.user_id, pr.expira_em, pr.usado
        FROM password_resets pr
        WHERE pr.token = ? AND pr.usado = 0 AND pr.expira_em > NOW()
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();

    if ($reset) {
        $valido  = true;
        $user_id = $reset['user_id'];
    } else {
        $msg_err = 'Link inválido ou expirado. Solicite um novo.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valido) {
    $nova_senha    = $_POST['nova_senha']    ?? '';
    $conf_senha    = $_POST['conf_senha']    ?? '';

    if (strlen($nova_senha) < 8) {
        $msg_err = 'A senha deve ter pelo menos 8 caracteres.';
    } elseif ($nova_senha !== $conf_senha) {
        $msg_err = 'As senhas não coincidem.';
    } else {
        $hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        // Actualiza a senha
        $pdo->prepare("UPDATE utilizadores SET password_hash = ? WHERE id = ?")
            ->execute([$hash, $user_id]);

        // Marca o token como usado
        $pdo->prepare("UPDATE password_resets SET usado = 1 WHERE token = ?")
            ->execute([$token]);

        $msg_ok = 'Senha redefinida com sucesso! Pode agora iniciar sessão.';
        $valido = false; // Esconde o formulário
    }
}

$page_title = 'Redefinir Senha — ShopMoz';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-section">
  <div class="auth-card">
    <h2>🔑 Nova Senha</h2>

    <?php if ($msg_ok): ?>
      <div class="alert-info">✅ <?= htmlspecialchars($msg_ok) ?></div>
      <p style="text-align:center;margin-top:16px">
        <a href="/shopmoz/pages/login.php" class="btn-modal-submit" style="display:inline-block;text-decoration:none">Ir para o Login</a>
      </p>
    <?php endif; ?>

    <?php if ($msg_err): ?>
      <div class="alert-erro">❌ <?= htmlspecialchars($msg_err) ?></div>
      <p class="modal-switch"><a href="/shopmoz/pages/recuperar_senha.php">Solicitar novo link</a></p>
    <?php endif; ?>

    <?php if ($valido): ?>
      <p class="sub">Insira a sua nova senha.</p>
      <form method="POST" novalidate>
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <input type="password" name="nova_senha" placeholder="Nova senha (mín. 8 caracteres)" required>
        <input type="password" name="conf_senha" placeholder="Confirmar nova senha" required>
        <button type="submit" class="btn-modal-submit">Redefinir Senha</button>
      </form>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
