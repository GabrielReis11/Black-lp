<?php
require_once __DIR__ . '/include/infos.php';
$servicos = require __DIR__ . '/include/servicos.php';
$slug = $_GET['servico'] ?? null;
$servico = is_string($slug) ? ($servicos[$slug] ?? null) : null;
$usaCartaoDesign = $slug === 'design';
$usaCartaoSite = $slug === 'criacao-de-sites';
$usaCartaoPortfolio = $usaCartaoDesign || $usaCartaoSite || $slug === 'fotografia';
$colunaTrabalho = match ($slug) {
    'design' => 'col-lg-3 col-md-6',
    'fotografia' => 'col-lg-4 col-md-6',
    'criacao-de-sites' => 'col-md-6',
    default => 'col-lg-6',
};
$classeTrabalhos = match ($slug) {
    'fotografia' => 'trabalhos-fotografia',
    'criacao-de-sites' => 'trabalhos-sites',
    default => '',
};
$tituloTrabalhos = match ($slug) {
    'fotografia' => 'Galerias de fotografia',
    'criacao-de-sites' => 'Sites desenvolvidos',
    default => 'Trabalhos realizados',
};
$invalido = $slug !== null && !$servico;
if ($invalido) {
    http_response_code(404);
}
$titulo = $invalido ? 'Serviço não encontrado' : ($servico['nome'] ?? 'Serviços');
$descricao = $servico['descricao'] ?? 'Conheça os serviços de design, gestão de Instagram, fotografia, sites e vídeo da Black Conteúdo Criativo.';
$plugins = ['particles' => true];
if ($servico) {
    $pessoa = $servico['responsavel'];
    $contato = $pessoa === 'Gabriel' ? $gabriel : $jessica;
    $contato['whatsapp']['mensagem'] = "Olá! Gostaria de conversar sobre " . $servico['nome'] . ".";
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <?php require __DIR__ . '/include/gtm-head.php'; ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Black Conteúdo Criativo</title>
    <meta name="description" content="<?= e($descricao) ?>">
    <link rel="icon" href="<?= e($site_config['favicon']) ?>">
    <?php require __DIR__ . '/include/cdns.php'; ?>
    <link rel="stylesheet" href="style/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<?php require __DIR__ . '/include/gtm-body.php'; ?>
<?php $pagina = 'servicos'; require __DIR__ . '/include/menu.php'; ?>
<main class="flex-grow-1">
    <?php require __DIR__ . '/include/cabecalho-interno.php'; ?>
    <div class="container py-5">
        <?php if (!$servico): ?>
            <div class="row g-4 justify-content-center">
                <?php foreach ($servicos as $chave => $item): ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="catalogo-card position-relative rounded-4 h-100 p-4 p-lg-5">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <i class="bi bi-<?= e($item['icone']) ?> fs-2" aria-hidden="true"></i>
                                <i class="bi bi-arrow-up-right fs-4" aria-hidden="true"></i>
                            </div>
                            <h2 class="h3 fw-bold"><a class="stretched-link" href="?servico=<?= e($chave) ?>"><?= e($item['nome']) ?></a></h2>
                            <p class="mb-0"><?= e($item['descricao']) ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <?php if ($slug === 'producao-de-videos' && $servico['trabalhos']): ?>
                <?php require __DIR__ . '/include/portfolio-videos.php'; ?>
            <?php elseif ($servico['trabalhos']): ?>
                <section aria-labelledby="trabalhos"<?= $classeTrabalhos ? ' class="' . e($classeTrabalhos) . '"' : '' ?>>
                    <h2 id="trabalhos" class="fw-bold mb-4"><?= e($tituloTrabalhos) ?></h2>
                    <div class="row g-4">
                        <?php foreach ($servico['trabalhos'] as $trabalho): ?>
                            <div class="<?= $colunaTrabalho ?>">
                                <article class="rounded-4 <?= $usaCartaoPortfolio ? 'trabalho-card h-100' : 'border p-4' ?>"
                                    <?php if ($usaCartaoPortfolio && isset($trabalho['cor_capa'])): ?>
                                        style="--trabalho-card-cor-capa: <?= e($trabalho['cor_capa']) ?>"
                                    <?php endif; ?>
                                    <?php if ($usaCartaoPortfolio && !empty($trabalho['preencher_capa'])): ?>
                                        data-capa-preenchida
                                    <?php endif; ?>
                                >
                                    <?php if (!empty($trabalho['video'])): ?>
                                        <video class="w-100 <?= $usaCartaoPortfolio ? 'd-block' : 'mb-3' ?>" controls preload="metadata" src="<?= e($trabalho['video']) ?>"></video>
                                    <?php elseif (!empty($trabalho['imagem'])): ?>
                                        <img class="<?= $usaCartaoPortfolio ? 'trabalho-card-capa' : 'rounded mb-3' ?>" src="<?= e($trabalho['imagem']) ?>" width="150" alt="" loading="lazy">
                                    <?php endif; ?>
                                    <div class="trabalho-card-conteudo">
                                        <h3 class="h4"><?= e($trabalho['nome']) ?></h3>
                                        <?php if ($trabalho['descricao'] !== ''): ?>
                                            <p><?= e($trabalho['descricao']) ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($trabalho['url'])): ?>
                                            <a
                                                class="<?= $usaCartaoPortfolio ? 'btn-custom rounded-pill' : 'text-decoration-underline' ?><?= $usaCartaoSite ? ' stretched-link' : '' ?>"
                                                href="<?= e($trabalho['url']) ?>"
                                                data-portfolio-service="<?= e($slug) ?>"
                                                data-portfolio-client="<?= e($trabalho['nome']) ?>"
                                                <?php if ($usaCartaoDesign): ?>
                                                    aria-label="<?= e('Instagram de ' . $trabalho['nome']) ?>"
                                                <?php elseif ($usaCartaoPortfolio): ?>
                                                    aria-label="<?= e($trabalho['acao'] . ' — ' . $trabalho['nome']) ?>"
                                                <?php endif; ?>
                                            >
                                                <?= $usaCartaoDesign ? 'Instagram' : e($trabalho['acao']) ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
            <section class="<?= $servico['trabalhos'] ? 'mt-5' : '' ?>">
                <h2 class="h3 fw-bold"><?= $servico['trabalhos'] ? 'Vamos conversar sobre seu projeto?' : 'Quer conhecer projetos de ' . e($pessoa) . '?' ?></h2>
                <a class="btn-custom mt-2" href="<?= e(getWhatsLink($contato)) ?>">Falar com <?= e($pessoa) ?> pelo WhatsApp</a>
            </section>
        <?php endif; ?>
    </div>
<?php require __DIR__ . '/include/interna-fim.php'; ?>
