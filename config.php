<?php
// Conexão com o banco applebd (XAMPP: usuário root, senha vazia) e funções de apoio
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=applebd;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function preco($v) { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function logado() { return isset($_SESSION['cliente']); }
function qtdCarrinho() { return array_sum($_SESSION['carrinho'] ?? []); }
function exigeLogin() {
    if (!logado()) { $_SESSION['msg'] = 'Faça login para continuar.'; header('Location: login.php'); exit; }
}
function flash() {
    if (!empty($_SESSION['msg'])) { echo '<p class="aviso">' . e($_SESSION['msg']) . '</p>'; unset($_SESSION['msg']); }
}
function imgProduto($p) {
    $f = 'img/' . $p['imagem'];
    if ($p['imagem'] && file_exists(__DIR__ . '/' . $f)) return '<img src="' . e($f) . '" alt="' . e($p['nome']) . '">';
    return '<div class="sem-img">' . e($p['nome']) . '</div>';
}
function card($p, $comprar = true) {
    $h = '<article class="card">' . imgProduto($p) . '<h3>' . e($p['nome']) . '</h3><p class="cat">' . e($p['categoria'])
       . '</p><p class="desc">' . e($p['descricao']) . '</p><p class="preco">' . preco($p['preco']) . '</p>';
    if (!$p['disponibilidade']) $h .= '<span class="indisp">Indisponível</span>';
    elseif ($comprar) $h .= '<form method="post" action="carrinho.php"><input type="hidden" name="acao" value="add"><input type="hidden" name="id" value="' . (int)$p['id_produto'] . '"><button class="btn">Adicionar ao carrinho</button></form>';
    else $h .= '<a class="link" href="produtos.php?cat=' . urlencode($p['categoria']) . '">Ver produto &rsaquo;</a>';
    return $h . '</article>';
}
