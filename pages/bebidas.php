<?php
$page_title = 'Bebidas — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';
?>

      <section id="bebidas">
        <div class="section-header">
          <div class="section-title">🍾 Bebidas</div>
        </div>
        <p class="section-desc">As melhores bebidas ao melhor preço em Moçambique.</p>
        <div class="products-grid">
          <?php
            if (!empty($produtos['bebidas'])) {
              foreach ($produtos['bebidas'] as $p) renderProdutoCard($p);
            } else {
              echo '<p style="color:#888;padding:1rem;">Nenhum produto disponível de momento.</p>';
            }
          ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
