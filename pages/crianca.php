<?php
$page_title = 'Criança — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';
?>

      <section id="crianca">
        <div class="section-header">
          <div class="section-title">🧸 Criança</div>
        </div>
        <p class="section-desc">Produtos para os mais pequenos com qualidade e segurança.</p>
        <div class="products-grid">
          <?php
            if (!empty($produtos['crianca'])) {
              foreach ($produtos['crianca'] as $p) renderProdutoCard($p);
            } else {
              echo '<p style="color:#888;padding:1rem;">Nenhum produto disponível de momento.</p>';
            }
          ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
