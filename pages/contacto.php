<?php
/**
 * Formulário de Contacto — ShopMoz
 * Ficheiro: /shopmoz/pages/contacto.php
 */

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../includes/mailer.php';

$msg_ok  = '';
$msg_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim(htmlspecialchars($_POST['nome']     ?? ''));
    $email    = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $assunto  = trim(htmlspecialchars($_POST['assunto']  ?? ''));
    $mensagem = trim(htmlspecialchars($_POST['mensagem'] ?? ''));

    if (empty($nome) || empty($email) || empty($assunto) || empty($mensagem)) {
        $msg_err = 'Por favor preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg_err = 'Email inválido.';
    } elseif (strlen($mensagem) < 10) {
        $msg_err = 'A mensagem deve ter pelo menos 10 caracteres.';
    } else {
        $enviado = enviarEmailContacto($nome, $email, $assunto, $mensagem);
        if ($enviado) {
            $msg_ok = 'Mensagem enviada com sucesso! Responderemos em breve.';
        } else {
            // Erro guardado apenas no log do servidor — nunca exposto ao utilizador
            $msg_err = 'Erro ao enviar a mensagem. Tente novamente mais tarde.';
        }
    }
}

$page_title = 'Contacto — ShopMoz';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
  .contacto-section {
    padding: 48px 16px;
    background: #f4f6fb;
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .contacto-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(37,99,235,.08);
    padding: 36px 32px;
    width: 100%;
    max-width: 540px;
    border-top: 4px solid #0d1b3e;
  }
  .contacto-card h2 {
    font-size: 1.3rem;
    color: #0d1b3e;
    margin-bottom: 4px;
  }
  .contacto-card .sub {
    color: #6b7a9e;
    font-size: .88rem;
    margin-bottom: 24px;
  }
  .contacto-card input,
  .contacto-card textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid #dbeafe;
    border-radius: 9px;
    font-family: inherit;
    font-size: .9rem;
    color: #0d1b3e;
    margin-bottom: 12px;
    outline: none;
    transition: border .15s;
    box-sizing: border-box;
  }
  .contacto-card input:focus,
  .contacto-card textarea:focus {
    border-color: #0d1b3e;
    box-shadow: 0 0 0 3px rgba(37,99,235,.08);
  }
  .contacto-card textarea { resize: vertical; min-height: 120px; }
  .btn-contacto {
    width: 100%;
    padding: 13px;
    background: #0d1b3e;
    color: #fff;
    border: none;
    border-radius: 9px;
    font-size: .95rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: background .15s;
    margin-top: 4px;
  }
  .btn-contacto:hover { background: #0d1b3e; }
  .alert-ok {
    background: #dbeafe;
    color: #0d1b3e;
    border: 1px solid #bfdbfe;
    border-radius: 9px;
    padding: 11px 16px;
    font-size: .86rem;
    font-weight: 600;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .alert-erro {
    background: #dbeafe;
    color:#0d1b3e;
    border: 1px solid #0d1b3e;
    border-radius: 9px;
    padding: 11px 16px;
    font-size: .86rem;
    font-weight: 600;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .modal-switch {
    text-align: center;
    font-size: .82rem;
    color: #6b7a9e;
    margin-top: 16px;
  }
  .modal-switch a { color: #0d1b3e; text-decoration: none; font-weight: 600; }
</style>

<div class="contacto-section">
  <div class="contacto-card">
    <h2>📬 Fale Connosco</h2>
    <p class="sub">Envie-nos uma mensagem e responderemos brevemente.</p>

    <?php if ($msg_ok): ?>
      <div class="alert-ok">✅ <?= htmlspecialchars($msg_ok) ?></div>
    <?php endif; ?>

    <?php if ($msg_err): ?>
      <div class="alert-erro">ℹ️ <?= htmlspecialchars($msg_err) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <input type="text"  name="nome"     placeholder="O seu nome"    required value="<?= htmlspecialchars($_POST['nome']    ?? '') ?>">
      <input type="email" name="email"    placeholder="O seu email"   required value="<?= htmlspecialchars($_POST['email']   ?? '') ?>">
      <input type="text"  name="assunto"  placeholder="Assunto"       required value="<?= htmlspecialchars($_POST['assunto'] ?? '') ?>">
      <textarea name="mensagem" placeholder="A sua mensagem..." required><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>
      <button type="submit" class="btn-contacto">Enviar Mensagem</button>
    </form>

    <p class="modal-switch">
      Prefere ligar? <a href="tel:+258870000000">+258 87 000 0000</a>
    </p>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>