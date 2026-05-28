<?php
$page_title = 'Electrónicos — ShopMoz';

// Carrega os produtos — ajusta o caminho se necessário
if (file_exists(__DIR__ . '/../includes/produtos.php')) {
    require_once __DIR__ . '/../includes/produtos.php';
} elseif (file_exists(__DIR__ . '/../data/produtos.php')) {
    require_once __DIR__ . '/../data/produtos.php';
} else {
    die('Erro: ficheiro de produtos não encontrado.');
}

require_once __DIR__ . '/../includes/header.php';
?>

      <!-- ===== SMARTPHONES ===== -->
      <section id="electronicos">
        <div class="section-title">📱 Smartphones</div>
        <p class="section-desc">Os melhores smartphones ao melhor preço em Moçambique.</p>
        <div class="products-grid">
          <?php
          if (!empty($produtos['smartphones'])) {
              foreach ($produtos['smartphones'] as $p) renderProdutoCard($p);
          } else {
              echo '<p style="color:#888;padding:1rem;">Nenhum smartphone disponível de momento.</p>';
          }
          ?>
        </div>
      </section>

      <!-- ===== TELEVISÕES ===== -->
      <section id="tvs" style="margin-top:2rem;">
        <div class="section-title">📺 Televisões</div>
        <p class="section-desc">Smart TVs das melhores marcas. Consulte o preço disponível.</p>
        <div class="products-grid">
          <?php
          if (!empty($produtos['tvs'])) {
              foreach ($produtos['tvs'] as $p) renderProdutoCard($p);
          } else {
              echo '<p style="color:#888;padding:1rem;">Nenhuma televisão disponível de momento.</p>';
          }
          ?>
        </div>
      </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>