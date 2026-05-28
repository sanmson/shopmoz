<?php
$page_title = 'Carrinho — ShopMoz';
require_once __DIR__ . '/../includes/header.php';

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) $total += $item['preco'] * $item['qty'];
?>

      <section class="carrinho-section">
        <div class="section-title">🛒 O Seu Carrinho</div>

        <?php if (empty($cart)): ?>
          <div class="empty-state">
            <p>O seu carrinho está vazio.</p>
            <a href="/shopmoz/index.php" class="btn-hero">Continuar a comprar</a>
          </div>
        <?php else: ?>
          <table class="cart-table">
            <thead>
              <tr>
                <th>Produto</th>
                <th>Preço Unit.</th>
                <th>Qtd</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cart as $key => $item): ?>
                <tr>
                  <td><?= htmlspecialchars($item['nome']) ?></td>
                  <td><?= number_format($item['preco'], 0, ',', '.') ?> MT</td>
                  <td>
                    <form method="POST" action="/shopmoz/pages/cart-action.php"
                          style="display:flex;gap:.4rem;align-items:center;">
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="key"    value="<?= htmlspecialchars($key) ?>">
                      <input type="number" name="qty" value="<?= (int)$item['qty'] ?>"
                             min="1" max="99" style="width:55px;">
                      <button type="submit" class="btn-mini">✓</button>
                    </form>
                  </td>
                  <td><?= number_format($item['preco'] * $item['qty'], 0, ',', '.') ?> MT</td>
                  <td>
                    <form method="POST" action="/shopmoz/pages/cart-action.php">
                      <input type="hidden" name="action" value="remove">
                      <input type="hidden" name="key"    value="<?= htmlspecialchars($key) ?>">
                      <button type="submit" class="btn-mini btn-mini-danger">✕</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td colspan="2"><strong><?= number_format($total, 0, ',', '.') ?> MT</strong></td>
              </tr>
            </tfoot>
          </table>

          <div class="cart-actions">
            <form method="POST" action="/shopmoz/pages/cart-action.php">
              <input type="hidden" name="action" value="clear">
              <button type="submit" class="btn-outline">🗑️ Limpar carrinho</button>
            </form>
            <a href="/shopmoz/pages/checkout.php" class="btn-hero">Finalizar Compra →</a>
          </div>
        <?php endif; ?>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
