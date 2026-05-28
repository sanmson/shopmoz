<?php
// ✅ TODA a lógica PHP ANTES de qualquer include/output

// Sessão já iniciada pelo header.php — mas como ainda não incluímos,
// precisamos iniciá-la aqui manualmente
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Verificação de login ──────────────────────────────
if (!isset($_SESSION['user'])) {
    $_SESSION['redirect_after_login'] = '/shopmoz/pages/checkout.php';
    header('Location: /shopmoz/pages/login.php?msg=login_required');
    exit;
}

// ── Dados do carrinho ─────────────────────────────────
$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) $total += $item['preco'] * $item['qty'];

// ── Processar pedido ──────────────────────────────────
$sucesso = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart)) {
    // Aqui integraria com gateway de pagamento
    $_SESSION['cart'] = [];
    $sucesso = true;
}

// ── Só agora inclui o header (envia HTML) ─────────────
$page_title = 'Finalizar Compra — ShopMoz';
require_once __DIR__ . '/../includes/header.php';
?>

      <section class="auth-section">
        <div class="auth-card" style="max-width:520px;">

          <?php if ($sucesso): ?>
            <!-- ✅ Pedido confirmado -->
            <div style="text-align:center;padding:2rem;">
              <p style="font-size:3rem">✅</p>
              <h2>Pedido confirmado!</h2>
              <p>
                Obrigado pela sua compra,
                <strong><?= htmlspecialchars($_SESSION['user']['nome']) ?></strong>.<br>
                Entraremos em contacto em breve.
              </p>
              <a href="/shopmoz/index.php" class="btn-hero">Continuar a comprar</a>
            </div>

          <?php elseif (empty($cart)): ?>
            <!-- 🛒 Carrinho vazio -->
            <div style="text-align:center;padding:2rem;">
              <p style="font-size:3rem">🛒</p>
              <p>O seu carrinho está vazio.</p>
              <a href="/shopmoz/index.php" class="btn-hero">Voltar ao início</a>
            </div>

          <?php else: ?>
            <!-- 📋 Formulário de checkout -->
            <div class="section-title">Finalizar Compra</div>
            <p style="margin-bottom:1.2rem;">
              <strong>Total: <?= number_format($total, 0, ',', '.') ?> MT</strong>
            </p>

            <form method="POST">
              <input type="text"
                     name="nome"
                     placeholder="Nome completo"
                     value="<?= htmlspecialchars($_SESSION['user']['nome'] ?? '') ?>"
                     required>

              <input type="tel"
                     name="telefone"
                     placeholder="Número de telefone"
                     required>

              <input type="text"
                     name="morada"
                     placeholder="Morada de entrega"
                     required>

              <select name="pagamento"
                      style="width:100%;padding:.75rem;margin-bottom:1rem;border-radius:8px;border:1px solid #ddd;font-family:'Poppins',sans-serif;"
                      required>
                <option value="">Forma de pagamento</option>
                <option value="mpesa">M-Pesa</option>
                <option value="emola">e-Mola</option>
                <option value="entrega">visa</option>
              </select>

              <button type="submit" class="btn-modal-submit">
                Confirmar Pedido
              </button>
            </form>

          <?php endif; ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>