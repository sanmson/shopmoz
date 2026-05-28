<?php
/**
 * Manipulador de acções do carrinho (add / update / remove / clear)
 * Chamado via fetch (AJAX) ou POST de formulário
 */

ob_start();
error_reporting(0);
ini_set('display_errors', 0);

// Inicia sessão apenas se não estiver já iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action  = trim($_POST['action'] ?? $_GET['action'] ?? '');
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// ── Função auxiliar para resposta JSON limpa ──────────
function responderJSON(array $data): void {
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Função auxiliar: conta itens no carrinho ──────────
function contarCarrinho(): int {
    return (int) array_sum(array_column($_SESSION['cart'], 'qty'));
}

// ── Validação: se não for AJAX e não tiver action, redireciona ──
if (!$is_ajax && !$action) {
    header('Location: /shopmoz/pages/carrinho.php');
    exit;
}

// ── Se for AJAX mas sem action, responde erro ──────────
if ($is_ajax && !$action) {
    responderJSON(['success' => false, 'msg' => 'Acção não especificada.']);
}

switch ($action) {

    // ═══════════════════════════════════════════════════
    //  ADICIONAR AO CARRINHO
    // ═══════════════════════════════════════════════════
    case 'add':
        $id    = trim($_POST['id']   ?? '');
        $nome  = trim($_POST['nome'] ?? '');
        $preco = (float)($_POST['preco'] ?? 0);

        // Validação
        if (empty($id) || empty($nome)) {
            if ($is_ajax) {
                responderJSON([
                    'success'    => false,
                    'msg'        => 'Dados inválidos — id ou nome em falta.',
                    'cart_count' => contarCarrinho()
                ]);
            }
            break;
        }

        if ($preco < 0) $preco = 0;

        // Adiciona ou incrementa
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = [
                'nome'  => $nome,
                'preco' => $preco,
                'qty'   => 1
            ];
        }

        if ($is_ajax) {
            responderJSON([
                'success'    => true,
                'msg'        => htmlspecialchars($nome) . ' adicionado ao carrinho!',
                'cart_count' => contarCarrinho(),
                'cart_id'    => $id  // útil para debug
            ]);
        }
        break;

    // ═══════════════════════════════════════════════════
    //  ACTUALIZAR QUANTIDADE
    // ═══════════════════════════════════════════════════
    case 'update':
        $key = trim($_POST['key'] ?? '');
        $qty = (int)($_POST['qty'] ?? 1);

        if (empty($key)) {
            if ($is_ajax) {
                responderJSON(['success' => false, 'msg' => 'Chave inválida.', 'cart_count' => contarCarrinho()]);
            }
            break;
        }

        if (isset($_SESSION['cart'][$key])) {
            if ($qty > 0) {
                $_SESSION['cart'][$key]['qty'] = min($qty, 99); // máx 99
            } else {
                unset($_SESSION['cart'][$key]); // qty 0 = remover
            }
        }

        if ($is_ajax) {
            responderJSON([
                'success'    => true,
                'cart_count' => contarCarrinho()
            ]);
        }
        break;

    // ═══════════════════════════════════════════════════
    //  REMOVER ITEM
    // ═══════════════════════════════════════════════════
    case 'remove':
        $key = trim($_POST['key'] ?? '');

        if (empty($key)) {
            if ($is_ajax) {
                responderJSON(['success' => false, 'msg' => 'Chave inválida.', 'cart_count' => contarCarrinho()]);
            }
            break;
        }

        unset($_SESSION['cart'][$key]);

        if ($is_ajax) {
            responderJSON([
                'success'    => true,
                'msg'        => 'Produto removido.',
                'cart_count' => contarCarrinho()
            ]);
        }
        break;

    // ═══════════════════════════════════════════════════
    //  LIMPAR CARRINHO
    // ═══════════════════════════════════════════════════
    case 'clear':
        $_SESSION['cart'] = [];

        if ($is_ajax) {
            responderJSON([
                'success'    => true,
                'msg'        => 'Carrinho limpo.',
                'cart_count' => 0
            ]);
        }
        break;

    // ═══════════════════════════════════════════════════
    //  ACÇÃO DESCONHECIDA
    // ═══════════════════════════════════════════════════
    default:
        if ($is_ajax) {
            responderJSON([
                'success' => false,
                'msg'     => 'Acção desconhecida: ' . htmlspecialchars($action),
                'cart_count' => contarCarrinho()
            ]);
        }
        break;
}

// ── Formulários normais (não AJAX) → redireciona ──────
if (!$is_ajax) {
    ob_end_clean();
    header('Location: /shopmoz/pages/carrinho.php');
    exit;
}