<?php
/**
 * Base de dados de produtos ShopMoz
 * Centraliza todos os produtos para reutilização entre páginas
 */

$produtos = [

  // ===== BEBIDAS =====
  'bebidas' => [
    ['id' => 'b001', 'nome' => 'Amarula',                   'preco' => 3500,  'preco_antigo' => 4000,  'img' => 'bebidas/amarula.png',                   'emoji' => '🍾'],
    ['id' => 'b002', 'nome' => 'Johnnie Walker Black Label', 'preco' => 7500,  'preco_antigo' => 8200,  'img' => 'bebidas/Blacklabel.jpg',                'emoji' => '🥃'],
    ['id' => 'b003', 'nome' => 'Vinho Tinto Cabriz',         'preco' => 2800,  'preco_antigo' => 3200,  'img' => 'bebidas/cabriz-tinto.png',              'emoji' => '🍷'],
    ['id' => 'b004', 'nome' => 'Gatão Vinho',                'preco' => 2600,  'preco_antigo' => 3000,  'img' => 'bebidas/gatao.png',                     'emoji' => '🍷'],
    ['id' => 'b005', 'nome' => 'Gin Tanqueray',               'preco' => 6800,  'preco_antigo' => 7500,  'img' => 'bebidas/Gin-Tanqueray.jpg',             'emoji' => '🍸'],
    ['id' => 'b006', 'nome' => 'Gordon\'s London Dry Gin',   'preco' => 6200,  'preco_antigo' => 7000,  'img' => 'bebidas/gordons-london-gin.png',        'emoji' => '🍸'],
    ['id' => 'b007', 'nome' => 'Strettons Blue',              'preco' => 3000,  'preco_antigo' => 3500,  'img' => 'bebidas/StrettonsBlue.jpg',             'emoji' => '🍹'],
    ['id' => 'b008', 'nome' => 'Striton',                     'preco' => 2900,  'preco_antigo' => 3400,  'img' => 'bebidas/striton.jpg',                   'emoji' => '🍹'],
    ['id' => 'b009', 'nome' => 'Striton Rose',                'preco' => 3100,  'preco_antigo' => 3600,  'img' => 'bebidas/StritonRose.jpg',               'emoji' => '🍹'],
  ],

  // ===== CALÇADOS =====
  'calcados' => [
    ['id' => 'c001', 'nome' => 'Chinelo Adidas Slide',              'preco' => 765,  'img' => 'Chinelos e Calçado/Adidas.jpg'],
    ['id' => 'c002', 'nome' => 'Chinelo Adidas Azul',               'preco' => 780,  'img' => 'Chinelos e Calçado/Adidasazul.jpg'],
    ['id' => 'c003', 'nome' => 'Tênis Adidas Samba',                'preco' => 1890, 'img' => 'Chinelos e Calçado/adidasSamba.jpg'],
    ['id' => 'c004', 'nome' => 'Chinelo Slide Preto',               'preco' => 720,  'img' => 'Chinelos e Calçado/calcados.jpg'],
    ['id' => 'c005', 'nome' => 'Chinelo Nike Slide Branco',         'preco' => 890,  'img' => 'Chinelos e Calçado/Chinelo Slide1.jpg'],
    ['id' => 'c006', 'nome' => 'Chinelo Slide Preto II',            'preco' => 850,  'img' => 'Chinelos e Calçado/Chinelo Slide2.jpg'],
    ['id' => 'c007', 'nome' => 'Chinelo Slide Verde',               'preco' => 820,  'img' => 'Chinelos e Calçado/Chinelo Slide3.jpg'],
    ['id' => 'c008', 'nome' => 'Chinelo Slide Azul',                'preco' => 830,  'img' => 'Chinelos e Calçado/Chinelo Slide4.jpg'],
    ['id' => 'c009', 'nome' => 'Chinelo Adidas Rider',              'preco' => 950,  'img' => 'Chinelos e Calçado/chinelo_rider.jpg'],
    ['id' => 'c010', 'nome' => 'Chinelo Adidas Adilette',           'preco' => 920,  'img' => 'Chinelos e Calçado/chinelo-adilette-adidas-.jpg'],
    ['id' => 'c011', 'nome' => 'Chinelo Nike Preto',                'preco' => 880,  'img' => 'Chinelos e Calçado/chinelosnike.jpg'],
    ['id' => 'c012', 'nome' => 'Chinelo Nike Victoria Vermelho',    'preco' => 870,  'img' => 'Chinelos e Calçado/chinelosvictori.jpg'],
    ['id' => 'c013', 'nome' => 'Crocs Clássico Preto',              'preco' => 650,  'img' => 'Chinelos e Calçado/Crocs Classico.jpg'],
    ['id' => 'c014', 'nome' => 'Chinelo Nike Victori One Branco',   'preco' => 920,  'img' => 'Chinelos e Calçado/nike-victori-one-cn9675-102.jpg'],
    ['id' => 'c015', 'nome' => 'Sandália Papete Feminina',          'preco' => 750,  'img' => 'Chinelos e Calçado/Sandália Papete Feminina.jpg'],
    ['id' => 'c016', 'nome' => 'Sapatilha Feminina Bege',           'preco' => 680,  'img' => 'Chinelos e Calçado/Sapatilha Feminina.jpg'],
    ['id' => 'c017', 'nome' => 'Sapato Social Preto',               'preco' => 1450, 'img' => 'Chinelos e Calçado/Sapato Social.jpg'],
    ['id' => 'c018', 'nome' => 'Tênis Adidas Branco',               'preco' => 1350, 'img' => 'Chinelos e Calçado/sapatoAdidas.jpg'],
    ['id' => 'c019', 'nome' => 'Tênis Adidas Marrom',               'preco' => 1280, 'img' => 'Chinelos e Calçado/Tênis Adidas.jpg'],
    ['id' => 'c020', 'nome' => 'Tênis Nike Air Max Preto',          'preco' => 2450, 'img' => 'Chinelos e Calçado/Tênis Nike Air Max.jpg'],
  ],

  // ===== DESPORTO =====
  'desporto' => [
    ['id' => 'd001', 'nome' => 'Atlético Madrid 1',      'preco' => 2500, 'preco_antigo' => 3200, 'img' => 'desporto/AtleticMT1.jpg',    'emoji' => '⚽'],
    ['id' => 'd002', 'nome' => 'Atlético Madrid 2',      'preco' => 2500, 'preco_antigo' => null,  'img' => 'desporto/AtleticMT2.jpg',    'emoji' => '⚽'],
    ['id' => 'd003', 'nome' => 'Atlético Madrid 3',      'preco' => 2500, 'preco_antigo' => 3000,  'img' => 'desporto/AtleticMT3.jpg',    'emoji' => '⚽'],
    ['id' => 'd004', 'nome' => 'Atlético Madrid 4',      'preco' => 2400, 'preco_antigo' => null,  'img' => 'desporto/AtleticMT4.jpg',    'emoji' => '⚽'],
    ['id' => 'd005', 'nome' => 'Atlético Madrid 5',      'preco' => 2600, 'preco_antigo' => 3200,  'img' => 'desporto/AtleticMT5.jpg',    'emoji' => '⚽'],
    ['id' => 'd006', 'nome' => 'Barcelona 1',            'preco' => 2800, 'preco_antigo' => 3500,  'img' => 'desporto/BarcaT1.jpg',       'emoji' => '⚽'],
    ['id' => 'd007', 'nome' => 'Barcelona 2',            'preco' => 2700, 'preco_antigo' => null,  'img' => 'desporto/BarcaT2.jpg',       'emoji' => '⚽'],
    ['id' => 'd008', 'nome' => 'Barcelona 3',            'preco' => 2600, 'preco_antigo' => 3100,  'img' => 'desporto/BarcaT3.jpg',       'emoji' => '⚽'],
    ['id' => 'd009', 'nome' => 'Barcelona 4',            'preco' => 2550, 'preco_antigo' => null,  'img' => 'desporto/BarcaT4.jpg',       'emoji' => '⚽'],
    ['id' => 'd010', 'nome' => 'Barcelona 5',            'preco' => 2650, 'preco_antigo' => null,  'img' => 'desporto/BarcaT5.jpg',       'emoji' => '⚽'],
    ['id' => 'd011', 'nome' => 'Barcelona 6',            'preco' => 2500, 'preco_antigo' => 3000,  'img' => 'desporto/BarcaT6.jpg',       'emoji' => '⚽'],
    ['id' => 'd012', 'nome' => 'Barcelona 7',            'preco' => 2450, 'preco_antigo' => null,  'img' => 'desporto/BarcaT7.jpg',       'emoji' => '⚽'],
    ['id' => 'd013', 'nome' => 'Bayern Munich 1',        'preco' => 2600, 'preco_antigo' => 3200,  'img' => 'desporto/BayernT1.jpg',      'emoji' => '⚽'],
    ['id' => 'd014', 'nome' => 'Bayern Munich 2',        'preco' => 2550, 'preco_antigo' => null,  'img' => 'desporto/BayernT2.jpg',      'emoji' => '⚽'],
    ['id' => 'd015', 'nome' => 'Bayern Munich 3',        'preco' => 2700, 'preco_antigo' => 3300,  'img' => 'desporto/BayernT3.jpg',      'emoji' => '⚽'],
    ['id' => 'd016', 'nome' => 'Borussia Dortmund 1',    'preco' => 2400, 'preco_antigo' => null,  'img' => 'desporto/BDortmundT1.jpg',   'emoji' => '⚽'],
    ['id' => 'd017', 'nome' => 'Borussia Dortmund 2',    'preco' => 2450, 'preco_antigo' => 2900,  'img' => 'desporto/BDortmundT2.jpg',   'emoji' => '⚽'],
    ['id' => 'd018', 'nome' => 'Borussia Dortmund 3',    'preco' => 2500, 'preco_antigo' => null,  'img' => 'desporto/BDortmundT3.jpg',   'emoji' => '⚽'],
    ['id' => 'd019', 'nome' => 'Borussia Dortmund 4',    'preco' => 2400, 'preco_antigo' => null,  'img' => 'desporto/BDortmundT4.jpg',   'emoji' => '⚽'],
    ['id' => 'd020', 'nome' => 'Benfica 1',              'preco' => 2200, 'preco_antigo' => 2700,  'img' => 'desporto/BenficaT1.jpg',     'emoji' => '⚽'],
    ['id' => 'd021', 'nome' => 'Benfica 2',              'preco' => 2250, 'preco_antigo' => null,  'img' => 'desporto/BenficaT2.jpg',     'emoji' => '⚽'],
    ['id' => 'd022', 'nome' => 'Benfica 3',              'preco' => 2300, 'preco_antigo' => null,  'img' => 'desporto/BenficaT3.jpg',     'emoji' => '⚽'],
    ['id' => 'd023', 'nome' => 'Benfica 4',              'preco' => 2350, 'preco_antigo' => 2800,  'img' => 'desporto/BenficaT4.jpg',     'emoji' => '⚽'],
    ['id' => 'd024', 'nome' => 'Benfica 5',              'preco' => 2200, 'preco_antigo' => null,  'img' => 'desporto/BenficaT5.jpg',     'emoji' => '⚽'],
    ['id' => 'd025', 'nome' => 'Benfica 6',              'preco' => 2250, 'preco_antigo' => null,  'img' => 'desporto/BenficaT6.jpg',     'emoji' => '⚽'],
    ['id' => 'd026', 'nome' => 'Chelsea 1',              'preco' => 2600, 'preco_antigo' => 3200,  'img' => 'desporto/ChelseaT1.jpg',     'emoji' => '⚽'],
    ['id' => 'd027', 'nome' => 'Chelsea 2',              'preco' => 2550, 'preco_antigo' => null,  'img' => 'desporto/ChelseaT2.jpg',     'emoji' => '⚽'],
    ['id' => 'd028', 'nome' => 'Chelsea 3',              'preco' => 2650, 'preco_antigo' => null,  'img' => 'desporto/ChelseaT3.jpg',     'emoji' => '⚽'],
    ['id' => 'd029', 'nome' => 'Chelsea 4',              'preco' => 2600, 'preco_antigo' => 3100,  'img' => 'desporto/ChelseaT4.jpg',     'emoji' => '⚽'],
    ['id' => 'd030', 'nome' => 'Chelsea 5',              'preco' => 2500, 'preco_antigo' => null,  'img' => 'desporto/ChelseaT5.jpg',     'emoji' => '⚽'],
    ['id' => 'd031', 'nome' => 'Liverpool 1',            'preco' => 2700, 'preco_antigo' => 3300,  'img' => 'desporto/LiverpoolT1.jpg',   'emoji' => '⚽'],
    ['id' => 'd032', 'nome' => 'Liverpool 2',            'preco' => 2650, 'preco_antigo' => null,  'img' => 'desporto/LiverpoolT2.jpg',   'emoji' => '⚽'],
    ['id' => 'd033', 'nome' => 'Liverpool 3',            'preco' => 2600, 'preco_antigo' => 3100,  'img' => 'desporto/LiverpoolT3.jpg',   'emoji' => '⚽'],
    ['id' => 'd034', 'nome' => 'Liverpool 4',            'preco' => 2550, 'preco_antigo' => null,  'img' => 'desporto/LiverpoolT4.jpg',   'emoji' => '⚽'],
    ['id' => 'd035', 'nome' => 'Liverpool 5',            'preco' => 2750, 'preco_antigo' => null,  'img' => 'desporto/LiverpoolT5.jpg',   'emoji' => '⚽'],
    ['id' => 'd036', 'nome' => 'Liverpool 6',            'preco' => 2600, 'preco_antigo' => 3000,  'img' => 'desporto/LiverpoolT6.jpg',   'emoji' => '⚽'],
    ['id' => 'd037', 'nome' => 'Liverpool 7',            'preco' => 2550, 'preco_antigo' => null,  'img' => 'desporto/LiverpoolT7.jpg',   'emoji' => '⚽'],
    ['id' => 'd038', 'nome' => 'Manchester City 1',      'preco' => 2650, 'preco_antigo' => null,  'img' => 'desporto/ManCityT1.jpg',     'emoji' => '⚽'],
    ['id' => 'd039', 'nome' => 'Manchester City 2',      'preco' => 2600, 'preco_antigo' => 3100,  'img' => 'desporto/ManCityT2.jpg',     'emoji' => '⚽'],
    ['id' => 'd040', 'nome' => 'Manchester City 3',      'preco' => 2550, 'preco_antigo' => null,  'img' => 'desporto/ManCityT3.jpg',     'emoji' => '⚽'],
    ['id' => 'd041', 'nome' => 'Manchester City 4',      'preco' => 2500, 'preco_antigo' => null,  'img' => 'desporto/ManCityT4.jpg',     'emoji' => '⚽'],
    ['id' => 'd042', 'nome' => 'Manchester City 5',      'preco' => 2600, 'preco_antigo' => null,  'img' => 'desporto/ManCityT5.jpg',     'emoji' => '⚽'],
    ['id' => 'd043', 'nome' => 'Paris Saint-Germain 1',  'preco' => 2700, 'preco_antigo' => 3300,  'img' => 'desporto/PSGT1.jpg',         'emoji' => '⚽'],
    ['id' => 'd044', 'nome' => 'Paris Saint-Germain 2',  'preco' => 2650, 'preco_antigo' => null,  'img' => 'desporto/PSGT2.jpg',         'emoji' => '⚽'],
    ['id' => 'd045', 'nome' => 'Paris Saint-Germain 3',  'preco' => 2600, 'preco_antigo' => null,  'img' => 'desporto/PSGT3.jpg',         'emoji' => '⚽'],
    ['id' => 'd046', 'nome' => 'Paris Saint-Germain 4',  'preco' => 2550, 'preco_antigo' => 3000,  'img' => 'desporto/PSGT4.jpg',         'emoji' => '⚽'],
    ['id' => 'd047', 'nome' => 'Paris Saint-Germain 5',  'preco' => 2700, 'preco_antigo' => null,  'img' => 'desporto/PSGT5.jpg',         'emoji' => '⚽'],
    ['id' => 'd048', 'nome' => 'Paris Saint-Germain 6',  'preco' => 2650, 'preco_antigo' => null,  'img' => 'desporto/PSGT6.jpg',         'emoji' => '⚽'],
    ['id' => 'd049', 'nome' => 'Real Madrid 1',          'preco' => 2800, 'preco_antigo' => 3500,  'img' => 'desporto/RMadridT1.jpg',     'emoji' => '⚽'],
    ['id' => 'd050', 'nome' => 'Real Madrid 2',          'preco' => 2750, 'preco_antigo' => null,  'img' => 'desporto/RMadridT2.jpg',     'emoji' => '⚽'],
  ],

  // ===== SMARTPHONES =====
  'smartphones' => [
    ['id' => 'e001', 'nome' => 'Infinix Hot 50i',       'preco' => 14500,  'preco_antigo' => null,   'img' => 'produtos electronicos/SMARTPHONES/infinixhot50i.jpg',     'emoji' => '📱'],
    ['id' => 'e002', 'nome' => 'Infinix Smart 8',       'preco' => 13500,  'preco_antigo' => 15900,  'img' => 'produtos electronicos/SMARTPHONES/INFINIXSMART8.jpg',     'emoji' => '📱'],
    ['id' => 'e003', 'nome' => 'iPhone 13 Pro Max',     'preco' => 85000,  'preco_antigo' => 95000,  'img' => 'produtos electronicos/SMARTPHONES/iPhone_13_Pro_Max.jpg', 'emoji' => '📱'],
    ['id' => 'e004', 'nome' => 'iPhone 16',             'preco' => 95000,  'preco_antigo' => null,   'img' => 'produtos electronicos/SMARTPHONES/iphone_16.JPG',         'emoji' => '📱'],
    ['id' => 'e005', 'nome' => 'iPhone 17',             'preco' => 125000, 'preco_antigo' => null,   'img' => 'produtos electronicos/SMARTPHONES/iphone_17.jpg',         'emoji' => '📱'],
    ['id' => 'e006', 'nome' => 'iPhone 17 Pro',         'preco' => 145000, 'preco_antigo' => 155000, 'img' => 'produtos electronicos/SMARTPHONES/iphone_17_pro.jpg',     'emoji' => '📱'],
    ['id' => 'e007', 'nome' => 'iPhone Air',            'preco' => 78000,  'preco_antigo' => null,   'img' => 'produtos electronicos/SMARTPHONES/iphone_air.jpg',        'emoji' => '📱'],
    ['id' => 'e008', 'nome' => 'iPhone 8',              'preco' => 18000,  'preco_antigo' => 25000,  'img' => 'produtos electronicos/SMARTPHONES/iphone8.jpg',           'emoji' => '📱'],
    ['id' => 'e009', 'nome' => 'iPhone 11',             'preco' => 32000,  'preco_antigo' => 38000,  'img' => 'produtos electronicos/SMARTPHONES/iPhone11.jpg',          'emoji' => '📱'],
    ['id' => 'e010', 'nome' => 'Itel IT2160',           'preco' => 2500,   'preco_antigo' => 3000,   'img' => 'produtos electronicos/SMARTPHONES/itel it2160.jpg',       'emoji' => '📱'],
    ['id' => 'e011', 'nome' => 'Itel IT2163',           'preco' => 2700,   'preco_antigo' => 3200,   'img' => 'produtos electronicos/SMARTPHONES/itel it2163.jpg',       'emoji' => '📱'],
    ['id' => 'e012', 'nome' => 'Itel IT2173',           'preco' => 3000,   'preco_antigo' => 3500,   'img' => 'produtos electronicos/SMARTPHONES/itel it2173.jpg',       'emoji' => '📱'],
    ['id' => 'e013', 'nome' => 'Nokia 106',             'preco' => 2800,   'preco_antigo' => 3300,   'img' => 'produtos electronicos/SMARTPHONES/nokia_106_1_1.jpg',     'emoji' => '📱'],
    ['id' => 'e014', 'nome' => 'Nokia 105',             'preco' => 2600,   'preco_antigo' => 3100,   'img' => 'produtos electronicos/SMARTPHONES/nokia-105-4g.jpg',      'emoji' => '📱'],
    ['id' => 'e015', 'nome' => 'Redmi 14C',             'preco' => 18000,  'preco_antigo' => 21000,  'img' => 'produtos electronicos/SMARTPHONES/Redmi 14C.jpg',         'emoji' => '📱'],
    ['id' => 'e016', 'nome' => 'Samsung A05s',          'preco' => 22000,  'preco_antigo' => 25000,  'img' => 'produtos electronicos/SMARTPHONES/SAMSUNG A05s.jpg',      'emoji' => '📱'],
    ['id' => 'e017', 'nome' => 'Samsung Galaxy A54',    'preco' => 35000,  'preco_antigo' => 40000,  'img' => 'produtos electronicos/SMARTPHONES/Samsung Galaxy A54.jpg','emoji' => '📱'],
    ['id' => 'e018', 'nome' => 'Samsung A15',           'preco' => 24000,  'preco_antigo' => 28000,  'img' => 'produtos electronicos/SMARTPHONES/SAMSUNG A15.jpg',       'emoji' => '📱'],
    ['id' => 'e019', 'nome' => 'Tecno Pop 8',           'preco' => 20000,  'preco_antigo' => 23000,  'img' => 'produtos electronicos/SMARTPHONES/tecnopop8.jpg',         'emoji' => '📱'],
    ['id' => 'e020', 'nome' => 'Tecno Spark 20',        'preco' => 26000,  'preco_antigo' => 30000,  'img' => 'produtos electronicos/SMARTPHONES/tecnospark20.jpg',      'emoji' => '📱'],
  ],

  // ===== TVs =====
  'tvs' => [
    ['id' => 't001', 'nome' => 'Sony Bravia 3 II TV',                    'preco' => null, 'img' => 'produtos electronicos/TV/Bravia 3 II TV.JPG',                     'emoji' => '📺'],
    ['id' => 't002', 'nome' => 'Sony Bravia 7 II Mini LED TV',           'preco' => null, 'img' => 'produtos electronicos/TV/Bravia 7 II (Mini LED)TV.JPG',            'emoji' => '📺'],
    ['id' => 't003', 'nome' => 'Sony Bravia 8 II QD-OLED TV',           'preco' => null, 'img' => 'produtos electronicos/TV/Bravia 8 II (QD-OLED)TV.JPG',             'emoji' => '📺'],
    ['id' => 't004', 'nome' => 'Sony Bravia 9 II True RGB Mini LED TV',  'preco' => null, 'img' => 'produtos electronicos/TV/Bravia 9 II (True RGB Mini LED)TV.JPG',  'emoji' => '📺'],
    ['id' => 't005', 'nome' => 'Hisense 32A4GT',                         'preco' => null, 'img' => 'produtos electronicos/TV/Hisense-32A4GTV.JPG',                    'emoji' => '📺'],
    ['id' => 't006', 'nome' => 'Hisense 43" 4K',                        'preco' => null, 'img' => 'produtos electronicos/TV/Hisense-43inch4K.jpg',                   'emoji' => '📺'],
    ['id' => 't007', 'nome' => 'Hisense 43A6N',                          'preco' => null, 'img' => 'produtos electronicos/TV/Hisense 43A6N.jpg',                      'emoji' => '📺'],
    ['id' => 't008', 'nome' => 'Hisense 65U6K TV',                       'preco' => null, 'img' => 'produtos electronicos/TV/Hisense 65U6KTV.jpg',                    'emoji' => '📺'],
    ['id' => 't009', 'nome' => 'Hisense 65U7K TV',                       'preco' => null, 'img' => 'produtos electronicos/TV/Hisense 65U7KTV.jpg',                    'emoji' => '📺'],
    ['id' => 't010', 'nome' => 'LG OLED B5 TV',                          'preco' => null, 'img' => 'produtos electronicos/TV/LG OLED B5TV.jpg',                       'emoji' => '📺'],
    ['id' => 't011', 'nome' => 'LG OLED C5 TV',                          'preco' => null, 'img' => 'produtos electronicos/TV/LG OLED C5TV.JPG',                       'emoji' => '📺'],
    ['id' => 't012', 'nome' => 'LG OLED G5 Gallery Edition TV',          'preco' => null, 'img' => 'produtos electronicos/TV/LG OLED G5 (Gallery Edition)TV.jpg',    'emoji' => '📺'],
    ['id' => 't013', 'nome' => 'Samsung NEO OLED TV',                    'preco' => null, 'img' => 'produtos electronicos/TV/Samsung NEOOLEDTV.JPG',                  'emoji' => '📺'],
    ['id' => 't014', 'nome' => 'Samsung QLED TV',                        'preco' => null, 'img' => 'produtos electronicos/TV/Samsung QLEDTV.jpg',                     'emoji' => '📺'],
    ['id' => 't015', 'nome' => 'Samsung QNED Séries 80, 82, 84 TV',     'preco' => null, 'img' => 'produtos electronicos/TV/Samsung QNED (Séries 80, 82, 84)TV.JPG', 'emoji' => '📺'],
    ['id' => 't016', 'nome' => 'Samsung QNED evo Séries 90 e 85 TV',    'preco' => null, 'img' => 'produtos electronicos/TV/Samsung QNED evo (Séries 90 e 85)TV.JPG','emoji' => '📺'],
    ['id' => 't017', 'nome' => 'Samsung TV',                             'preco' => null, 'img' => 'produtos electronicos/TV/Samsung TV.JPG',                          'emoji' => '📺'],
    ['id' => 't018', 'nome' => 'TV Syinix 32" LED',                     'preco' => null, 'img' => 'produtos electronicos/TV/TV Syinix 32LED.jpg',                    'emoji' => '📺'],
  ],

  // ===== DECORAÇÃO =====
  'decoracao' => [
    ['id' => 'de001', 'nome' => 'Sofá 2 Lugares Marrom',        'preco' => 18500, 'img' => 'Decoracao/sofa2 lugares.png', 'emoji' => '🛋️'],
    ['id' => 'de002', 'nome' => 'Sofá em L Preto',               'preco' => 26500, 'img' => 'Decoracao/sofapreto.png',    'emoji' => '🛋️'],
    ['id' => 'de003', 'nome' => 'Sofá em L Cinza',               'preco' => 25900, 'img' => 'Decoracao/sofas.png',        'emoji' => '🛋️'],
    ['id' => 'de004', 'nome' => 'Sofá 2 Lugares Simples Cinza',  'preco' => 16900, 'img' => 'Decoracao/sofasimples.png',  'emoji' => '🛋️'],
  ],

  // ===== CRIANÇA =====
  'crianca' => [
    ['id' => 'cr001', 'nome' => 'Castelo Inflável Pula Pula',       'preco' => 28500, 'img' => 'crianca/inflaveis-mais-vendidocosatelo-pula-pula.png', 'emoji' => '🎠'],
    ['id' => 'cr002', 'nome' => 'Pula Pula Retangular com Rede',    'preco' => 19800, 'img' => 'crianca/pula_pula_2.png',                              'emoji' => '🎠'],
    ['id' => 'cr003', 'nome' => 'Pula Pula Redondo com Rede',       'preco' => 17500, 'img' => 'crianca/pulapula.png',                                 'emoji' => '🎠'],
    ['id' => 'cr004', 'nome' => 'Castelo Inflável com Telhado',     'preco' => 26500, 'img' => 'crianca/pulapulatelado.png',                           'emoji' => '🎠'],
  ],

  // ===== MÚSICA E INSTRUMENTOS =====
  'musica_instrumentos' => [
    ['id' => 'mi001', 'nome' => 'Guitarra Elétrica Preta',      'preco' => 14500, 'img' => 'Musicaeinstrumentos/GitarraElectrica.jpg',              'emoji' => '🎸'],
    ['id' => 'mi002', 'nome' => 'Guitarra Acústica Clássica',   'preco' => 9800,  'img' => 'Musicaeinstrumentos/guitarra1.png',                     'emoji' => '🎸'],
    ['id' => 'mi003', 'nome' => 'Guitarra Elétrica Vermelha',   'preco' => 15200, 'img' => 'Musicaeinstrumentos/guitarraElectrica1.png',            'emoji' => '🎸'],
    ['id' => 'mi004', 'nome' => 'Guitarra Rosen Acústica',      'preco' => 11800, 'img' => 'Musicaeinstrumentos/Rosen-Guitar2-1-300x300.png',       'emoji' => '🎸'],
  ],

  // ===== VESTUÁRIO =====
  'vestuario' => [
    ['id' => 'v001', 'nome' => 'Camiseta Branca Básica',         'preco' => 890,  'img' => 'vestuario/camisa_brancurata.jpg',         'emoji' => '👕'],
    ['id' => 'v002', 'nome' => 'Camiseta Preta Básica',          'preco' => 890,  'img' => 'vestuario/camisa_preta.jpg',              'emoji' => '👕'],
    ['id' => 'v003', 'nome' => 'Camisa Social Branca',           'preco' => 1490, 'img' => 'vestuario/camisabranca_4.jpg',            'emoji' => '👔'],
    ['id' => 'v004', 'nome' => 'Camisa Social Preta Masculina',  'preco' => 1590, 'img' => 'vestuario/camisa-social-mangamascular.jpg','emoji' => '👔'],
    ['id' => 'v005', 'nome' => 'Camiseta Castanha',              'preco' => 950,  'img' => 'vestuario/camisetacastanha.jpg',          'emoji' => '👕'],
    ['id' => 'v006', 'nome' => 'Camiseta Bege Básica',           'preco' => 920,  'img' => 'vestuario/DAMAOPOC.jpg',                 'emoji' => '👕'],
    ['id' => 'v007', 'nome' => 'Kit 2 Camisetas Bege',           'preco' => 1690, 'img' => 'vestuario/t-shirt-beige.jpg',            'emoji' => '👕'],
  ],

  // ===== CASA E ELECTRODOMÉSTICOS =====
  'casa_electrodomesticos' => [
    ['id' => 'ce001', 'nome' => 'Cama Sofá Branca',  'preco' => 18500, 'preco_antigo' => null, 'img' => 'casa e electrodomesticos/camasofa.png',    'emoji' => '🛋️'],
    ['id' => 'ce002', 'nome' => 'Fogão 1 Forno',     'preco' => 14500, 'preco_antigo' => null, 'img' => 'casa e electrodomesticos/fogao1.png',       'emoji' => '🍳'],
    ['id' => 'ce003', 'nome' => 'Fogão 4 Bocas',     'preco' => 16800, 'preco_antigo' => null, 'img' => 'casa e electrodomesticos/fogao4bocas.png',  'emoji' => '🍳'],
  ],

  // ===== MODA E ACESSÓRIOS =====
  'moda_acessorios' => [
    ['id' => 'mo001', 'nome' => 'Bolsa Marrom Elegante',         'preco' => 2850, 'preco_antigo' => null, 'img' => 'moda/bolsa 2.png',                    'emoji' => '👜'],
    ['id' => 'mo002', 'nome' => 'Bolsa Branca e Rosa',           'preco' => 2650, 'preco_antigo' => null, 'img' => 'moda/bolsa1.png',                     'emoji' => '👜'],
    ['id' => 'mo003', 'nome' => 'Bolsa Gucci Grife Luxo Preta',  'preco' => 4500, 'preco_antigo' => 5200, 'img' => 'moda/bolsa-gucci-grife-luxo.png',     'emoji' => '👜'],
    ['id' => 'mo004', 'nome' => 'Bolsa Quadrada Pequena Roxa',   'preco' => 1950, 'preco_antigo' => null, 'img' => 'moda/bolsa-quadrada-pequena.png',     'emoji' => '👜'],
    ['id' => 'mo005', 'nome' => 'Bolsa Transversal Azul Bebê',   'preco' => 1750, 'preco_antigo' => null, 'img' => 'moda/bolsas4.png',                    'emoji' => '👜'],
  ],

];

