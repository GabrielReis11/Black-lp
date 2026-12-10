<?php
$pagina = 'projetos';
$titulo = 'Projetos';
$descricao = 'Conheça os clientes da Black e veja o trabalho que fizemos para cada marca.';
require __DIR__ . '/include/interna-topo.php';
?>
<div class="container py-5">
    <div class="row g-4">
        <?php foreach ($servicos as $chave => $item): ?>
            <?php foreach ($item['trabalhos'] as $trabalho): ?>
                <div class="col-md-6"><article class="border rounded-4 p-4 h-100">
                    <?php if (!empty($trabalho['video'])): ?>
                        <video class="projeto-reel mb-3" controls playsinline preload="none" poster="<?= e($trabalho['imagem'] ?? '') ?>" src="<?= e($trabalho['video']) ?>" data-video-title="<?= e($trabalho['nome']) ?>" data-video-client="<?= e($trabalho['cliente'] ?? '') ?>"></video>
                    <?php elseif (!empty($trabalho['imagem'])): ?>
                        <img class="rounded mb-3" src="<?= e($trabalho['imagem']) ?>" width="150" alt="">
                    <?php endif; ?>
                    <p class="mb-2"><a class="text-decoration-underline" href="servicos.php?servico=<?= e($chave) ?>"><?= e($item['nome']) ?></a></p>
                    <h2 class="h3"><?= e($trabalho['nome']) ?></h2>
                    <?php if ($trabalho['descricao'] !== ''): ?>
                        <p><?= e($trabalho['descricao']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($trabalho['url'])): ?>
                        <a class="btn-custom" href="<?= e($trabalho['url']) ?>" data-portfolio-service="<?= e($chave) ?>" data-portfolio-client="<?= e($trabalho['nome']) ?>"><?= e($trabalho['acao']) ?></a>
                    <?php endif; ?>
                </article></div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/include/interna-fim.php'; ?>
