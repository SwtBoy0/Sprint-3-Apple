<?php
require 'config.php'; $titulo = 'Home';
$destaques = $pdo->query('SELECT * FROM produto WHERE disponibilidade = 1 ORDER BY id_produto DESC LIMIT 4')->fetchAll();
include 'includes/header.php'; ?>
<section class="hero"><h1>Bem-vindo à Apple</h1><p>Conheça iPhone, MacBook, iPad e Apple Watch.</p><a class="btn" href="produtos.php">Ver produtos</a></section>
<section class="container"><h2>Principais produtos</h2>
  <div class="grid"><?php foreach ($destaques as $p) echo card($p, false); ?></div>
  <?php if (!$destaques): ?><p>Nenhum produto cadastrado ainda. Importe o arquivo sql/seed.sql.</p><?php endif; ?>
</section>
<section class="container"><h2>Onde nos encontrar</h2>
  <div class="lojas">
    <ul>
      <li><strong>Apple Morumbi</strong><br>Shopping Morumbi - São Paulo/SP</li>
      <li><strong>Apple Village Mall</strong><br>Village Mall - Rio de Janeiro/RJ</li>
      <li><strong>Apple Iguatemi Brasília</strong><br>Iguatemi Brasília - Brasília/DF</li>
    </ul>
    <iframe title="Mapa das lojas" loading="lazy" src="https://www.google.com/maps?q=Apple+Morumbi+S%C3%A3o+Paulo&output=embed"></iframe>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
