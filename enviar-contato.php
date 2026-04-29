<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html#contato');
    exit;
}

$destinatario = 'swcgesso@gmail.com';
$assuntoPadrao = 'Novo contato - Site SWC Gesso';

// Honeypot simples contra bots.
if (!empty($_POST['empresa'] ?? '')) {
    header('Location: obrigado.html');
    exit;
}

$nome = trim((string)($_POST['nome'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$whatsapp = trim((string)($_POST['whatsapp'] ?? ''));
$assunto = trim((string)($_POST['assunto'] ?? ''));
$mensagem = trim((string)($_POST['mensagem'] ?? ''));

if ($nome === '' || $email === '' || $whatsapp === '' || $assunto === '' || $mensagem === '') {
    header('Location: erro-envio.html');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: erro-envio.html');
    exit;
}

$nomeSeguro = htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$emailSeguro = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$whatsappSeguro = htmlspecialchars($whatsapp, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$assuntoSeguro = htmlspecialchars($assunto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$mensagemSegura = nl2br(htmlspecialchars($mensagem, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));

$assuntoEmail = $assuntoPadrao . ' | ' . $assuntoSeguro;

$corpoHtml = <<<HTML
<html>
<body style="font-family: Arial, sans-serif; color: #0f2a2a;">
  <h2>Novo contato recebido pelo site SWC Gesso</h2>
  <p><strong>Nome:</strong> {$nomeSeguro}</p>
  <p><strong>E-mail:</strong> {$emailSeguro}</p>
  <p><strong>WhatsApp:</strong> {$whatsappSeguro}</p>
  <p><strong>Assunto:</strong> {$assuntoSeguro}</p>
  <p><strong>Mensagem:</strong><br>{$mensagemSegura}</p>
</body>
</html>
HTML;

$headers = [
    'MIME-Version: 1.0',
    'Content-type: text/html; charset=UTF-8',
    'From: SWC Gesso <no-reply@swcgesso.com.br>',
    'Reply-To: ' . $email,
];

$enviado = mail($destinatario, $assuntoEmail, $corpoHtml, implode("\r\n", $headers));

if ($enviado) {
    header('Location: obrigado.html');
    exit;
}

header('Location: erro-envio.html');
exit;
?>
