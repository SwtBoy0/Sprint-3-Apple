# Site Apple Inc. (PHP + MySQL)

Projeto de extensão ENIAC. Requisitos: XAMPP (PHP 8 + MariaDB).

1. Copie a pasta `apple` para `C:\xampp\htdocs\`.
2. Abra o XAMPP e inicie **Apache** e **MySQL**.
3. No phpMyAdmin, use o banco `applebd` (se não existir, crie com esse nome, collation utf8mb4_general_ci), importe o `applebd.sql` nele e depois `sql/seed.sql` (produtos de exemplo).
4. Acesse http://localhost/apple/
5. Se o seu MySQL tiver senha ou outro usuário, ajuste a conexão no começo do `config.php`.

Imagens: coloque os arquivos na pasta `img/` com o mesmo nome da coluna `imagem` da tabela `produto`.

Estrutura: `index.php` (Home), `produtos.php`, `sobre.php`, `contato.php` (exige login), `login.php` (login e cadastro), `confirmar.php` (carrinho e confirmação), `carrinho.php` (ações do carrinho), `logout.php`.
Obs.: a tabela `pedido` guarda um produto por linha, então cada item do carrinho vira uma linha ao confirmar.
