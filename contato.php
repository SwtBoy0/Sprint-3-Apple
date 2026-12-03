<?php
require 'config.php'; exigeLogin(); $titulo = 'Fale conosco';
$assuntos = ['Dúvida sobre produto', 'Pedido', 'Suporte', 'Sugestão', 'Outro']; $erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assunto = $_POST['assunto'] ?? ''; $msg = trim($_POST['mensagem'] ?? '');
    if (!in_array($assunto, $assuntos, true) || $msg === '') $erro = 'Escolha o assunto e escreva a mensagem.';
    else {
        $pdo->prepare('INSERT INTO contato (id_cliente, assunto, mensagem, data_envio) VALUES (?, ?, ?, NOW())')->execute([$_SESSION['cliente']['id'], $assunto, $msg]);
        $_SESSION['msg'] = 'Mensagem enviada! Responderemos em breve.'; header('Location: contato.php'); exit;
    }
}
include 'includes/header.php'; ?>
<section class="container estreito"><h1>Fale conosco</h1><p>Conte sua dúvida ou solicitação. Seus dados de contato já estão no seu cadastro.</p>
  <?php if ($erro) echo '<p class="erro">' . e($erro) . '</p>'; ?>
  <form method="post" class="form">
    <label>Assunto<select name="assunto" required><option value="">Selecione</option><?php foreach ($assuntos as $a) echo '<option>' . e($a) . '</option>'; ?></select></label>
    <label>Mensagem<textarea name="mensagem" rows="6" required></textarea></label>
    <button class="btn">Enviar mensagem</button>
  </form></section>
<?php include 'includes/footer.php'; ?>
