<?php

function carregarProdutos() {
    $produtos = [
        [
            'id' => 1,
            'nome' => 'S25 Ultra Jade Green',
            'imagem' => 'images/produto1.jpg',
            'descricao' => 'Um smartphone de última geração com câmera de 108MP e 256GB de armazenamento.',
            'preco' => 8199.90,
            'avaliacao' => 5
        ],
        [
            'id' => 2,
            'nome' => 'NOTEBOOK SAMSUNG BOOK',
            'imagem' => 'images/produto2.jpg',
            'descricao' => 'Leve, potente e com bateria de longa duração para o seu dia a dia de trabalho e estudos.',
            'preco' => 2350.00,
            'avaliacao' => 4
        ],
        [
            'id' => 03,
            'nome' => 'Fone de Ouvido Bass+',
            'imagem' =>'images/produto03.jpg',
            'descricao' => 'Cancelamento de ruído ativo e qualidade de som imersiva para a melhor experiência sonora.',
            'preco' => 595,
            'avaliacao' => 5
        ],
        [
            'id' => 4,
            'nome' => 'Smartwatch Fit Pro',
            'imagem' => 'images/produto4.jpg',
            'descricao' => 'Monitore sua saúde e atividades físicas com estilo e tecnologia de ponta.',
            'preco' => 1299.00,
            'avaliacao' => 4
        ],
        [
            'id' => 06,
            'nome' => 'Tablet Master "11"',
            'imagem' => 'images/produto06.jpg',
            'descricao' => 'Ideal para trabalho, estudos e entretenimento com sua tela de alta resolução.',
            'preco' => 2999.00,
            'avaliacao' => 4
        ],
        [ 
            'id' => 7, 
            'nome' => 'Mouse Gamer Multilaser', 
            'imagem' => 'images/produto07.jpg', // Você pode reutilizar uma imagem existente para teste 
            'descricao' => 'Mouse 3200DPI + Mousepad Speed - MO273', 
            'preco' => 48.36,
            'avaliacao' => 5 
        ], 
        [ 
            'id' => 8, 
            'nome' => 'Teclado Gamer Semi Mecânico', 
            'imagem' => 'images/produto08.jpg', // Você pode reutilizar uma imagem existente para teste 
            'descricao' => 'Multimídia Led Rgb Qwerty Antighosting Usb para Pc Notebook Xbox Series X S Ps4 Ps5.', 
            'preco' => 52.01, 
            'avaliacao' => 5 
        ]
    ];

    // Aplicar descontos do arquivo CSV
    $promocoes = [];
    if (($handle = fopen(__DIR__ . '/promocoes.csv', 'r')) !== FALSE) { // O uso de fgetcsv é uma maneira eficiente de ler arquivos CSV em PHP. [10, 16]
        fgetcsv($handle); // Pula o cabeçalho
        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            $promocoes[$data[0]] = $data[1];
        }
        fclose($handle);
    }

    foreach ($produtos as &$produto) {
        if (isset($promocoes[$produto['id']]) && strtolower(trim($promocoes[$produto['id']])) == 'sim') {
            $produto['preco_original'] = $produto['preco'];
            $produto['preco'] = $produto['preco'] * 0.90; // Aplica 10% de desconto 
        }
    }

    return $produtos;
}

?>