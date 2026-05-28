<?php
$page_title = 'Os Meus Pedidos — ShopMoz';
require_once __DIR__ . '/../includes/header.php';
?>
      <section class="auth-section">
        <div class="auth-card">
          <div class="section-title">📦 Os Meus Pedidos</div>
          <?php if (!isset($_SESSION['user'])): ?>
            <p>Por favor <a href="/shopmoz/pages/login.php">inicie sessão</a> para ver os seus pedidos.</p>
          <?php else: ?>
            <p>Ainda não tem pedidos registados.</p>
            <a href="/shopmoz/index.php" class="btn-hero">Começar a comprar</a>
          <?php endif; ?>
        </div>
      </section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
