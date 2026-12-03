<?php
require 'config.php'; $titulo = 'Produtos';
$cats = ['iPhone', 'MacBook', 'iPad', 'Apple Watch'];
$cat = $_GET['cat'] ?? '';
if (in_array($cat, $cats, true)) { $st = $pdo->prepare('SELECT * FROM produto WHERE categoria = ? ORDER BY nome'); $st->execute([$cat]); }
else { $cat = ''; $st = $pdo->query('SELECT * FROM produto ORDER BY categoria, nome'); }
$produtos = $st->fetchAll();
include 'includes/header.php'; ?>
<section class="container"><h1>Produtos</h1>
  <div class="chips"><a href="produtos.php"<?= $cat === '' ? ' class="on"' : '' ?>>Todos</a>
    <?php foreach ($cats as $c): ?><a href="produtos.php?cat=<?= urlencode($c) ?>"<?= $cat === $c ? ' class="on"' : '' ?>><?= e($c) ?></a><?php endforeach; ?></div>
  <div class="grid"><?php foreach ($produtos as $p) echo card($p); ?></div>
  <?php if (!$produtos): ?><p>Nenhum produto encontrado.</p><?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
