<?php
/**
 * Dashboard Administrador — ShopMoz
 * Ficheiro: /shopmoz/admin/dashboard.php
 */

if (session_status() === PHP_SESSION_NONE) session_start();

// ── Protecção: só admins ──────────────────────────────
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /shopmoz/pages/login.php');
    exit;
}

// ── CAMINHO CORRIGIDO: admin/ está ao mesmo nível que includes/ ──
require_once __DIR__ . '/../includes/db.php';

$admin_nome  = htmlspecialchars($_SESSION['user']['nome']);
$admin_ini   = strtoupper(mb_substr($_SESSION['user']['nome'], 0, 1));
$admin_email = htmlspecialchars($_SESSION['user']['email']);

// ============================================================
// ACÇÕES POST
// ============================================================
$msg_ok  = '';
$msg_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'apagar_user') {
        $uid = intval($_POST['user_id'] ?? 0);
        if ($uid > 0 && $uid !== intval($_SESSION['user']['id'])) {
            $pdo->prepare("DELETE FROM utilizadores WHERE id = ? AND role != 'admin'")
                ->execute([$uid]);
            $msg_ok = 'Utilizador removido com sucesso.';
        } else {
            $msg_err = 'Não é possível apagar este utilizador.';
        }
    }

    if ($acao === 'promover_admin') {
        $uid = intval($_POST['user_id'] ?? 0);
        if ($uid > 0) {
            $pdo->prepare("UPDATE utilizadores SET role = 'admin' WHERE id = ?")
                ->execute([$uid]);
            $msg_ok = 'Utilizador promovido a administrador!';
        }
    }

    if ($acao === 'rebaixar_cliente') {
        $uid = intval($_POST['user_id'] ?? 0);
        if ($uid > 0 && $uid !== intval($_SESSION['user']['id'])) {
            $pdo->prepare("UPDATE utilizadores SET role = 'cliente' WHERE id = ?")
                ->execute([$uid]);
            $msg_ok = 'Administrador rebaixado para cliente.';
        } else {
            $msg_err = 'Não pode alterar a sua própria conta.';
        }
    }

    if ($acao === 'toggle_ativo') {
        $uid   = intval($_POST['user_id'] ?? 0);
        $atual = intval($_POST['ativo_atual'] ?? 1);
        if ($uid > 0 && $uid !== intval($_SESSION['user']['id'])) {
            $pdo->prepare("UPDATE utilizadores SET ativo = ? WHERE id = ?")
                ->execute([$atual ? 0 : 1, $uid]);
            $msg_ok = $atual ? 'Conta desactivada.' : 'Conta activada.';
        }
    }

    if ($acao === 'update_estado') {
        $eid    = intval($_POST['enc_id'] ?? 0);
        $estado = $_POST['estado'] ?? '';
        $estados_validos_post = ['pendente','pago','em_processamento','enviado','entregue','cancelado','reembolsado'];
        if ($eid > 0 && in_array($estado, $estados_validos_post)) {
            $pdo->prepare("UPDATE encomendas SET estado = ? WHERE id = ?")
                ->execute([$estado, $eid]);
            $msg_ok = 'Estado da encomenda actualizado.';
        }
    }
}

// ============================================================
// QUERIES — KPIs
// ============================================================
$hoje = date('Y-m-d');

$total_enc      = $pdo->query("SELECT COUNT(*) FROM encomendas")->fetchColumn() ?: 0;
$enc_hoje       = $pdo->query("SELECT COUNT(*) FROM encomendas WHERE DATE(data) = '$hoje'")->fetchColumn() ?: 0;
$enc_pendentes  = $pdo->query("SELECT COUNT(*) FROM encomendas WHERE estado = 'pendente'")->fetchColumn() ?: 0;
$enc_entregues  = $pdo->query("SELECT COUNT(*) FROM encomendas WHERE estado = 'entregue'")->fetchColumn() ?: 0;

$receita_total  = $pdo->query("SELECT COALESCE(SUM(total),0) FROM encomendas WHERE estado NOT IN ('cancelado','reembolsado')")->fetchColumn() ?: 0;
$receita_hoje   = $pdo->query("SELECT COALESCE(SUM(total),0) FROM encomendas WHERE DATE(data) = '$hoje' AND estado NOT IN ('cancelado','reembolsado')")->fetchColumn() ?: 0;
$receita_mes    = $pdo->query("SELECT COALESCE(SUM(total),0) FROM encomendas WHERE MONTH(data) = MONTH(NOW()) AND YEAR(data) = YEAR(NOW()) AND estado NOT IN ('cancelado','reembolsado')")->fetchColumn() ?: 0;

$total_users    = $pdo->query("SELECT COUNT(*) FROM utilizadores")->fetchColumn() ?: 0;
$users_hoje     = $pdo->query("SELECT COUNT(*) FROM utilizadores WHERE DATE(data_registo) = '$hoje'")->fetchColumn() ?: 0;
$total_admins   = $pdo->query("SELECT COUNT(*) FROM utilizadores WHERE role = 'admin'")->fetchColumn() ?: 0;

$total_produtos = $pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo = 1")->fetchColumn() ?: 0;
$stock_baixo    = $pdo->query("SELECT COUNT(*) FROM produtos WHERE stock < 5 AND ativo = 1")->fetchColumn() ?: 0;

