<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_count   = array_sum(array_column($_SESSION['cart'], 'qty'));
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Caminho correcto para o CSS (DOCUMENT_ROOT em vez de __DIR__)
$css_path = $_SERVER['DOCUMENT_ROOT'] . '/shopmoz/assets/css/styles.css';
$css_v    = @filemtime($css_path) ?: '1';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($page_title ?? 'ShopMoz — Compras Online em Moçambique') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/shopmoz/assets/css/styles.css?v=<?= $css_v ?>">

  <style>
    /* ===== TOAST ===== */
    @keyframes toastIn  { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
    @keyframes toastOut { from { opacity:1; transform:translateY(0); }    to { opacity:0; transform:translateY(16px); } }
    .toast-cart {
      position: fixed; bottom: 24px; right: 24px; color: #fff;
      padding: 14px 22px; border-radius: 12px;
      font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.92rem;
      z-index: 99999; box-shadow: 0 6px 24px rgba(0,0,0,0.18);
      animation: toastIn 0.3s ease forwards; max-width: 320px;
      pointer-events: none; display: flex; align-items: center; gap: 8px;
    }
    .toast-cart.hide { animation: toastOut 0.3s ease forwards; }
    .toast-success   { background: linear-gradient(135deg, #2ecc71, #27ae60); }
    .toast-error     { background: linear-gradient(135deg, #0a1f5c, #06133a); }
    .toast-cart .toast-icon { font-size: 1.1rem; }

    /* ===== LOADING ===== */
    .btn-add.loading { opacity:.65; cursor:not-allowed; pointer-events:none; position:relative; }
    .btn-add.loading::after {
      content:''; display:inline-block; width:14px; height:14px;
      border:2px solid rgba(255,255,255,0.5); border-top-color:#fff;
      border-radius:50%; animation:spin 0.6s linear infinite;
      margin-left:8px; vertical-align:middle;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ===== BADGE bump ===== */
    @keyframes bump { 0%{transform:scale(1)} 40%{transform:scale(1.6)} 100%{transform:scale(1)} }
    .cart-badge.bump { animation: bump 0.35s ease; }

    /* ===== ALERTAS ===== */
    .alert-erro, .alert-info {
      padding:12px 16px; border-radius:8px; margin-bottom:1rem;
      font-size:.9rem; font-weight:500;
    }
    .alert-erro { background:#eef2fb; color:#06133a; border:1px solid #b3c3e8; }
    .alert-info { background:#e8f4fd; color:#1565c0; border:1px solid #bbdefb; }

    /* ===== NAV BAR ===== */
    .nav-bar { position: relative; }

    /* ===== BOTAO CATEGORIAS ===== */
    .nav-dropdown { position: static; display: flex; align-items: stretch; }

    #btn-categorias {
      display: flex;
      align-items: center;
      gap: 6px;
      background: #ffffff;
      color: #111111 !important;
      padding: 0 18px;
      height: 100%;
      min-height: 40px;
      font-weight: 700;
      font-size: .85rem;
      font-family: 'Poppins', sans-serif;
      letter-spacing: 0.3px;
      border-radius: 0;
      cursor: pointer;
      user-select: none;
      white-space: nowrap;
      text-decoration: none;
      transition: background 0.2s, color 0.2s;
    }
    #btn-categorias:hover,
    #btn-categorias.open {
      background: #e8eef8 !important;
      color: #0a1f5c !important;
    }

    /* ===== MENU DROPDOWN ===== */
    .nav-dropdown-menu {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      z-index: 9999;
      background: #ffffff;
      border-top: 3px solid #0a1f5c;
      border-radius: 0 0 12px 12px;
      box-shadow: 0 12px 32px rgba(0,0,0,0.18);
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      overflow: hidden;
      max-height: 0;
      opacity: 0;
      pointer-events: none;
      transition: max-height 0.35s ease, opacity 0.28s ease;
    }
    .nav-dropdown-menu.open {
      max-height: 600px;
      opacity: 1;
      pointer-events: auto;
    }
    .nav-dropdown-menu a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 13px 20px;
      color: #333333;
      font-size: 0.88rem;
      font-weight: 500;
      text-decoration: none;
      border-bottom: 1px solid #f0f0f0;
      transition: background 0.18s, color 0.18s, padding-left 0.18s;
    }
    .nav-dropdown-menu a:hover {
      background: #eef2fb;
      color: #0a1f5c;
      padding-left: 28px;
    }

    @media (max-width: 900px) {
      .nav-dropdown-menu { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
      .nav-dropdown-menu { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <!-- ===== TOP BAR ===== -->
  <div class="top-bar">
    <div class="top-bar-inner">
      <?php if (isset($_SESSION['user'])): ?>
        <span>👤 <?= htmlspecialchars($_SESSION['user']['nome']) ?></span>
        <span class="sep">|</span>
        <a href="/shopmoz/pages/logout.php">🚪 Sair</a>
      <?php else: ?>
        <a href="/shopmoz/pages/login.php">👤 Iniciar Sessão</a>
        <span class="sep">|</span>
        <a href="/shopmoz/pages/register.php" class="btn-criar">✚ Criar Conta</a>
      <?php endif; ?>
      <span class="sep">|</span>
      <a href="/shopmoz/pages/pedidos.php">📦 Os Meus Pedidos</a>
      <span class="sep">|</span>
      <a href="/shopmoz/pages/ajuda.php">❓ Ajuda</a>
    </div>
  </div>

  <!-- ===== HEADER ===== -->
  <header>
    <div class="header-inner">
      <a href="/shopmoz/index.php" class="logo">Shop<span>Moz</span></a>
      <form class="search-bar" action="/shopmoz/pages/pesquisa.php" method="GET">
        <select class="search-select" name="categoria">
          <option value="">Categorias</option>
          <option value="alimentos">Alimentos</option>
          <option value="bebidas">Bebidas</option>
          <option value="casa">Casa &amp; Jardim</option>
          <option value="electronicos">Electrónicos</option>
          <option value="papelaria">Papelaria</option>
          <option value="calcados">Chinelos e Calçados</option>
          <option value="vestuario-feminino">Vestuário Feminino</option>
          <option value="vestuario-masculino">Vestuário Masculino</option>
          <option value="desporto">Desporto</option>
          <option value="criancas">Crianças</option>
          <option value="brinquedos">Brinquedos</option>
        </select>
        <input class="search-input" type="text" name="q"
               placeholder="Insira aqui a sua pesquisa..."
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"/>
        <button type="submit" class="btn-search">PESQUISAR</button>
      </form>
      <a href="/shopmoz/pages/carrinho.php" class="cart-btn" aria-label="Carrinho">
        🛒
        <span class="cart-badge" id="cart-badge"><?= $cart_count > 0 ? $cart_count : '' ?></span>
      </a>
    </div>
  </header>

  <!-- ===== NAV BAR ===== -->
  <nav class="nav-bar">
    <div class="nav-inner">

      <!-- BOTAO CATEGORIAS -->
      <div class="nav-dropdown">
        <a href="#" id="btn-categorias">&#9776; Categorias &#9662;</a>
      </div>

      <a href="/shopmoz/index.php"               <?= $current_page === 'index'         ? 'class="active"' : '' ?>>Início</a>
      <a href="/shopmoz/pages/promocoes.php"     <?= $current_page === 'promocoes'     ? 'class="active"' : '' ?>>Promoções</a>
      <a href="/shopmoz/pages/novidades.php"     <?= $current_page === 'novidades'     ? 'class="active"' : '' ?>>Novidades</a>
      <a href="/shopmoz/pages/gas.php"           <?= $current_page === 'gas'           ? 'class="active"' : '' ?>>Gás de Cozinha</a>
      <a href="/shopmoz/pages/rancho.php"        <?= $current_page === 'rancho'        ? 'class="active"' : '' ?>>Rancho Fácil</a>
      <a href="/shopmoz/pages/electronicos.php"  <?= $current_page === 'electronicos'  ? 'class="active"' : '' ?>>Electrónicos</a>
      <a href="/shopmoz/pages/zona-entregas.php" <?= $current_page === 'zona-entregas' ? 'class="active"' : '' ?>>Zona de Entregas</a>
    </div>

    <!-- MENU DROPDOWN DE CATEGORIAS -->
    <div class="nav-dropdown-menu" id="cat-menu">
      <a href="/shopmoz/pages/categoria.php?cat=bebidas"> Bebidas</a>
      <a href="/shopmoz/pages/categoria.php?cat=crianca"> Criança</a>
      <a href="/shopmoz/pages/categoria.php?cat=casa"> Casa e Electrodomésticos</a>
      <a href="/shopmoz/pages/categoria.php?cat=electronicos"> Electrónicos</a>
      <a href="/shopmoz/pages/categoria.php?cat=tvs"> Televisores</a>
      <a href="/shopmoz/pages/categoria.php?cat=musica"> Música e Instrumentos</a>
      <a href="/shopmoz/pages/categoria.php?cat=desporto"> Desporto</a>
      <a href="/shopmoz/pages/categoria.php?cat=calcados"> Chinelos e Calçados</a>
      <a href="/shopmoz/pages/categoria.php?cat=vestuario"> Vestuário</a>
      <a href="/shopmoz/pages/categoria.php?cat=moda"> Moda e Acessórios</a>
      <a href="/shopmoz/pages/categoria.php?cat=decoracao"> Decoração</a>
    </div>
  </nav>

  <!-- ===== DROPDOWN JS inline — funciona sem depender do script.js externo ===== -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var btn  = document.getElementById('btn-categorias');
      var menu = document.getElementById('cat-menu');

      if (!btn || !menu) return;

      // Abre / fecha ao clicar no botao Categorias
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var isOpen = menu.classList.contains('open');
        menu.classList.toggle('open', !isOpen);
        btn.classList.toggle('open', !isOpen);
      });

      // Fecha ao clicar fora da nav
      document.addEventListener('click', function (e) {
        if (!e.target.closest('.nav-bar')) {
          menu.classList.remove('open');
          btn.classList.remove('open');
        }
      });

      // Fecha ao clicar num link dentro do menu
      menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          menu.classList.remove('open');
          btn.classList.remove('open');
        });
      });
    });
  </script>

  <!-- ===== MAIN LAYOUT ===== -->
  <div class="main-layout">
    <main class="content-area">