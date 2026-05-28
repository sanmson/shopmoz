<?php
require_once __DIR__ . '/../includes/produtos.php';

// Junta todos os produtos num array plano indexado por ID
$todos = array_merge(
    $produtos['calcados']           ?? [],
    $produtos['desporto']           ?? [],
    $produtos['smartphones']        ?? [],
    $produtos['tvs']                ?? [],
    $produtos['bebidas']            ?? [],
    $produtos['crianca']            ?? [],
    $produtos['vestuario']          ?? [],
    $produtos['musica_instrumentos']?? [],
    $produtos['decoracao']          ?? [],
    $produtos['moda_acessorios']    ?? [],
);

$indexado = [];
foreach ($todos as $p) $indexado[$p['id']] = $p;

$id      = $_GET['id'] ?? '';
$produto = $indexado[$id] ?? null;

// Determina se o produto precisa de tamanho
$prefixo  = $id ? $id[0] : '';           // 'c' = calçados, 'v' = vestuário
$tem_calcado  = ($prefixo === 'c');
$tem_vestuario= ($prefixo === 'v');

$page_title = $produto
    ? htmlspecialchars($produto['nome']) . ' — ShopMoz'
    : 'Produto — ShopMoz';

require_once __DIR__ . '/../includes/header.php';
?>

