<?php $pg = basename($_SERVER['PHP_SELF']); $at = fn($a) => $pg === $a ? ' class="ativo"' : ''; ?>
<!DOCTYPE html>
<html lang="pt-br"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'Site') ?> - Apple Inc.</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<header class="topo">
  <a class="logo" href="index.php">Apple</a>
  <nav>
    <a href="index.php"<?= $at('index.php') ?>>Home</a>
    <a href="produtos.php"<?= $at('produtos.php') ?>>Produtos</a>
    <a href="sobre.php"<?= $at('sobre.php') ?>>Sobre a empresa</a>
    <a href="contato.php"<?= $at('contato.php') ?>>Fale conosco</a>
  </nav>
  <div class="conta">
    <?php if (logado()): ?><span>Olá, <?= e(explode(' ', $_SESSION['cliente']['nome'])[0]) ?></span><a href="logout.php">Sair</a>
    <?php else: ?><a href="login.php"<?= $at('login.php') ?>>Login</a><?php endif; ?>
    <a class="carrinho" href="confirmar.php">Carrinho (<?= qtdCarrinho() ?>)</a>
  </div>
</header>
<main>
<?php flash(); ?>
