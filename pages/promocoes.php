<?php
$page_title = 'Promoções — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';

// Filtra produtos com preço antigo (em promoção)
$todos = array_merge($produtos['calcados'], $produtos['smartphones']);
$promocoes = array_filter($todos, fn($p) => !empty($p['preco_antigo']) || !empty($p['badge']));
?>

      <section>
        <div class="section-title">🔥 Promoções</div>
        <p class="section-desc">Aproveite os melhores descontos disponíveis!</p>
        <div class="products-grid">
          <?php foreach ($promocoes as $p) renderProdutoCard($p); ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
