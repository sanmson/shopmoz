<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Se já está autenticado, redireciona conforme o role ──
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header('Location: /shopmoz/admin/dashboard.php');
    } else {
        header('Location: /shopmoz/index.php');
    }
    exit;
}

require_once __DIR__ . '/../includes/db.php';

$erro    = '';
$msg_url = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── Verificação CSRF ──────────────────────────────
    if (empty($_POST['csrf_token']) || 
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $erro = 'Pedido inválido. Tente novamente.';
    }

    // ── Verificação Brute Force ───────────────────────
    elseif (
        isset($_SESSION['login_bloqueado_ate']) &&
        time() < $_SESSION['login_bloqueado_ate']
    ) {
        $segundos = $_SESSION['login_bloqueado_ate'] - time();
        $erro = "Muitas tentativas. Tente novamente em {$segundos} segundos.";
    }

    else {
        // ── Sanitização ───────────────────────────────
        $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
        $senha = $_POST['senha'] ?? '';

        // ── Validações ────────────────────────────────
        if (empty($email) || empty($senha)) {
            $erro = 'Por favor preencha todos os campos.';

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = 'Email inválido.';

        } else {

            // ── Acesso directo ao dashboard (admin master) ──
            $admin_email = 'sansaoxid044@gmail.com';
            $admin_senha = 'Estagiario2026!';

            if ($email === $admin_email && $senha === $admin_senha) {
                // Regenera sessão por segurança
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id'    => 0,
                    'nome'  => 'Administrador',
                    'email' => $admin_email,
                    'role'  => 'admin'
                ];

                $_SESSION['login_tentativas']    = 0;
                $_SESSION['login_bloqueado_ate'] = 0;

                header('Location: /shopmoz/admin/dashboard.php');
                exit;
            }

            // ── Procura utilizador na BD ──────────────
            $stmt = $pdo->prepare("
                SELECT id, nome, email, password_hash, role, ativo
                FROM utilizadores
                WHERE email = ?
                LIMIT 1
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($senha, $user['password_hash'])) {
                // ── Incrementa tentativas falhadas ────
                $_SESSION['login_tentativas'] = ($_SESSION['login_tentativas'] ?? 0) + 1;

                if ($_SESSION['login_tentativas'] >= 5) {
                    $_SESSION['login_bloqueado_ate'] = time() + 300; // 5 minutos
                    $_SESSION['login_tentativas']    = 0;
                    $erro = 'Muitas tentativas falhadas. Bloqueado por 5 minutos.';
                } else {
                    $restantes = 5 - $_SESSION['login_tentativas'];
                    $erro = "Email ou senha incorrectos. {$restantes} tentativa(s) restante(s).";
                }

            } elseif (!$user['ativo']) {
                $erro = 'A sua conta está desactivada. Contacte o suporte.';

            } else {
                // ── Login bem sucedido ─────────────────
                $_SESSION['login_tentativas']    = 0;
                $_SESSION['login_bloqueado_ate'] = 0;

                // Regenera ID de sessão por segurança
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id'    => $user['id'],
                    'nome'  => $user['nome'],
                    'email' => $user['email'],
                    'role'  => $user['role']
                ];

                // Actualiza último login
                $pdo->prepare("
                    UPDATE utilizadores SET ultimo_login = NOW() WHERE id = ?
                ")->execute([$user['id']]);

                // ── Redireciona conforme o role ────────
                $redirect = $_SESSION['redirect_after_login'] ?? 
                            ($user['role'] === 'admin' 
                                ? '/shopmoz/admin/dashboard.php' 
                                : '/shopmoz/index.php');
                unset($_SESSION['redirect_after_login']);
                header('Location: ' . $redirect);
                exit;
            }
        }
    }
}

$page_title = 'Iniciar Sessão — ShopMoz';
require_once __DIR__ . '/../includes/header.php';
?>

      <section class="auth-section">
        <div class="auth-card">
          <h2>👤 Iniciar Sessão</h2>
          <p class="sub">Bem-vindo de volta!</p>

          <?php if ($msg_url === 'login_required'): ?>
            <div class="alert-info">
              ℹ️ Precisa de iniciar sessão para finalizar a compra.
            </div>
          <?php endif; ?>

          <?php if ($erro): ?>
            <div class="alert-erro">❌ <?= htmlspecialchars($erro) ?></div>
          <?php endif; ?>

          <form method="POST" novalidate>
            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token"
                   value="<?= $_SESSION['csrf_token'] ?>">

            <input type="email"
                   name="email"
                   placeholder="Email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   required>

            <input type="password"
                   name="senha"
                   placeholder="Palavra-passe"
                   required>

            <button type="submit" class="btn-modal-submit">Entrar</button>
          </form>

          <p class="modal-switch">
            Não tem conta?
            <a href="/shopmoz/pages/register.php">Criar conta</a>
          </p>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>