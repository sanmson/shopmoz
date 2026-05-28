<?php
/**
 * categoria.php — Página genérica de categoria
 * Uso: /shopmoz/pages/categoria.php?cat=bebidas
 */

require_once __DIR__ . '/../includes/produtos.php';

// Mapa de slugs da URL → chave no array $produtos
$mapa_categorias = [
    'bebidas'      => 'bebidas',
    'crianca'      => 'crianca',
    'casa'         => 'casa_electrodomesticos',
    'electronicos' => 'smartphones',
    'tvs'          => 'tvs',
    'musica'       => 'musica_instrumentos',
    'desporto'     => 'desporto',
    'calcados'     => 'calcados',
    'vestuario'    => 'vestuario',
    'moda'         => 'moda_acessorios',
    'decoracao'    => 'decoracao',
];

// Títulos e emojis para cada categoria
$info_categorias = [
    'bebidas'      => ['titulo' => 'Bebidas',                  'emoji' => '🍾'],
    'crianca'      => ['titulo' => 'Criança',                  'emoji' => '🧸'],
    'casa'         => ['titulo' => 'Casa e Electrodomésticos', 'emoji' => '🏠'],
    'electronicos' => ['titulo' => 'Electrónicos & Smartphones','emoji' => '📱'],
    'tvs'          => ['titulo' => 'Televisores',              'emoji' => '📺'],
    'musica'       => ['titulo' => 'Música e Instrumentos',    'emoji' => '🎵'],
    'desporto'     => ['titulo' => 'Desporto',                 'emoji' => '⚽'],
    'calcados'     => ['titulo' => 'Chinelos e Calçados',      'emoji' => '👟'],
    'vestuario'    => ['titulo' => 'Vestuário',                'emoji' => '👗'],
    'moda'         => ['titulo' => 'Moda e Acessórios',        'emoji' => '👜'],
    'decoracao'    => ['titulo' => 'Decoração',                'emoji' => '🛋️'],
];

$cat_slug = $_GET['cat'] ?? '';

// Validar categoria
if (!array_key_exists($cat_slug, $mapa_categorias)) {
    header('Location: /shopmoz/index.php');
    exit;
}

$chave      = $mapa_categorias[$cat_slug];
$lista      = $produtos[$chave] ?? [];
$info       = $info_categorias[$cat_slug];
$page_title = $info['titulo'] . ' — ShopMoz';

require_once __DIR__ . '/../includes/header.php';
?>

<style>
  .cat-page-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 24px 0 16px;
    border-bottom: 3px solid #e63946;
    margin-bottom: 24px;
  }
  .cat-page-header h1 {
    font-size: 1.8rem;
    font-weight: 700;
    color: #1a1a2e;
    margin: 0;
  }
  .cat-page-header .emoji {
    font-size: 2rem;
  }
  .cat-count {
    margin-left: auto;
    font-size: 0.9rem;
    color: #666;
    background: #f5f5f5;
    padding: 4px 12px;
    border-radius: 20px;
  }
  .sem-produtos {
    text-align: center;
    padding: 80px 20px;
    color: #888;
  }
  .sem-produtos .icon { font-size: 4rem; }
  .sem-produtos p { margin-top: 16px; font-size: 1.1rem; }
</style>

<div class="cat-page-header">
  <span class="emoji"><?= $info['emoji'] ?></span>
  <h1><?= htmlspecialchars($info['titulo']) ?></h1>
  <span class="cat-count"><?= count($lista) ?> produto<?= count($lista) !== 1 ? 's' : '' ?></span>
</div>

<?php if (empty($lista)): ?>
  <div class="sem-produtos">
    <div class="icon">📦</div>
    <p>Ainda não há produtos nesta categoria.</p>
    <a href="/shopmoz/index.php" style="color:#e63946;">← Voltar ao início</a>
  </div>
<?php else: ?>
  <div class="products-grid">
    <?php foreach ($lista as $p): ?>
      <?php renderProdutoCard($p); ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>