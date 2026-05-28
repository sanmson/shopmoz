<?php
$page_title = 'Chinelos & Calçado — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';
?>

      <section id="calcados">
        <div class="section-title">👟 Chinelos &amp; Calçado</div>
        <p class="section-desc">Os melhores calçados para todos os estilos. Entrega em Maputo e arredores.</p>
        <div class="products-grid">
          <?php foreach ($produtos['calcados'] as $p) renderProdutoCard($p); ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
