<?php
require 'config.php'; $titulo = 'Login'; $erros = [];
function entrar($u) { session_regenerate_id(true); $_SESSION['cliente'] = ['id' => $u['id_cliente'], 'nome' => $u['nome']]; header('Location: ' . (qtdCarrinho() ? 'confirmar.php' : 'index.php')); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? ''); $senha = $_POST['senha'] ?? '';
    if (($_POST['acao'] ?? '') === 'login') {
        $st = $pdo->prepare('SELECT * FROM cliente WHERE email = ?'); $st->execute([$email]); $u = $st->fetch();
        if ($u && password_verify($senha, $u['senha'])) entrar($u);
        $erros['login'] = 'E-mail ou senha incorretos.';
    } else {
        $nome = trim($_POST['nome'] ?? '');
        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $erros['cad'] = 'Informe nome e um e-mail válido.';
        elseif (strlen($senha) < 6) $erros['cad'] = 'A senha deve ter pelo menos 6 caracteres.';
        elseif ($senha !== ($_POST['senha2'] ?? '')) $erros['cad'] = 'As senhas não conferem.';
        else {
            $st = $pdo->prepare('SELECT 1 FROM cliente WHERE email = ?'); $st->execute([$email]);
            if ($st->fetchColumn()) $erros['cad'] = 'Este e-mail já está cadastrado.';
            else {
                $pdo->prepare('INSERT INTO cliente (nome, email, senha, data_cadastro) VALUES (?, ?, ?, NOW())')->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
                entrar(['id_cliente' => $pdo->lastInsertId(), 'nome' => $nome]);
            }
        }
    }
}
include 'includes/header.php'; ?>
<section class="container"><h1>Acesse sua conta</h1>
<div class="duas-col">
  <form method="post" class="form"><h2>Entrar</h2><input type="hidden" name="acao" value="login">
    <?php if (isset($erros['login'])) echo '<p class="erro">' . e($erros['login']) . '</p>'; ?>
    <label>E-mail<input type="email" name="email" required></label>
    <label>Senha<input type="password" name="senha" required></label>
    <button class="btn">Entrar</button></form>
  <form method="post" class="form"><h2>Criar conta</h2><input type="hidden" name="acao" value="cadastro">
    <?php if (isset($erros['cad'])) echo '<p class="erro">' . e($erros['cad']) . '</p>'; ?>
    <label>Nome completo<input name="nome" required></label>
    <label>E-mail<input type="email" name="email" required></label>
    <label>Senha<input type="password" name="senha" required minlength="6"></label>
    <label>Confirmar senha<input type="password" name="senha2" required></label>
    <button class="btn">Cadastrar</button></form>
</div></section>
<?php include 'includes/footer.php'; ?>
