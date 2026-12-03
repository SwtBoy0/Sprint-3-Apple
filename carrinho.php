<?php
// Ações do carrinho (guardado na sessão): add, mais, menos, remover
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: produtos.php'); exit; }
$acao = $_POST['acao'] ?? ''; $id = (int)($_POST['id'] ?? 0);
$car = $_SESSION['carrinho'] ?? []; $destino = 'confirmar.php';
if ($acao === 'add') {
    $st = $pdo->prepare('SELECT 1 FROM produto WHERE id_produto = ? AND disponibilidade = 1'); $st->execute([$id]);
    if ($st->fetchColumn()) { $car[$id] = ($car[$id] ?? 0) + 1; $_SESSION['msg'] = 'Produto adicionado ao carrinho.'; }
    $destino = 'produtos.php';
} elseif ($acao === 'mais' && isset($car[$id])) { $car[$id]++; }
elseif ($acao === 'menos' && isset($car[$id])) { if (--$car[$id] < 1) unset($car[$id]); }
elseif ($acao === 'remover') { unset($car[$id]); }
$_SESSION['carrinho'] = $car;
header('Location: ' . $destino);
