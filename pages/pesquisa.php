<?php
$page_title = 'Pesquisa — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';

$q   = trim($_GET['q']   ?? '');
$cat = trim($_GET['cat'] ?? '');

// Junta tudo num array plano
$todos = array_merge(
    $produtos['calcados'],
    $produtos['desporto'],
    $produtos['smartphones'],
    $produtos['tvs']
);

$resultados = [];
foreach ($todos as $p) {
    if ($q && stripos($p['nome'], $q) === false) continue;
    $resultados[] = $p;
}
?>

      <section class="pesquisa-section">
        <div class="section-title">🔍 Resultados da pesquisa<?= $q ? ' para "' . htmlspecialchars($q) . '"' : '' ?></div>

        <?php if (empty($resultados)): ?>
          <div class="empty-state">
            <p>Nenhum produto encontrado<?= $q ? ' para "' . htmlspecialchars($q) . '"' : '' ?>.</p>
            <a href="/shopmoz/index.php" class="btn-hero">Ver todos os produtos</a>
          </div>
        <?php else: ?>
          <p><?= count($resultados) ?> produto(s) encontrado(s).</p>
          <div class="products-grid">
            <?php foreach ($resultados as $p) renderProdutoCard($p); ?>
          </div>
        <?php endif; ?>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
