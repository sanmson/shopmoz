<?php
$page_title = 'Casa e Electrodomésticos — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';
?>

      <section id="casa">
        <div class="section-header">
          <div class="section-title">🏠 Casa e Electrodomésticos</div>
        </div>
        <p class="section-desc">Tudo para a sua casa ao melhor preço.</p>
        <div class="products-grid">
          <?php
            if (!empty($produtos['casa_electrodomesticos'])) {
              foreach ($produtos['casa_electrodomesticos'] as $p) renderProdutoCard($p);
            } else {
              echo '<p style="color:#888;padding:1rem;">Nenhum produto disponível de momento.</p>';
            }
          ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