// ============================================================
// QUERIES — GRÁFICOS
// ============================================================
$vendas_7d = $pdo->query("
    SELECT DATE(data) as dia,
           COALESCE(SUM(total),0) as receita,
           COUNT(*) as qtd
    FROM encomendas
    WHERE data >= DATE_SUB(NOW(), INTERVAL 7 DAY)
      AND estado NOT IN ('cancelado','reembolsado')
    GROUP BY DATE(data)
    ORDER BY dia ASC
")->fetchAll();

$vendas_30d = $pdo->query("
    SELECT DATE(data) as dia, COALESCE(SUM(total),0) as receita
    FROM encomendas
    WHERE data >= DATE_SUB(NOW(), INTERVAL 30 DAY)
      AND estado NOT IN ('cancelado','reembolsado')
    GROUP BY DATE(data)
    ORDER BY dia ASC
")->fetchAll();

$estados_dist = $pdo->query("
    SELECT estado, COUNT(*) as qtd FROM encomendas GROUP BY estado
")->fetchAll();

$metodos_dist = $pdo->query("
    SELECT metodo_pagamento as metodo, COUNT(*) as qtd
    FROM encomendas
    GROUP BY metodo_pagamento
")->fetchAll();

$users_mensal = $pdo->query("
    SELECT DATE_FORMAT(data_registo,'%Y-%m') as mes, COUNT(*) as qtd
    FROM utilizadores
    WHERE data_registo >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY mes ORDER BY mes ASC
")->fetchAll();

$top_produtos = $pdo->query("
    SELECT ie.nome_produto,
           SUM(ie.quantidade) as total_vendido,
           SUM(ie.subtotal)   as receita
    FROM itens_encomenda ie
    INNER JOIN encomendas e ON ie.encomenda_id = e.id
    WHERE e.estado NOT IN ('cancelado','reembolsado')
    GROUP BY ie.nome_produto
    ORDER BY total_vendido DESC
    LIMIT 8
")->fetchAll();

// ============================================================
// QUERIES — TABELAS
// ============================================================
$enc_recentes = $pdo->query("
    SELECT e.id, e.numero_encomenda, e.data, e.estado, e.total,
           e.metodo_pagamento,
           u.nome AS cliente, u.email
    FROM encomendas e
    LEFT JOIN utilizadores u ON e.user_id = u.id
    ORDER BY e.data DESC LIMIT 10
")->fetchAll();

$utilizadores = $pdo->query("
    SELECT id, nome, email, telefone, role, ativo, data_registo, ultimo_login
    FROM utilizadores
    ORDER BY data_registo DESC
")->fetchAll();

$produtos_stock = $pdo->query("
    SELECT id, nome, preco, stock, ativo
    FROM produtos
    WHERE stock < 10
    ORDER BY stock ASC LIMIT 10
")->fetchAll();

// ============================================================
// PREPARA DADOS PARA JS
// ============================================================
$js = [
    'dias7'      => json_encode(array_column($vendas_7d,   'dia')),
    'rec7'       => json_encode(array_column($vendas_7d,   'receita')),
    'qtd7'       => json_encode(array_column($vendas_7d,   'qtd')),
    'dias30'     => json_encode(array_column($vendas_30d,  'dia')),
    'rec30'      => json_encode(array_column($vendas_30d,  'receita')),
    'est_labels' => json_encode(array_column($estados_dist,'estado')),
    'est_vals'   => json_encode(array_column($estados_dist,'qtd')),
    'met_labels' => json_encode(array_column($metodos_dist,'metodo')),
    'met_vals'   => json_encode(array_column($metodos_dist,'qtd')),
    'usr_meses'  => json_encode(array_column($users_mensal,'mes')),
    'usr_qtds'   => json_encode(array_column($users_mensal,'qtd')),
];

$estados_validos = ['pendente','pago','em_processamento','enviado','entregue','cancelado','reembolsado'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Dashboard Admin — ShopMoz</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy:    #0d1b3e;
      --navy2:   #152548;
      --accent:  #2563eb;
      --accent2: #4d7fff;
      --white:   #ffffff;
      --off:     #f4f6fb;
      --border:  #e2e8f5;
      --text:    #0d1b3e;
      --muted:   #6b7a9e;
      --success: #10b981;
      --warn:    #f59e0b;
      --danger:  #ef4444;
      --sw: 250px;
      --hh: 62px;
      --r:  12px;
      --sh: 0 2px 14px rgba(13,27,62,.07);
    }

    body { font-family:'DM Sans',sans-serif; background:var(--off); color:var(--text); min-height:100vh; }

    /* ── SIDEBAR ── */
    .sb {
      position:fixed; top:0; left:0;
      width:var(--sw); height:100vh;
      background:var(--navy);
      display:flex; flex-direction:column;
      z-index:200; overflow-y:auto;
    }
    .sb-logo {
      padding:22px 22px 18px;
      font-family:'Syne',sans-serif;
      font-size:1.45rem; font-weight:800;
      color:#fff; letter-spacing:-.03em;
      border-bottom:1px solid rgba(255,255,255,.08);
    }
    .sb-logo span { color:var(--accent2); }
    .sb-logo small {
      display:block; font-family:'DM Sans',sans-serif;
      font-size:.65rem; font-weight:500;
      color:rgba(255,255,255,.3);
      letter-spacing:.1em; text-transform:uppercase; margin-top:3px;
    }
    .sb-nav { padding:16px 0; flex:1; }
    .sb-section { padding:0 14px; margin-bottom:2px; }
    .sb-lbl {
      font-size:.62rem; font-weight:700;
      color:rgba(255,255,255,.22);
      letter-spacing:.12em; text-transform:uppercase;
      padding:10px 8px 5px;
    }
    .sb-item {
      display:flex; align-items:center; gap:9px;
      padding:9px 11px; border-radius:9px;
      color:rgba(255,255,255,.5); font-size:.85rem; font-weight:500;
      cursor:pointer; transition:all .15s;
      text-decoration:none; border:none; background:none;
      width:100%; text-align:left; margin-bottom:1px;
    }
    .sb-item:hover { background:rgba(255,255,255,.07); color:#fff; }
    .sb-item.active { background:var(--accent); color:#fff; }
    .sb-item .ico { font-size:.95rem; width:18px; text-align:center; flex-shrink:0; }
    .sb-item .badge-n {
      margin-left:auto; background:var(--danger);
      color:#fff; font-size:.62rem; font-weight:700;
      padding:2px 6px; border-radius:20px;
    }
    .sb-foot { padding:14px; border-top:1px solid rgba(255,255,255,.08); }
    .sb-user {
      display:flex; align-items:center; gap:9px;
      padding:9px 11px; background:rgba(255,255,255,.06); border-radius:9px;
      margin-bottom:8px;
    }
    .sb-avatar {
      width:34px; height:34px; border-radius:50%;
      background:var(--accent); display:flex;
      align-items:center; justify-content:center;
      font-weight:700; font-size:.88rem; color:#fff; flex-shrink:0;
    }
    .sb-uname { font-size:.82rem; font-weight:600; color:#fff; }
    .sb-uemail { font-size:.68rem; color:rgba(255,255,255,.3); }
    .btn-logout {
      display:flex; align-items:center; gap:7px;
      width:100%; padding:9px 11px;
      background:rgba(239,68,68,.12); border:1px solid rgba(239,68,68,.2);
      border-radius:9px; color:#ff8b8b; font-size:.8rem; font-weight:600;
      font-family:'DM Sans',sans-serif; cursor:pointer; transition:all .15s;
      text-decoration:none;
    }
    .btn-logout:hover { background:rgba(239,68,68,.22); color:#ffacac; }

    /* ── MAIN ── */
    .main { margin-left:var(--sw); min-height:100vh; display:flex; flex-direction:column; }

    .topbar {
      position:sticky; top:0; z-index:100;
      height:var(--hh); background:var(--white);
      border-bottom:1px solid var(--border);
      display:flex; align-items:center;
      justify-content:space-between; padding:0 26px;
      box-shadow:var(--sh);
    }
    .topbar-title { font-family:'Syne',sans-serif; font-size:1.05rem; font-weight:700; color:var(--navy); }
    .topbar-right { display:flex; align-items:center; gap:10px; }
    .topbar-date  { font-size:.78rem; color:var(--muted); }
    .btn-site {
      display:flex; align-items:center; gap:5px;
      padding:6px 13px; background:var(--navy); color:#fff;
      border-radius:8px; font-size:.78rem; font-weight:600;
      text-decoration:none; transition:background .15s;
    }
    .btn-site:hover { background:var(--accent); }

    .content { padding:24px; flex:1; }

    /* ── SECTIONS ── */
    .sec { display:none; animation:fadeUp .3s ease both; }
    .sec.active { display:block; }
    @keyframes fadeUp {
      from { opacity:0; transform:translateY(14px); }
      to   { opacity:1; transform:translateY(0); }
    }

    /* ── ALERTS ── */
    .alert {
      padding:11px 16px; border-radius:9px; font-size:.85rem;
      font-weight:600; margin-bottom:18px;
      display:flex; align-items:center; gap:8px;
    }
    .alert-ok  { background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; }
    .alert-err { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }

    /* ── KPI GRID ── */
    .kpi-grid {
      display:grid; grid-template-columns:repeat(4,1fr);
      gap:16px; margin-bottom:24px;
    }
    .kpi {
      background:var(--white); border:1px solid var(--border);
      border-radius:var(--r); padding:20px 18px;
      box-shadow:var(--sh); position:relative; overflow:hidden;
    }
    .kpi::before {
      content:''; position:absolute; top:0; left:0; right:0; height:3px;
    }
    .kpi.blue::before   { background:var(--accent); }
    .kpi.green::before  { background:var(--success); }
    .kpi.orange::before { background:var(--warn); }
    .kpi.red::before    { background:var(--danger); }
    .kpi-ico { position:absolute; top:16px; right:16px; font-size:1.7rem; opacity:.1; }
    .kpi-lbl { font-size:.72rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.07em; margin-bottom:8px; }
    .kpi-val { font-family:'Syne',sans-serif; font-size:1.75rem; font-weight:800; color:var(--navy); line-height:1; margin-bottom:6px; }
    .kpi-sub { font-size:.74rem; color:var(--muted); }
    .kpi-sub .up   { color:var(--success); font-weight:700; }
    .kpi-sub .down { color:var(--danger);  font-weight:700; }

    /* ── CHART CARDS ── */
    .charts-2 { display:grid; grid-template-columns:2fr 1fr; gap:16px; margin-bottom:24px; }
    .charts-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; margin-bottom:24px; }
    .charts-2-eq { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px; }
    .cc {
      background:var(--white); border:1px solid var(--border);
      border-radius:var(--r); padding:20px; box-shadow:var(--sh);
    }
    .cc-title { font-family:'Syne',sans-serif; font-size:.9rem; font-weight:700; color:var(--navy); margin-bottom:3px; }
    .cc-sub   { font-size:.73rem; color:var(--muted); margin-bottom:16px; }
    .cw  { position:relative; height:220px; }
    .cw-sm { position:relative; height:190px; }
    .cw-lg { position:relative; height:260px; }

    /* ── TABLE CARD ── */
    .tc {
      background:var(--white); border:1px solid var(--border);
      border-radius:var(--r); box-shadow:var(--sh);
      overflow:hidden; margin-bottom:22px;
    }
    .tc-head {
      display:flex; align-items:center; justify-content:space-between;
      padding:16px 20px; border-bottom:1px solid var(--border);
    }
    .tc-title { font-family:'Syne',sans-serif; font-size:.93rem; font-weight:700; color:var(--navy); }
    .tc-count { font-size:.75rem; color:var(--muted); }

    table { width:100%; border-collapse:collapse; }
    thead th {
      padding:9px 14px; font-size:.7rem; font-weight:700;
      color:var(--muted); text-transform:uppercase; letter-spacing:.06em;
      background:var(--off); text-align:left; border-bottom:1px solid var(--border);
    }
    tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
    tbody tr:last-child { border-bottom:none; }
    tbody tr:hover { background:#f8faff; }
    tbody td { padding:11px 14px; font-size:.84rem; color:var(--text); vertical-align:middle; }

    .sb-badge {
      display:inline-flex; align-items:center; gap:4px;
      padding:3px 9px; border-radius:20px;
      font-size:.7rem; font-weight:700; white-space:nowrap;
    }
    .s-pendente         { background:#fef3c7; color:#92400e; }
    .s-pago             { background:#dbeafe; color:#1e40af; }
    .s-em_processamento { background:#ede9fe; color:#5b21b6; }
    .s-enviado          { background:#cffafe; color:#0e7490; }
    .s-entregue         { background:#d1fae5; color:#065f46; }
    .s-cancelado        { background:#fee2e2; color:#991b1b; }
    .s-reembolsado      { background:#fce7f3; color:#9d174d; }

    .role-badge {
      display:inline-block; padding:2px 8px; border-radius:20px;
      font-size:.68rem; font-weight:700;
    }
    .role-admin   { background:#dbeafe; color:#1e40af; }
    .role-cliente { background:#f0fdf4; color:#166534; }
    .ativo-on  { background:#d1fae5; color:#065f46; }
    .ativo-off { background:#fee2e2; color:#991b1b; }

    .btn-sm {
      padding:4px 10px; border-radius:6px;
      font-size:.72rem; font-weight:700;
      font-family:'DM Sans',sans-serif; cursor:pointer;
      border:none; transition:all .15s; margin-right:3px;
    }
    .btn-danger  { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
    .btn-danger:hover  { background:var(--danger); color:#fff; }
    .btn-success { background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; }
    .btn-success:hover { background:var(--success); color:#fff; }
    .btn-warn    { background:#fef3c7; color:#92400e; border:1px solid #fde68a; }
    .btn-warn:hover    { background:var(--warn); color:#fff; }
    .btn-info    { background:#dbeafe; color:#1e40af; border:1px solid #bfdbfe; }
    .btn-info:hover    { background:var(--accent); color:#fff; }

    .sel-estado {
      border:1.5px solid var(--border); border-radius:7px;
      padding:5px 8px; font-size:.78rem; font-family:'DM Sans',sans-serif;
      color:var(--navy); background:var(--white); outline:none; cursor:pointer;
    }
    .sel-estado:focus { border-color:var(--accent); }

    .stock-ok   { color:var(--success); font-weight:700; }
    .stock-low  { color:var(--warn);    font-weight:700; }
    .stock-zero { color:var(--danger);  font-weight:700; }

    .tpi {
      display:flex; align-items:center; gap:11px;
      padding:10px 0; border-bottom:1px solid var(--border);
    }
    .tpi:last-child { border-bottom:none; }
    .tpi-rank {
      width:26px; height:26px; border-radius:50%;
      background:var(--off); display:flex;
      align-items:center; justify-content:center;
      font-size:.73rem; font-weight:800; color:var(--navy); flex-shrink:0;
    }
    .gold   { background:#fef3c7; color:#92400e; }
    .silver { background:#f1f5f9; color:#475569; }
    .bronze { background:#fed7aa; color:#9a3412; }
    .tpi-nome { flex:1; font-size:.84rem; font-weight:600; color:var(--navy); }
    .tpi-qtd  { font-size:.78rem; color:var(--muted); white-space:nowrap; }
    .tpi-val  { font-size:.86rem; font-weight:700; color:var(--navy); white-space:nowrap; }

    @media(max-width:1200px) {
      .kpi-grid  { grid-template-columns:repeat(2,1fr); }
      .charts-2  { grid-template-columns:1fr; }
      .charts-3  { grid-template-columns:1fr 1fr; }
    }
    @media(max-width:860px) {
      .sb { transform:translateX(-100%); }
      .main { margin-left:0; }
      .charts-3, .charts-2-eq { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>

<!-- ===================== SIDEBAR ===================== -->
<aside class="sb">
  <div class="sb-logo">Shop<span>Moz</span><small>Painel de Administração</small></div>

  <nav class="sb-nav">
    <div class="sb-section">
      <div class="sb-lbl">Principal</div>
      <button class="sb-item active" onclick="show('dashboard',this)">
        <span class="ico">📊</span> Dashboard
      </button>
      <button class="sb-item" onclick="show('encomendas',this)">
        <span class="ico">📦</span> Encomendas
        <?php if ($enc_pendentes > 0): ?>
          <span class="badge-n"><?= $enc_pendentes ?></span>
        <?php endif; ?>
      </button>
    </div>
    <div class="sb-section">
      <div class="sb-lbl">Gestão</div>
      <button class="sb-item" onclick="show('utilizadores',this)">
        <span class="ico">👥</span> Utilizadores
      </button>
      <button class="sb-item" onclick="show('produtos',this)">
        <span class="ico">🏷️</span> Stock & Produtos
      </button>
    </div>
    <div class="sb-section">
      <div class="sb-lbl">Análise</div>
      <button class="sb-item" onclick="show('graficos',this)">
        <span class="ico">📈</span> Gráficos & Tendências
      </button>
      <button class="sb-item" onclick="show('top',this)">
        <span class="ico">🏆</span> Top Produtos
      </button>
    </div>
  </nav>

  <div class="sb-foot">
    <div class="sb-user">
      <div class="sb-avatar"><?= $admin_ini ?></div>
      <div>
        <div class="sb-uname"><?= $admin_nome ?></div>
        <div class="sb-uemail"><?= $admin_email ?></div>
      </div>
    </div>
    <a href="/shopmoz/pages/logout.php" class="btn-logout">🚪 Sair do Painel</a>
  </div>
</aside>

<!-- ===================== MAIN ===================== -->
<div class="main">

  <div class="topbar">
    <div class="topbar-title" id="tbar-title">📊 Dashboard</div>
    <div class="topbar-right">
      <div class="topbar-date"><?= date('d/m/Y — H:i') ?></div>
      <a href="/shopmoz/index.php" class="btn-site" target="_blank">🌐 Ver Site</a>
    </div>
  </div>

  <div class="content">

    <?php if ($msg_ok):  ?><div class="alert alert-ok" >✅ <?= htmlspecialchars($msg_ok)  ?></div><?php endif; ?>
    <?php if ($msg_err): ?><div class="alert alert-err">❌ <?= htmlspecialchars($msg_err) ?></div><?php endif; ?>

    <!-- ============================================
         SECÇÃO: DASHBOARD
         ============================================ -->
    <div class="sec active" id="sec-dashboard">

      <div class="kpi-grid">
        <div class="kpi blue">
          <div class="kpi-ico">💰</div>
          <div class="kpi-lbl">Receita Total</div>
          <div class="kpi-val"><?= number_format($receita_total,0,',','.') ?> MT</div>
          <div class="kpi-sub">Hoje: <span class="up"><?= number_format($receita_hoje,0,',','.') ?> MT</span></div>
        </div>
        <div class="kpi green">
          <div class="kpi-ico">📦</div>
          <div class="kpi-lbl">Total Encomendas</div>
          <div class="kpi-val"><?= number_format($total_enc) ?></div>
          <div class="kpi-sub">Hoje: <span class="up"><?= $enc_hoje ?> novas</span> &nbsp;·&nbsp; <?= $enc_pendentes ?> pendentes</div>
        </div>
        <div class="kpi orange">
          <div class="kpi-ico">👥</div>
          <div class="kpi-lbl">Utilizadores</div>
          <div class="kpi-val"><?= number_format($total_users) ?></div>
          <div class="kpi-sub">Hoje: <span class="up"><?= $users_hoje ?> novos</span> &nbsp;·&nbsp; <?= $total_admins ?> admins</div>
        </div>
        <div class="kpi red">
          <div class="kpi-ico">⚠️</div>
          <div class="kpi-lbl">Stock Baixo</div>
          <div class="kpi-val"><?= $stock_baixo ?></div>
          <div class="kpi-sub">Produtos com stock &lt; 5 unidades</div>
        </div>
      </div>

      <div class="charts-2">
        <div class="cc">
          <div class="cc-title">Vendas — Últimos 7 Dias</div>
          <div class="cc-sub">Receita diária e número de encomendas</div>
          <div class="cw"><canvas id="c-v7d"></canvas></div>
        </div>
        <div class="cc">
          <div class="cc-title">Estado das Encomendas</div>
          <div class="cc-sub">Distribuição actual</div>
          <div class="cw-sm"><canvas id="c-estados"></canvas></div>
        </div>
      </div>

      <div class="tc">
        <div class="tc-head">
          <div class="tc-title">📋 Encomendas Recentes</div>
          <div class="tc-count">Últimas 10</div>
        </div>
        <table>
          <thead><tr><th>#</th><th>Nº Encomenda</th><th>Cliente</th><th>Total</th><th>Pagamento</th><th>Estado</th><th>Data</th></tr></thead>
          <tbody>
            <?php if (empty($enc_recentes)): ?>
              <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:24px">Nenhuma encomenda ainda.</td></tr>
            <?php else: ?>
              <?php foreach ($enc_recentes as $e): ?>
                <tr>
                  <td><strong>#<?= $e['id'] ?></strong></td>
                  <td style="font-size:.78rem;color:var(--muted)"><?= htmlspecialchars($e['numero_encomenda']) ?></td>
                  <td>
                    <strong><?= htmlspecialchars($e['cliente'] ?? '—') ?></strong><br>
                    <span style="font-size:.73rem;color:var(--muted)"><?= htmlspecialchars($e['email'] ?? '') ?></span>
                  </td>
                  <td><strong><?= number_format($e['total'],0,',','.') ?> MT</strong></td>
                  <td style="text-transform:capitalize"><?= htmlspecialchars($e['metodo_pagamento'] ?? '—') ?></td>
                  <td><span class="sb-badge s-<?= $e['estado'] ?>"><?= $e['estado'] ?></span></td>
                  <td style="color:var(--muted);font-size:.78rem"><?= date('d/m/Y H:i', strtotime($e['data'])) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div><!-- /sec-dashboard -->


    <!-- ============================================
         SECÇÃO: ENCOMENDAS
         ============================================ -->
    <div class="sec" id="sec-encomendas">
      <div class="tc">
        <div class="tc-head">
          <div class="tc-title">📦 Gestão de Encomendas</div>
          <div class="tc-count">Total: <?= $total_enc ?></div>
        </div>
        <table>
          <thead><tr><th>#</th><th>Encomenda</th><th>Cliente</th><th>Total</th><th>Método Pag.</th><th>Estado</th><th>Data</th><th>Actualizar</th></tr></thead>
          <tbody>
            <?php if (empty($enc_recentes)): ?>
              <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:24px">Nenhuma encomenda.</td></tr>
            <?php else: ?>
              <?php foreach ($enc_recentes as $e): ?>
                <tr>
                  <td><strong>#<?= $e['id'] ?></strong></td>
                  <td style="font-size:.76rem;color:var(--muted)"><?= htmlspecialchars($e['numero_encomenda']) ?></td>
                  <td><?= htmlspecialchars($e['cliente'] ?? '—') ?></td>
                  <td><strong><?= number_format($e['total'],0,',','.') ?> MT</strong></td>
                  <td style="text-transform:capitalize"><?= htmlspecialchars($e['metodo_pagamento'] ?? '—') ?></td>
                  <td><span class="sb-badge s-<?= $e['estado'] ?>"><?= $e['estado'] ?></span></td>
                  <td style="color:var(--muted);font-size:.76rem"><?= date('d/m/Y', strtotime($e['data'])) ?></td>
                  <td>
                    <form method="POST" style="display:flex;gap:5px;align-items:center">
                      <input type="hidden" name="acao"   value="update_estado">
                      <input type="hidden" name="enc_id" value="<?= $e['id'] ?>">
                      <select name="estado" class="sel-estado">
                        <?php foreach ($estados_validos as $ev): ?>
                          <option value="<?= $ev ?>" <?= $e['estado'] === $ev ? 'selected' : '' ?>><?= $ev ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn-sm btn-info">✓</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>


    <!-- ============================================
         SECÇÃO: UTILIZADORES
         ============================================ -->
    <div class="sec" id="sec-utilizadores">
      <div class="tc">
        <div class="tc-head">
          <div class="tc-title">👥 Gestão de Utilizadores</div>
          <div class="tc-count">Total: <?= count($utilizadores) ?></div>
        </div>
        <table>
          <thead>
            <tr><th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Role</th><th>Estado</th><th>Registo</th><th>Último Login</th><th>Acções</th></tr>
          </thead>
          <tbody>
            <?php if (empty($utilizadores)): ?>
              <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:24px">Nenhum utilizador.</td></tr>
            <?php else: ?>
              <?php foreach ($utilizadores as $u): ?>
                <tr>
                  <td style="color:var(--muted)">#<?= $u['id'] ?></td>
                  <td><strong><?= htmlspecialchars($u['nome']) ?></strong></td>
                  <td style="color:var(--muted);font-size:.78rem"><?= htmlspecialchars($u['email']) ?></td>
                  <td style="color:var(--muted)"><?= htmlspecialchars($u['telefone'] ?? '—') ?></td>
                  <td>
                    <span class="role-badge role-<?= $u['role'] ?>">
                      <?= $u['role'] === 'admin' ? '🛡️ Admin' : '👤 Cliente' ?>
                    </span>
                  </td>
                  <td>
                    <span class="role-badge <?= $u['ativo'] ? 'ativo-on' : 'ativo-off' ?>">
                      <?= $u['ativo'] ? '✅ Activo' : '🚫 Inactivo' ?>
                    </span>
                  </td>
                  <td style="color:var(--muted);font-size:.76rem"><?= $u['data_registo'] ? date('d/m/Y', strtotime($u['data_registo'])) : '—' ?></td>
                  <td style="color:var(--muted);font-size:.76rem"><?= $u['ultimo_login'] ? date('d/m/Y H:i', strtotime($u['ultimo_login'])) : '—' ?></td>
                  <td>
                    <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                      <?php if ($u['role'] === 'cliente'): ?>
                        <form method="POST" style="display:inline">
                          <input type="hidden" name="acao"    value="promover_admin">
                          <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                          <button type="submit" class="btn-sm btn-info"
                                  onclick="return confirm('Promover a administrador?')">⬆️ Admin</button>
                        </form>
                      <?php else: ?>
                        <form method="POST" style="display:inline">
                          <input type="hidden" name="acao"    value="rebaixar_cliente">
                          <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                          <button type="submit" class="btn-sm btn-warn"
                                  onclick="return confirm('Rebaixar para cliente?')">⬇️ Cliente</button>
                        </form>
                      <?php endif; ?>
                      <form method="POST" style="display:inline">
                        <input type="hidden" name="acao"        value="toggle_ativo">
                        <input type="hidden" name="user_id"     value="<?= $u['id'] ?>">
                        <input type="hidden" name="ativo_atual"  value="<?= $u['ativo'] ?>">
                        <button type="submit" class="btn-sm <?= $u['ativo'] ? 'btn-warn' : 'btn-success' ?>">
                          <?= $u['ativo'] ? '🚫 Desactivar' : '✅ Activar' ?>
                        </button>
                      </form>
                      <?php if ($u['role'] === 'cliente'): ?>
                        <form method="POST" style="display:inline">
                          <input type="hidden" name="acao"    value="apagar_user">
                          <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                          <button type="submit" class="btn-sm btn-danger"
                                  onclick="return confirm('Apagar este utilizador permanentemente?')">🗑️</button>
                        </form>
                      <?php endif; ?>
                    <?php else: ?>
                      <span style="font-size:.73rem;color:var(--muted)">— Você —</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>


    <!-- ============================================
         SECÇÃO: STOCK & PRODUTOS
         ============================================ -->
    <div class="sec" id="sec-produtos">
      <div class="tc">
        <div class="tc-head">
          <div class="tc-title">⚠️ Produtos com Stock Baixo (&lt; 10 unidades)</div>
          <div class="tc-count"><?= count($produtos_stock) ?> produtos</div>
        </div>
        <table>
          <thead><tr><th>ID</th><th>Nome</th><th>Preço</th><th>Stock</th><th>Estado</th></tr></thead>
          <tbody>
            <?php if (empty($produtos_stock)): ?>
              <tr><td colspan="5" style="text-align:center;color:var(--success);padding:24px">✅ Todos os produtos têm stock suficiente.</td></tr>
            <?php else: ?>
              <?php foreach ($produtos_stock as $pr): ?>
                <tr>
                  <td style="color:var(--muted)">#<?= $pr['id'] ?></td>
                  <td><strong><?= htmlspecialchars($pr['nome']) ?></strong></td>
                  <td><?= number_format($pr['preco'],0,',','.') ?> MT</td>
                  <td>
                    <span class="<?= $pr['stock'] == 0 ? 'stock-zero' : ($pr['stock'] < 5 ? 'stock-low' : 'stock-ok') ?>">
                      <?= $pr['stock'] == 0 ? '⛔ Esgotado' : '⚠️ ' . $pr['stock'] . ' un.' ?>
                    </span>
                  </td>
                  <td>
                    <span class="role-badge <?= $pr['ativo'] ? 'ativo-on' : 'ativo-off' ?>">
                      <?= $pr['ativo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>


    <!-- ============================================
         SECÇÃO: GRÁFICOS & TENDÊNCIAS
         ============================================ -->
    <div class="sec" id="sec-graficos">

      <div class="cc" style="margin-bottom:22px">
        <div class="cc-title">📈 Tendência de Receita — Últimos 30 Dias</div>
        <div class="cc-sub">Receita diária em MT</div>
        <div class="cw-lg"><canvas id="c-v30d"></canvas></div>
      </div>

      <div class="charts-3">
        <div class="cc">
          <div class="cc-title">🍕 Estado das Encomendas</div>
          <div class="cc-sub">Distribuição por estado</div>
          <div class="cw-sm"><canvas id="c-estados2"></canvas></div>
        </div>
        <div class="cc">
          <div class="cc-title">💳 Métodos de Pagamento</div>
          <div class="cc-sub">M-Pesa · e-Mola · Visa</div>
          <div class="cw-sm"><canvas id="c-metodos"></canvas></div>
        </div>
        <div class="cc">
          <div class="cc-title">👥 Novos Utilizadores / Mês</div>
          <div class="cc-sub">Últimos 6 meses</div>
          <div class="cw-sm"><canvas id="c-users"></canvas></div>
        </div>
      </div>

      <div class="cc">
        <div class="cc-title">📊 Encomendas por Dia — Últimos 7 Dias</div>
        <div class="cc-sub">Número de encomendas diárias</div>
        <div class="cw"><canvas id="c-barras"></canvas></div>
      </div>

    </div><!-- /sec-graficos -->


    <!-- ============================================
         SECÇÃO: TOP PRODUTOS
         ============================================ -->
    <div class="sec" id="sec-top">
      <div class="tc">
        <div class="tc-head">
          <div class="tc-title">🏆 Top Produtos Mais Vendidos</div>
        </div>
        <div style="padding:14px 20px">
          <?php if (empty($top_produtos)): ?>
            <p style="text-align:center;color:var(--muted);padding:28px 0">Sem dados de vendas ainda.</p>
          <?php else: ?>
            <?php foreach ($top_produtos as $i => $tp): ?>
              <div class="tpi">
                <div class="tpi-rank <?= ['gold','silver','bronze'][$i] ?? '' ?>"><?= $i+1 ?></div>
                <div class="tpi-nome"><?= htmlspecialchars($tp['nome_produto']) ?></div>
                <div class="tpi-qtd"><?= $tp['total_vendido'] ?> vendidos</div>
                <div class="tpi-val"><?= number_format($tp['receita'],0,',','.') ?> MT</div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div><!-- /content -->
</div><!-- /main -->

<script>
// ── NAVEGAÇÃO ──────────────────────────────────────────
const titulos = {
  dashboard:'📊 Dashboard', encomendas:'📦 Encomendas',
  utilizadores:'👥 Utilizadores', produtos:'🏷️ Stock & Produtos',
  graficos:'📈 Gráficos & Tendências', top:'🏆 Top Produtos'
};
function show(id, btn) {
  document.querySelectorAll('.sec').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.sb-item').forEach(b => b.classList.remove('active'));
  document.getElementById('sec-' + id).classList.add('active');
  btn.classList.add('active');
  document.getElementById('tbar-title').textContent = titulos[id] || '';
}

// ── CHART.JS CONFIG ─────────────────────────────────────
Chart.defaults.font.family = "'DM Sans', sans-serif";
Chart.defaults.color       = '#6b7a9e';

const d7  = <?= $js['dias7'] ?>;
const r7  = <?= $js['rec7'] ?>;
const q7  = <?= $js['qtd7'] ?>;
const d30 = <?= $js['dias30'] ?>;
const r30 = <?= $js['rec30'] ?>;
const eL  = <?= $js['est_labels'] ?>;
const eV  = <?= $js['est_vals'] ?>;
const mL  = <?= $js['met_labels'] ?>;
const mV  = <?= $js['met_vals'] ?>;
const uM  = <?= $js['usr_meses'] ?>;
const uQ  = <?= $js['usr_qtds'] ?>;

// Fallback demo se BD vazia
const fd7  = d7.length  ? d7  : ['Seg','Ter','Qua','Qui','Sex','Sáb','Dom'];
const fr7  = r7.length  ? r7  : [12000,18500,9800,24000,31500,28000,15000];
const fq7  = q7.length  ? q7  : [3,7,4,9,12,10,6];
const fd30 = d30.length ? d30 : Array.from({length:30},(_,i)=>`Dia ${i+1}`);
const fr30 = r30.length ? r30 : Array.from({length:30},()=>Math.floor(Math.random()*30000+5000));
const feL  = eL.length  ? eL  : ['pendente','pago','entregue','cancelado'];
const feV  = eV.length  ? eV  : [8,15,42,3];
const fmL  = mL.length  ? mL  : ['mpesa','emola','visa'];
const fmV  = mV.length  ? mV  : [45,32,10];
const fuM  = uM.length  ? uM  : ['Jan','Fev','Mar','Abr','Mai','Jun'];
const fuQ  = uQ.length  ? uQ  : [12,18,9,24,31,27];

const estadoCores = {
  pendente:'#f59e0b', pago:'#3b82f6', em_processamento:'#8b5cf6',
  enviado:'#06b6d4', entregue:'#10b981', cancelado:'#ef4444', reembolsado:'#ec4899'
};

// 1 — Linha vendas 7d
new Chart(document.getElementById('c-v7d'), {
  type:'line',
  data:{
    labels: fd7,
    datasets:[
      { label:'Receita (MT)', data:fr7, borderColor:'#2563eb',
        backgroundColor:'rgba(37,99,235,.08)', fill:true, tension:.4,
        borderWidth:2.5, pointRadius:4, yAxisID:'y' },
      { label:'Encomendas', data:fq7, borderColor:'#10b981',
        backgroundColor:'transparent', fill:false, tension:.4,
        borderWidth:2, pointRadius:4, yAxisID:'y1' }
    ]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'top', labels:{ padding:14, font:{size:11} } } },
    scales:{
      y:  { position:'left',  grid:{ color:'rgba(0,0,0,.04)' } },
      y1: { position:'right', grid:{ drawOnChartArea:false } }
    }
  }
});

// 2 — Pizza estados (dashboard)
new Chart(document.getElementById('c-estados'), {
  type:'doughnut',
  data:{
    labels: feL,
    datasets:[{ data:feV, backgroundColor:feL.map(s=>estadoCores[s]||'#2563eb'), borderWidth:2, borderColor:'#fff' }]
  },
  options:{ responsive:true, maintainAspectRatio:false, cutout:'65%',
    plugins:{ legend:{ position:'bottom', labels:{ padding:10, font:{size:10} } } } }
});

// 3 — Linha 30 dias
new Chart(document.getElementById('c-v30d'), {
  type:'line',
  data:{
    labels: fd30,
    datasets:[{ label:'Receita (MT)', data:fr30, borderColor:'#2563eb',
      backgroundColor:'rgba(37,99,235,.06)', fill:true, tension:.4,
      borderWidth:2, pointRadius:2 }]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ display:false } },
    scales:{ x:{ ticks:{ maxTicksLimit:10 } }, y:{ grid:{ color:'rgba(0,0,0,.04)' } } }
  }
});

// 4 — Pizza estados (gráficos)
new Chart(document.getElementById('c-estados2'), {
  type:'pie',
  data:{
    labels: feL,
    datasets:[{ data:feV, backgroundColor:feL.map(s=>estadoCores[s]||'#2563eb'), borderWidth:2, borderColor:'#fff' }]
  },
  options:{ responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'bottom', labels:{ padding:8, font:{size:10} } } } }
});

// 5 — Pizza métodos pagamento
new Chart(document.getElementById('c-metodos'), {
  type:'doughnut',
  data:{
    labels: fmL,
    datasets:[{ data:fmV, backgroundColor:['#10b981','#f59e0b','#3b82f6'], borderWidth:2, borderColor:'#fff' }]
  },
  options:{ responsive:true, maintainAspectRatio:false, cutout:'60%',
    plugins:{ legend:{ position:'bottom', labels:{ padding:8, font:{size:10} } } } }
});

// 6 — Barras utilizadores/mês
new Chart(document.getElementById('c-users'), {
  type:'bar',
  data:{
    labels: fuM,
    datasets:[{ label:'Novos Utilizadores', data:fuQ,
      backgroundColor:'rgba(37,99,235,.7)', borderRadius:6, borderSkipped:false }]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ display:false } },
    scales:{ y:{ beginAtZero:true, grid:{ color:'rgba(0,0,0,.04)' } }, x:{ grid:{ display:false } } }
  }
});

// 7 — Barras encomendas 7d
new Chart(document.getElementById('c-barras'), {
  type:'bar',
  data:{
    labels: fd7,
    datasets:[{ label:'Encomendas', data:fq7,
      backgroundColor:'#2563eb', borderRadius:8, borderSkipped:false }]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ display:false } },
    scales:{ y:{ beginAtZero:true, grid:{ color:'rgba(0,0,0,.04)' } }, x:{ grid:{ display:false } } }
  }
});
</script>
</body>
</html>