<?php
$page_title = 'Novidades — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';

$todos = array_merge($produtos['calcados'], $produtos['smartphones']);
$novidades = array_filter($todos, fn($p) => ($p['badge'] ?? '') === 'Novo');
?>

      <section>
        <div class="section-title">🆕 Novidades</div>
        <p class="section-desc">Os produtos mais recentes chegaram à ShopMoz!</p>
        <div class="products-grid">
          <?php foreach ($novidades as $p) renderProdutoCard($p); ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
