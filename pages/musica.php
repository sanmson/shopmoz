<?php
$page_title = 'Música e Instrumentos — ShopMoz';
require_once __DIR__ . '/../includes/produtos.php';
require_once __DIR__ . '/../includes/header.php';
?>

      <section id="musica">
        <div class="section-header">
          <div class="section-title">🎵 Música e Instrumentos</div>
        </div>
        <p class="section-desc">Instrumentos e equipamento musical ao melhor preço.</p>
        <div class="products-grid">
          <?php
            if (!empty($produtos['musica_instrumentos'])) {
              foreach ($produtos['musica_instrumentos'] as $p) renderProdutoCard($p);
            } else {
              echo '<p style="color:#888;padding:1rem;">Nenhum produto disponível de momento.</p>';
            }
          ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
