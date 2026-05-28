<?php
$page_title = 'Decoração — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';
?>

      <section id="decoracao">
        <div class="section-header">
          <div class="section-title">🛋️ Decoração</div>
        </div>
        <p class="section-desc">Artigos de decoração para tornar a sua casa ainda mais bonita.</p>
        <div class="products-grid">
          <?php
            if (!empty($produtos['decoracao'])) {
              foreach ($produtos['decoracao'] as $p) renderProdutoCard($p);
            } else {
              echo '<p style="color:#888;padding:1rem;">Nenhum produto disponível de momento.</p>';
            }
          ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
