<?php
require 'config.php'; $titulo = 'Confirmar pedido';
$car = $_SESSION['carrinho'] ?? []; $itens = []; $total = 0;
if ($car) {
    $st = $pdo->prepare('SELECT * FROM produto WHERE id_produto IN (' . implode(',', array_fill(0, count($car), '?')) . ')');
    $st->execute(array_keys($car));
    foreach ($st as $p) { $p['qtd'] = $car[$p['id_produto']]; $p['sub'] = $p['qtd'] * $p['preco']; $total += $p['sub']; $itens[] = $p; }
}
$confirmado = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'confirmar') {
    exigeLogin();
    if ($itens) {
        // a tabela pedido guarda um produto por linha: grava uma linha para cada item do carrinho
        $pdo->beginTransaction();
        $ins = $pdo->prepare("INSERT INTO pedido (id_cliente, id_produto, data_pedido, status, quantidade, preco_unitario, preco_total) VALUES (?, ?, NOW(), 'Confirmado', ?, ?, ?)");
        foreach ($itens as $i) $ins->execute([$_SESSION['cliente']['id'], $i['id_produto'], $i['qtd'], $i['preco'], $i['sub']]);
        $pdo->commit(); $_SESSION['carrinho'] = []; $confirmado = true;
    }
}
include 'includes/header.php'; ?>
<section class="container"><h1>Confirmar pedido</h1>
<?php if ($confirmado): ?>
  <div class="ok-box"><h2>Compra confirmada!</h2><p>Mensagem simbólica: este site não utiliza um sistema de compras real.</p><a class="btn" href="index.php">Voltar para a Home</a></div>
<?php elseif (!$itens): ?>
  <p>Seu carrinho está vazio.</p><a class="btn" href="produtos.php">Ver produtos</a>
<?php else: ?>
  <div class="duas-col">
    <table><tr><th>Produto</th><th>Qtd</th><th>Preço</th><th></th></tr>
    <?php foreach ($itens as $i): $f = '<form method="post" action="carrinho.php" class="inline"><input type="hidden" name="id" value="' . (int)$i['id_produto'] . '">'; ?>
      <tr><td><?= e($i['nome']) ?></td>
        <td><?= $f ?><button name="acao" value="menos" class="mini">-</button> <?= (int)$i['qtd'] ?> <button name="acao" value="mais" class="mini">+</button></form></td>
        <td><?= preco($i['sub']) ?></td>
        <td><?= $f ?><button name="acao" value="remover" class="link">Remover</button></form></td></tr>
    <?php endforeach; ?></table>
    <aside class="resumo"><h3>Resumo do pedido</h3>
      <p><span>Subtotal</span><span><?= preco($total) ?></span></p>
      <p><span>Frete (ilustrativo)</span><span>Grátis</span></p>
      <p class="total"><span>Total</span><span><?= preco($total) ?></span></p>
      <?php if (logado()): ?><form method="post"><input type="hidden" name="acao" value="confirmar"><button class="btn">Confirmar compra</button></form>
      <?php else: ?><a class="btn" href="login.php">Entrar para confirmar</a><?php endif; ?>
      <a class="link" href="produtos.php">&lsaquo; Voltar aos produtos</a></aside>
  </div>
<?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