// =============================================================
//  renderProdutoCard — gera o card HTML de um produto
//  CORRECÇÕES APLICADAS:
//  1. Passa 'this' ao addToCart para feedback de loading
//  2. Calçados (c*) e Vestuário (v*) chamam adicionarComTamanho
//  3. Produtos sem preço (TVs) têm botão desactivado
//  4. IDs únicos por categoria (sem colisão de chaves)
// =============================================================
function renderProdutoCard(array $p): void {

    // Validação — campos obrigatórios
    if (empty($p['id']) || empty($p['nome'])) return;

    $id       = htmlspecialchars($p['id'],   ENT_QUOTES);
    $nome     = htmlspecialchars($p['nome'], ENT_QUOTES);
    $img_path = htmlspecialchars($p['img']  ?? '', ENT_QUOTES);
    $emoji    = htmlspecialchars($p['emoji'] ?? '📦');
    $badge    = $p['badge'] ?? null;
    $tem_preco = !empty($p['preco']);

    // Formatação de preço
    $preco_fmt = $tem_preco
        ? number_format($p['preco'], 0, ',', '.') . ' MT'
        : 'Consulte o preço';

    // Preço antigo (riscado)
    $preco_ant_html = (!empty($p['preco_antigo']))
        ? '<span class="product-price-old">'
          . number_format($p['preco_antigo'], 0, ',', '.')
          . ' MT</span>'
        : '';

    // ✅ CORRECÇÃO 1 & 2:
    // Detecta categoria pelo prefixo do ID:
    //   c* = calçados  → precisa tamanho de pé
    //   v* = vestuário → precisa tamanho de roupa
    //   outros         → addToCart directo
    $prefixo = $p['id'][0] ?? '';
    if ($prefixo === 'c') {
        // Calçados — abre selector de tamanho na página de produto
        $onclick = "adicionarComTamanho(this.dataset.id, this.dataset.nome, this.dataset.preco, true, this)";
    } elseif ($prefixo === 'v') {
        // Vestuário — abre selector de tamanho na página de produto
        $onclick = "adicionarComTamanho(this.dataset.id, this.dataset.nome, this.dataset.preco, true, this)";
    } else {
        // Todos os outros produtos — adiciona directamente
        $onclick = "addToCart(this.dataset.id, this.dataset.nome, this.dataset.preco, this)";
    }

    // ✅ CORRECÇÃO 3: Desactiva botão se sem preço (ex: TVs)
    $btn_disabled = !$tem_preco ? 'disabled' : '';
    $btn_label    = $tem_preco  ? '+ Adicionar ao Carrinho' : 'Consulte o preço';
    $btn_title    = !$tem_preco ? 'title="Entre em contacto para saber o preço"' : '';

    $preco_js = intval($p['preco'] ?? 0);
    ?>
    <div class="product-card">

      <?php if ($badge): ?>
        <div class="product-badge"><?= htmlspecialchars($badge) ?></div>
      <?php endif; ?>

      <!-- Imagem clicável → página de produto -->
      <a href="/shopmoz/pages/produto.php?id=<?= $id ?>">
        <div class="product-img product-img-real">
          <img src="/shopmoz/<?= $img_path ?>"
               alt="<?= $nome ?>"
               loading="lazy"
               onerror="this.parentElement.innerHTML='<span style=\'font-size:3rem\'><?= $emoji ?></span>'">
        </div>
      </a>

      <div class="product-info">
        <h3>
          <a href="/shopmoz/pages/produto.php?id=<?= $id ?>"><?= $nome ?></a>
        </h3>

        <div class="product-price-wrap">
          <?= $preco_ant_html ?>
          <span class="product-price"><?= $preco_fmt ?></span>
        </div>

        <!-- ✅ CORRECÇÃO: passa 'this' + usa função correta por categoria -->
        <button class="btn-add"
                data-id="<?= $id ?>"
                data-nome="<?= $nome ?>"
                data-preco="<?= $preco_js ?>"
                onclick="<?= $onclick ?>"
                <?= $btn_disabled ?>
                <?= $btn_title ?>>
          <?= $btn_label ?>
        </button>
      </div>

    </div>
    <?php
}