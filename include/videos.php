<?php

$clientesVideos = [
    'casa-gabi' => [
        'nome' => 'Casa Gabi',
        'videos' => [
            'aula-de-musica' => 'Aula de música — Asa Branca',
            'natal' => 'Natal na Casa Gabi',
            'primeiros-socorros' => 'Treinamento de primeiros socorros',
        ],
    ],
    'master-escritorios' => [
        'nome' => 'Master Escritórios',
        'videos' => [
            'holding' => 'Hospedar uma holding',
            'cliente-chegou-antes' => 'O cliente chegou antes',
            'escritorio-tradicional' => 'Manter um escritório tradicional',
        ],
    ],
    'optica-solares' => [
        'nome' => 'Óptica Solares',
        'videos' => [
            'infinity-3' => 'Infinity 3',
            'lentes-antirreflexo' => 'Lentes antirreflexo',
            'lentes-infinity' => 'Lentes Infinity',
        ],
    ],
];

$trabalhosVideos = [];
foreach ($clientesVideos as $clienteSlug => $cliente) {
    foreach ($cliente['videos'] as $videoSlug => $nomeVideo) {
        $trabalhosVideos[] = [
            'cliente' => $cliente['nome'],
            'nome' => $nomeVideo,
            'descricao' => '',
            'video' => 'videos/' . $clienteSlug . '/' . $videoSlug . '.mp4',
            'imagem' => 'img/videos/' . $clienteSlug . '/' . $videoSlug . '.webp',
        ];
    }
}

return $trabalhosVideos;
