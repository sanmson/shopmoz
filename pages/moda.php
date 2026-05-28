<?php
$page_title = 'Moda e Acessórios — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';
?>

      <section id="moda">
        <div class="section-header">
          <div class="section-title">👜 Moda e Acessórios</div>
        </div>
        <p class="section-desc">Os melhores acessórios de moda em Moçambique.</p>
        <div class="products-grid">
          <?php
            if (!empty($produtos['moda_acessorios'])) {
              foreach ($produtos['moda_acessorios'] as $p) renderProdutoCard($p);
            } else {
              echo '<p style="color:#888;padding:1rem;">Nenhum produto disponível de momento.</p>';
            }
          ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
