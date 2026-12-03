-- Produtos de exemplo (preços ilustrativos). Rode DEPOIS de importar o applebd.sql.
-- A coluna imagem guarda o nome do arquivo dentro da pasta img/ (se o arquivo não existir, o site mostra um quadro cinza).
INSERT INTO `produto` (`nome`, `descricao`, `categoria`, `preco`, `imagem`, `disponibilidade`) VALUES
('iPhone 16', 'Tela de 6,1 pol., chip A18, câmera dupla de 48 MP.', 'iPhone', 7499.00, 'iphone16.jpg', 1),
('iPhone 16 Pro', 'Tela de 6,3 pol., chip A18 Pro, câmera tripla e estrutura em titânio.', 'iPhone', 9499.00, 'iphone16pro.jpg', 1),
('MacBook Air 13 pol.', 'Chip M3, até 18 horas de bateria, 8 GB de memória.', 'MacBook', 9999.00, 'macbookair.jpg', 1),
('MacBook Pro 14 pol.', 'Chip M3 Pro, tela Liquid Retina XDR, 18 GB de memória.', 'MacBook', 18999.00, 'macbookpro.jpg', 1),
('iPad Air', 'Tela de 11 pol., chip M2, compatível com Apple Pencil Pro.', 'iPad', 6299.00, 'ipadair.jpg', 1),
('iPad Pro 11 pol.', 'Chip M4, tela Ultra Retina XDR, 256 GB.', 'iPad', 10499.00, 'ipadpro.jpg', 1),
('Apple Watch Series 10', 'Caixa de 42 mm, GPS, monitoramento de saúde e atividades.', 'Apple Watch', 3999.00, 'watch10.jpg', 1),
('Apple Watch Ultra 2', 'Caixa de 49 mm em titânio, GPS de precisão dupla frequência.', 'Apple Watch', 8499.00, 'watchultra.jpg', 0);