<style>
  /* ===== PRODUTO DETALHE ===== */
  .produto-detalhe {
    display: flex;
    gap: 40px;
    padding: 32px 0;
    align-items: flex-start;
    flex-wrap: wrap;
  }

  /* Imagem principal */
  .produto-img-wrap {
    flex: 0 0 420px;
    max-width: 420px;
    background: #f9f9f9;
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 380px;
    border: 1px solid #eee;
  }
  .produto-img-wrap img {
    width: 100%;
    height: 420px;
    object-fit: contain;
    padding: 16px;
  }

  /* Info lateral */
  .produto-info-wrap {
    flex: 1;
    min-width: 280px;
  }
  .produto-info-wrap h1 {
    font-size: 1.7rem;
    font-weight: 700;
    color: #0a1f5c;
    margin-bottom: 8px;
  }
  .product-price-old {
    text-decoration: line-through;
    color: #aaa;
    font-size: 1rem;
    margin: 0;
  }
  .preco-grande {
    font-size: 2rem;
    font-weight: 800;
    color: #0a1f5c;
    margin: 4px 0 20px;
  }
  .produto-desc {
    color: #555;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 24px;
  }

  /* Tamanhos */
  .tamanhos-label {
    font-weight: 600;
    font-size: 0.95rem;
    color: #0a1f5c;
    margin-bottom: 10px;
    display: block;
  }
  /* Contador de tamanho */
  .tamanho-spinner {
    display: flex;
    align-items: center;
    gap: 0;
    margin-bottom: 24px;
    width: fit-content;
    border: 2px solid #0a1f5c;
    border-radius: 10px;
    overflow: hidden;
  }
  .tamanho-spinner .spin-col {
    display: flex;
    flex-direction: column;
  }
  .spin-btn {
    background: #0a1f5c;
    color: #fff;
    border: none;
    width: 38px;
    height: 30px;
    font-size: 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s;
    line-height: 1;
  }
  .spin-btn:hover { background: #06133a; }
  .spin-btn:first-child { border-bottom: 1px solid #1a3a8f; }
  .spin-valor {
    min-width: 70px;
    text-align: center;
    font-size: 1.5rem;
    font-weight: 800;
    color: #0a1f5c;
    padding: 0 12px;
    border-right: 2px solid #0a1f5c;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
  }
  .spin-label-col {
    padding: 0 14px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #555;
    line-height: 1.3;
    display: flex;
    align-items: center;
    background: #fff;
  }
  .tamanho-aviso {
    color: #0a1f5c;
    font-size: 0.85rem;
    margin-bottom: 12px;
    display: none;
  }

  /* Botões */
  .btn-add-lg {
    width: 100%;
    padding: 14px;
    font-size: 1.05rem;
    border-radius: 10px;
    margin-bottom: 12px;
    background: #0a1f5c;
    color: #fff;
    border: none;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s;
  }
  .btn-add-lg:hover { background: #06133a; }

  .btn-voltar {
    display: inline-block;
    color: #555;
    font-size: 0.9rem;
    text-decoration: none;
    margin-top: 4px;
  }
  .btn-voltar:hover { color: #0a1f5c; }

  .empty-state {
    text-align: center;
    padding: 80px 20px;
    color: #888;
  }
  .empty-state a { margin-top: 16px; display: inline-block; }

  @media (max-width: 768px) {
    .produto-img-wrap { flex: 0 0 100%; max-width: 100%; }
    .produto-detalhe  { gap: 24px; }
  }
</style>

<?php if (!$produto): ?>
  <div class="empty-state">
    <p style="font-size:3rem">❌</p>
    <p>Produto não encontrado.</p>
    <a href="/shopmoz/index.php" class="btn-hero">Voltar ao Início</a>
  </div>

<?php else:
  $preco_fmt = !empty($produto['preco'])
    ? number_format($produto['preco'], 0, ',', '.') . ' MT'
    : 'Consulte o preço';
  $emoji = $produto['emoji'] ?? '📦';
?>

<div class="produto-detalhe">

  <!-- IMAGEM -->
  <div class="produto-img-wrap">
    <img src="/shopmoz/<?= htmlspecialchars($produto['img'] ?? '') ?>"
         alt="<?= htmlspecialchars($produto['nome']) ?>"
         onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size:6rem\'><?= $emoji ?></span>'">
  </div>

  <!-- INFORMAÇÕES -->
  <div class="produto-info-wrap">

    <?php if (!empty($produto['badge'])): ?>
      <span class="product-badge"><?= htmlspecialchars($produto['badge']) ?></span>
    <?php endif; ?>

    <h1><?= htmlspecialchars($produto['nome']) ?></h1>

    <?php if (!empty($produto['preco_antigo'])): ?>
      <p class="product-price-old"><?= number_format($produto['preco_antigo'], 0, ',', '.') ?> MT</p>
    <?php endif; ?>

    <p class="preco-grande"><?= $preco_fmt ?></p>

    <p class="produto-desc">
      Produto disponível para entrega em Maputo e arredores.<br>
      Garantia de qualidade e satisfação.
    </p>

    <!-- ===== TAMANHOS: CALÇADOS ===== -->
    <?php if ($tem_calcado): ?>
      <span class="tamanhos-label">👟 Tamanho do Pé:</span>
      <div class="tamanho-spinner">
        <div class="spin-valor" id="val-calcado">38</div>
        <div class="spin-col">
          <button class="spin-btn" onclick="spinTamanho('calcado', 1)">▲</button>
          <button class="spin-btn" onclick="spinTamanho('calcado', -1)">▼</button>
        </div>
        <div class="spin-label-col">Tamanho<br>do Pé</div>
      </div>
      <p class="tamanho-aviso" id="aviso-tamanho"></p>
    <?php endif; ?>

    <!-- ===== TAMANHOS: VESTUÁRIO ===== -->
    <?php if ($tem_vestuario): ?>
      <span class="tamanhos-label">👗 Tamanho da Roupa:</span>
      <div class="tamanho-spinner">
        <div class="spin-valor" id="val-vestuario">M</div>
        <div class="spin-col">
          <button class="spin-btn" onclick="spinTamanho('vestuario', 1)">▲</button>
          <button class="spin-btn" onclick="spinTamanho('vestuario', -1)">▼</button>
        </div>
        <div class="spin-label-col">Tamanho<br>da Roupa</div>
      </div>
      <p class="tamanho-aviso" id="aviso-tamanho"></p>
    <?php endif; ?>

    <!-- BOTÃO CARRINHO -->
    <button class="btn-add btn-add-lg"
            onclick="adicionarComTamanho('<?= htmlspecialchars($produto['id'], ENT_QUOTES) ?>',
                                         '<?= htmlspecialchars($produto['nome'], ENT_QUOTES) ?>',
                                         <?= intval($produto['preco'] ?? 0) ?>,
                                         <?= ($tem_calcado || $tem_vestuario) ? 'true' : 'false' ?>)">
      🛒 Adicionar ao Carrinho
    </button>

    <a href="javascript:history.back()" class="btn-voltar">← Voltar</a>

  </div><!-- /produto-info-wrap -->
</div><!-- /produto-detalhe -->

<script>
  // Calçado: 28 → 50
  const calcadoOpcoes = Array.from({length: 23}, (_, i) => i + 28);
  let calcadoIdx = calcadoOpcoes.indexOf(38); // começa em 38

  // Vestuário: XS → 2XL
  const vestuarioOpcoes = ['XS','S','M','L','XL','XXL','2XL'];
  let vestuarioIdx = vestuarioOpcoes.indexOf('M'); // começa em M

  function spinTamanho(tipo, dir) {
    if (tipo === 'calcado') {
      calcadoIdx = Math.max(0, Math.min(calcadoOpcoes.length - 1, calcadoIdx + dir));
      document.getElementById('val-calcado').textContent = calcadoOpcoes[calcadoIdx];
    } else {
      vestuarioIdx = Math.max(0, Math.min(vestuarioOpcoes.length - 1, vestuarioIdx + dir));
      document.getElementById('val-vestuario').textContent = vestuarioOpcoes[vestuarioIdx];
    }
  }

  function getTamanhoSeleccionado(precisaTamanho, tipo) {
    if (!precisaTamanho) return null;
    if (tipo === 'calcado') return calcadoOpcoes[calcadoIdx];
    if (tipo === 'vestuario') return vestuarioOpcoes[vestuarioIdx];
    return null;
  }

  function adicionarComTamanho(id, nome, preco, precisaTamanho) {
    const tipo = id[0] === 'c' ? 'calcado' : id[0] === 'v' ? 'vestuario' : null;
    const tamanho = getTamanhoSeleccionado(precisaTamanho, tipo);
    const nomeCompleto = tamanho ? nome + ' (Tam. ' + tamanho + ')' : nome;
    addToCart(id, nomeCompleto, preco);
  }
</script>

<!-- BOTÃO CARRINHO — adiciona onclick com 'this' -->
<button class="btn-add btn-add-lg"
        onclick="adicionarComTamanho(
            '<?= htmlspecialchars($produto['id'], ENT_QUOTES) ?>',
            '<?= htmlspecialchars($produto['nome'], ENT_QUOTES) ?>',
            <?= intval($produto['preco'] ?? 0) ?>,
            <?= ($tem_calcado || $tem_vestuario) ? 'true' : 'false' ?>,
            this)">  <!-- ✅ passa 'this' -->
  🛒 Adicionar ao Carrinho
</button>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>