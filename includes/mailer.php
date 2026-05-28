<?php
/**
 * Configuração central do PHPMailer — ShopMoz
 * Ficheiro: /shopmoz/includes/mailer.php
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/phpmailer/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../vendor/phpmailer/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/PHPMailer-master/src/SMTP.php';

function criarMailer(): PHPMailer {
    $mail = new PHPMailer(true);

    // ── Configuração SMTP ─────────────────────────────
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'shopmoz2026@gmail.com';
    $mail->Password   = 'jali glul zxru cyfs';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    // ── Correcção SSL (certificado local XAMPP) ───────
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ]
    ];

    // ── Remetente padrão ──────────────────────────────
    $mail->setFrom('shopmoz2026@gmail.com', 'ShopMoz');
    $mail->isHTML(true);

    return $mail;
}


// ════════════════════════════════════════════════════
// 1 — EMAIL DE VERIFICAÇÃO DE CONTA (novo registo)
// ════════════════════════════════════════════════════
function enviarEmailVerificacao(string $destinatario, string $nome, string $token): bool {
    try {
        $mail = criarMailer();
        $link = "http://localhost/shopmoz/pages/verificar_email.php?token=" . urlencode($token);
        $mail->addAddress($destinatario, $nome);
        $mail->Subject = '✅ ShopMoz — Verifique o seu email';
        $mail->Body    = emailTemplateVerificacao($nome, $link);
        $mail->AltBody = "Olá $nome,\n\nClique neste link para verificar o seu email:\n$link\n\nO link é válido por 24 horas.";
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('[ShopMoz] Erro email verificação: ' . $e->getMessage());
        return false;
    }
}


// ════════════════════════════════════════════════════
// 2 — EMAIL DE CONFIRMAÇÃO DE REGISTO
// ════════════════════════════════════════════════════
function enviarEmailRegisto(string $destinatario, string $nome): bool {
    try {
        $mail = criarMailer();
        $mail->addAddress($destinatario, $nome);
        $mail->Subject = '✅ Bem-vindo à ShopMoz — Conta criada com sucesso!';
        $mail->Body    = emailTemplateRegisto($nome);
        $mail->AltBody = "Olá $nome,\n\nA sua conta foi criada com sucesso na ShopMoz!\n\nObrigado por se registar.";
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('[ShopMoz] Erro email registo: ' . $e->getMessage());
        return false;
    }
}


// ════════════════════════════════════════════════════
// 3 — EMAIL DE RECUPERAÇÃO DE SENHA
// ════════════════════════════════════════════════════
function enviarEmailRecuperacaoSenha(string $destinatario, string $nome, string $token): bool {
    try {
        $mail = criarMailer();
        $link = "http://localhost/shopmoz/pages/reset_senha.php?token=" . urlencode($token);
        $mail->addAddress($destinatario, $nome);
        $mail->Subject = '🔑 ShopMoz — Recuperação de Senha';
        $mail->Body    = emailTemplateRecuperacao($nome, $link);
        $mail->AltBody = "Olá $nome,\n\nClique neste link para recuperar a sua senha:\n$link\n\nO link expira em 1 hora.";
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('[ShopMoz] Erro email recuperação: ' . $e->getMessage());
        return false;
    }
}


// ════════════════════════════════════════════════════
// 4 — EMAIL DE CONFIRMAÇÃO DE ENCOMENDA (com recibo)
// ════════════════════════════════════════════════════
function enviarEmailEncomenda(string $destinatario, string $nome, array $encomenda, array $itens): bool {
    try {
        $mail = criarMailer();
        $mail->addAddress($destinatario, $nome);
        $mail->Subject = '📦 ShopMoz — Confirmação da Encomenda #' . $encomenda['numero_encomenda'];
        $mail->Body    = emailTemplateEncomenda($nome, $encomenda, $itens);
        $mail->AltBody = "Olá $nome,\n\nA sua encomenda #{$encomenda['numero_encomenda']} foi recebida!\nTotal: {$encomenda['total']} MT\n\nObrigado pela compra!";
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('[ShopMoz] Erro email encomenda: ' . $e->getMessage());
        return false;
    }
}


// ════════════════════════════════════════════════════
// 5 — EMAIL DE FORMULÁRIO DE CONTACTO
// ════════════════════════════════════════════════════
function enviarEmailContacto(string $nome, string $email, string $assunto, string $mensagem): bool {
    try {
        $mail = criarMailer();
        $mail->addAddress('shopmoz2026@gmail.com', 'ShopMoz Admin');
        $mail->addReplyTo($email, $nome);
        $mail->Subject = '📬 Contacto ShopMoz — ' . $assunto;
        $mail->Body    = emailTemplateContacto($nome, $email, $assunto, $mensagem);
        $mail->AltBody = "Nova mensagem de: $nome ($email)\n\nAssunto: $assunto\n\nMensagem:\n$mensagem";
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('[ShopMoz] Erro email contacto: ' . $e->getMessage());
        return false;
    }
}


// ════════════════════════════════════════════════════
// TEMPLATES HTML DOS EMAILS
// ════════════════════════════════════════════════════

function emailBase(string $conteudo): string {
    return '
    <!DOCTYPE html>
    <html lang="pt">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width,initial-scale=1.0">
      <style>
        body { margin:0; padding:0; background:#f4f6fb; font-family:"Segoe UI",Arial,sans-serif; }
        .wrap { max-width:600px; margin:32px auto; background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,.08); }
        .header { background:#0d1b3e; padding:28px 32px; text-align:center; }
        .header h1 { margin:0; color:#fff; font-size:1.6rem; letter-spacing:-.02em; }
        .header h1 span { color:#4d7fff; }
        .body { padding:32px; color:#0d1b3e; line-height:1.6; }
        .body h2 { margin-top:0; font-size:1.15rem; }
        .btn { display:inline-block; margin:20px 0; padding:13px 28px; background:#2563eb; color:#fff !important; border-radius:8px; text-decoration:none; font-weight:700; font-size:.95rem; }
        .footer { background:#f4f6fb; padding:18px 32px; text-align:center; font-size:.78rem; color:#6b7a9e; border-top:1px solid #e2e8f5; }
        table.recibo { width:100%; border-collapse:collapse; margin:18px 0; }
        table.recibo th { background:#f4f6fb; padding:9px 12px; text-align:left; font-size:.78rem; color:#6b7a9e; text-transform:uppercase; }
        table.recibo td { padding:10px 12px; border-bottom:1px solid #e2e8f5; font-size:.88rem; }
        table.recibo tr:last-child td { border-bottom:none; }
        .total-row td { font-weight:700; font-size:1rem; color:#0d1b3e; background:#f0f5ff; }
        .badge { display:inline-block; padding:4px 12px; border-radius:20px; font-size:.78rem; font-weight:700; background:#d1fae5; color:#065f46; }
        .alerta { background:#fef3c7; border-left:4px solid #f59e0b; padding:12px 16px; border-radius:6px; margin:16px 0; font-size:.88rem; }
      </style>
    </head>
    <body>
      <div class="wrap">
        <div class="header"><h1>Shop<span>Moz</span></h1></div>
        <div class="body">' . $conteudo . '</div>
        <div class="footer">
          © ' . date('Y') . ' ShopMoz · Moçambique<br>
          Este email foi enviado automaticamente, por favor não responda directamente.
        </div>
      </div>
    </body>
    </html>';
}

// ── Template: Verificação de Email ────────────────
function emailTemplateVerificacao(string $nome, string $link): string {
    $conteudo = "
        <h2>👋 Olá, " . htmlspecialchars($nome) . "!</h2>
        <p>Obrigado por se registar na <strong>ShopMoz</strong>!</p>
        <p>Para activar a sua conta e começar a fazer compras, clique no botão abaixo:</p>
        <p style='text-align:center'>
            <a href='" . htmlspecialchars($link) . "' class='btn'>✅ Verificar Email</a>
        </p>
        <div class='alerta'>
            ⚠️ Este link é válido por <strong>24 horas</strong>. Se não criou esta conta, ignore este email.
        </div>
        <p style='color:#6b7a9e;font-size:.82rem'>Se o botão não funcionar, copie este link:<br>
        <a href='" . htmlspecialchars($link) . "' style='color:#2563eb;word-break:break-all'>" . htmlspecialchars($link) . "</a></p>
    ";
    return emailBase($conteudo);
}

// ── Template: Registo ──────────────────────────────
function emailTemplateRegisto(string $nome): string {
    $conteudo = "
        <h2>👋 Bem-vindo(a), " . htmlspecialchars($nome) . "!</h2>
        <p>A sua conta na <strong>ShopMoz</strong> foi criada com sucesso.</p>
        <ul>
            <li>🛍️ Fazer compras online</li>
            <li>📦 Acompanhar as suas encomendas</li>
            <li>❤️ Guardar os seus produtos favoritos</li>
        </ul>
        <p style='text-align:center'>
            <a href='http://localhost/shopmoz/index.php' class='btn'>Começar a Comprar</a>
        </p>
        <p style='color:#6b7a9e;font-size:.85rem'>Se não criou esta conta, ignore este email.</p>
    ";
    return emailBase($conteudo);
}

// ── Template: Recuperação de Senha ────────────────
function emailTemplateRecuperacao(string $nome, string $link): string {
    $conteudo = "
        <h2>🔑 Recuperação de Senha</h2>
        <p>Olá, <strong>" . htmlspecialchars($nome) . "</strong>!</p>
        <p>Recebemos um pedido para redefinir a senha da sua conta ShopMoz.</p>
        <p style='text-align:center'>
            <a href='" . htmlspecialchars($link) . "' class='btn'>Redefinir Senha</a>
        </p>
        <div class='alerta'>
            ⚠️ Este link expira em <strong>1 hora</strong>. Se não pediu a recuperação, ignore este email.
        </div>
        <p style='color:#6b7a9e;font-size:.82rem'>Se o botão não funcionar, copie este link:<br>
        <a href='" . htmlspecialchars($link) . "' style='color:#2563eb'>" . htmlspecialchars($link) . "</a></p>
    ";
    return emailBase($conteudo);
}

// ── Template: Encomenda ───────────────────────────
function emailTemplateEncomenda(string $nome, array $enc, array $itens): string {
    $linhas = '';
    foreach ($itens as $item) {
        $linhas .= "
            <tr>
                <td>" . htmlspecialchars($item['nome_produto']) . "</td>
                <td style='text-align:center'>" . $item['quantidade'] . "</td>
                <td style='text-align:right'>" . number_format($item['subtotal'], 0, ',', '.') . " MT</td>
            </tr>";
    }
    $conteudo = "
        <h2>📦 Encomenda Confirmada!</h2>
        <p>Olá, <strong>" . htmlspecialchars($nome) . "</strong>!</p>
        <p>A sua encomenda foi recebida. Abaixo está o seu recibo electrónico.</p>
        <p>
            <strong>Nº Encomenda:</strong> " . htmlspecialchars($enc['numero_encomenda']) . "<br>
            <strong>Data:</strong> " . date('d/m/Y H:i', strtotime($enc['data'])) . "<br>
            <strong>Estado:</strong> <span class='badge'>" . htmlspecialchars($enc['estado']) . "</span><br>
            <strong>Pagamento:</strong> " . htmlspecialchars($enc['metodo_pagamento']) . "
        </p>
        <table class='recibo'>
            <thead><tr><th>Produto</th><th style='text-align:center'>Qtd</th><th style='text-align:right'>Subtotal</th></tr></thead>
            <tbody>
                $linhas
                <tr class='total-row'>
                    <td colspan='2'><strong>TOTAL</strong></td>
                    <td style='text-align:right'><strong>" . number_format($enc['total'], 0, ',', '.') . " MT</strong></td>
                </tr>
            </tbody>
        </table>
        <p style='text-align:center'>
            <a href='http://localhost/shopmoz/pages/encomendas.php' class='btn'>Ver Encomenda</a>
        </p>
        <p style='color:#6b7a9e;font-size:.85rem'>Obrigado pela sua preferência!</p>
    ";
    return emailBase($conteudo);
}

// ── Template: Contacto ────────────────────────────
function emailTemplateContacto(string $nome, string $email, string $assunto, string $mensagem): string {
    $conteudo = "
        <h2>📬 Nova Mensagem de Contacto</h2>
        <table style='width:100%;border-collapse:collapse;margin-bottom:16px'>
            <tr><td style='padding:8px 0;color:#6b7a9e;width:110px'><strong>Nome:</strong></td><td>" . htmlspecialchars($nome) . "</td></tr>
            <tr><td style='padding:8px 0;color:#6b7a9e'><strong>Email:</strong></td><td><a href='mailto:" . htmlspecialchars($email) . "' style='color:#2563eb'>" . htmlspecialchars($email) . "</a></td></tr>
            <tr><td style='padding:8px 0;color:#6b7a9e'><strong>Assunto:</strong></td><td>" . htmlspecialchars($assunto) . "</td></tr>
        </table>
        <p><strong>Mensagem:</strong></p>
        <div style='background:#f4f6fb;padding:16px;border-radius:8px;border-left:4px solid #2563eb;font-size:.92rem;line-height:1.7'>
            " . nl2br(htmlspecialchars($mensagem)) . "
        </div>
        <p style='margin-top:20px;color:#6b7a9e;font-size:.82rem'>Recebido em: " . date('d/m/Y H:i') . "</p>
    ";
    return emailBase($conteudo);
}