<?php

require_once __DIR__ . '/infos.php';

$logosPorPerfil = array_column($logos, null, 'instagram');
$clientesDesign = [
    '@masterescritorios' => [
        'nome' => 'Master Escritórios',
        'cor_capa' => '#104f9e',
    ],
    '@psicologo.luizfernando.nunes' => [
        'nome' => 'Psicólogo Luiz Fernando',
    ],
    '@raquelvalenca.psi' => [
        'nome' => 'Psicóloga Raquel Valença',
        'cor_capa' => '#f6c657',
    ],
    '@rdc.radservice' => [
        'nome' => 'RDC Rad Service',
    ],
    '@thallita.psicoinfantil' => [
        'nome' => 'Thallita Torres',
    ],
    '@luizehess' => [
        'nome' => 'Luize Hess',
        'cor_capa' => '#052148',
    ],
    '@grupomti.manutencoes' => [
        'nome' => 'Grupo MTI',
        'preencher_capa' => true,
    ],
    '@opticasolares.aju' => [
        'nome' => 'Óptica Solares',
        'cor_capa' => '#19202a',
        'preencher_capa' => true,
    ],
    '@regiani.advogada' => [
        'nome' => 'Regiani Abreu',
    ],
];

$trabalhosDesign = [];
foreach ($clientesDesign as $perfil => $cliente) {
    $logo = $logosPorPerfil[$perfil] ?? [];
    $trabalhosDesign[] = $cliente + [
        'descricao' => '',
        'imagem' => $logo['src'] ?? '',
        'url' => $logo['url'] ?? '',
        'acao' => 'Ver perfil no Instagram',
    ];
}

return [
    'design' => [
        'nome' => 'Design para redes sociais',
        'descricao' => 'Posts e carrosséis que levam a identidade da sua marca para o feed.',
        'responsavel' => 'Jéssica',
        'icone' => 'palette',
        'trabalhos' => $trabalhosDesign,
    ],
    'gestao-de-instagram' => [
        'nome' => 'Gestão de Instagram',
        'descricao' => 'Do calendário de pautas à análise das publicações, Jéssica acompanha o conteúdo e o ritmo do seu perfil.',
        'responsavel' => 'Jéssica',
        'icone' => 'instagram',
        'trabalhos' => [
            [
                'nome' => 'Master Escritórios',
                'descricao' => 'Conteúdo para o Instagram com linguagem e pautas pensadas para o público da marca.',
                'imagem' => 'img/logos/MASTER-ESCRITORIOS.png',
                'url' => 'https://www.instagram.com/masterescritorios',
                'acao' => 'Ver perfil no Instagram',
            ],
        ],
    ],
    'fotografia' => [
        'nome' => 'Fotografia',
        'descricao' => 'Imagens que contam histórias de pessoas e marcas, dos retratos aos momentos espontâneos.',
        'responsavel' => 'Jéssica',
        'icone' => 'camera',
        'trabalhos' => [
            [
                'nome' => 'Chá de Fralda da Sara',
                'descricao' => '',
                'imagem' => 'https://images.pixieset.com/059169621/2c28377ecd1c87fe9c252e5e5194fc36-xlarge.jpeg',
                'url' => 'https://blackconteudocriativo.pixieset.com/chadasara-1/',
                'acao' => 'Ver galeria',
                'preencher_capa' => true,
            ],
            [
                'nome' => 'Os Bitous – Feira do Empreendedor/SE',
                'descricao' => '',
                'imagem' => 'https://images.pixieset.com/459493421/20a51976f93c97494a7488ad352272d7-xlarge.jpeg',
                'url' => 'https://blackconteudocriativo.pixieset.com/osbittousfeiradoempreendedorse1110/',
                'acao' => 'Ver galeria',
                'preencher_capa' => true,
            ],
            [
                'nome' => 'Ensaio Adv. Nathalie Marques',
                'descricao' => '',
                'imagem' => 'https://images.pixieset.com/630729221/56e80db9f566dde400fcdcd36d5380df-xlarge.jpeg',
                'url' => 'https://blackconteudocriativo.pixieset.com/nathaliemarques/',
                'acao' => 'Ver galeria',
                'preencher_capa' => true,
            ],
        ],
    ],
    'criacao-de-sites' => [
        'nome' => 'Criação de sites',
        'descricao' => 'Sites institucionais e landing pages que apresentam seu trabalho e ajudam o visitante a entrar em contato.',
        'responsavel' => 'Gabriel',
        'icone' => 'window',
        'trabalhos' => [
            [
                'nome' => 'Dra. Emily Ricaldi',
                'descricao' => '',
                'imagem' => 'img/sites/dra-emily-ricaldi.webp',
                'url' => 'https://urologistaemily.com/',
                'acao' => 'Visitar site',
            ],
            [
                'nome' => 'Dra. Diandra Carvalhal',
                'descricao' => '',
                'imagem' => 'img/sites/dra-diandra-carvalhal.webp',
                'url' => 'https://dradiandraurologia.com.br/',
                'acao' => 'Visitar site',
            ],
            [
                'nome' => 'Coop Humanizar',
                'descricao' => '',
                'imagem' => 'img/sites/coop-humanizar.webp',
                'url' => 'https://coophumanizar.coop.br/',
                'acao' => 'Visitar site',
            ],
            [
                'nome' => 'Psicóloga Raquel Valença',
                'descricao' => '',
                'imagem' => 'img/sites/psicologa-raquel-valenca.webp',
                'url' => 'https://psicologaraquelvalenca.com.br/',
                'acao' => 'Visitar site',
            ],
        ],
    ],
    'producao-de-videos' => [
        'nome' => 'Produção de Vídeos',
        'descricao' => 'Captação e edição para apresentar sua marca em movimento, da escolha das cenas ao corte final.',
        'responsavel' => 'Gabriel',
        'icone' => 'camera-reels',
        'trabalhos' => require __DIR__ . '/videos.php',
    ],
];
