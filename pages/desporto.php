<?php
$page_title = 'Desporto — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';

// Agrupa por clube
$clubes = [];
foreach ($produtos['desporto'] as $p) {
    $clube = $p['clube'] ?? 'Outros';
    $clubes[$clube][] = $p;
}
?>

      <section id="desporto">
        <div class="section-title">🏆 Desporto — Camisas de Futebol</div>
        <p class="section-desc">Veste as cores do teu clube favorito. Todas as camisas a 2.500 MT.</p>

        <?php foreach ($clubes as $clube => $itens): ?>
          <h3 class="clube-header">🔵 <?= htmlspecialchars($clube) ?></h3>
          <div class="products-grid">
            <?php foreach ($itens as $p) renderProdutoCard($p); ?>
          </div>
        <?php endforeach; ?>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
