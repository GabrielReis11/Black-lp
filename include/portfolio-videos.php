<?php
$videosPorCliente = [];
foreach ($servico['trabalhos'] as $trabalho) {
    $videosPorCliente[$trabalho['cliente']][] = $trabalho;
}
?>
<div class="portfolio-videos">
    <div class="reel-clientes mb-4" role="group" aria-label="Escolher cliente" hidden>
        <?php foreach (array_keys($videosPorCliente) as $indiceCliente => $nomeCliente): ?>
            <button type="button" class="reel-cliente" aria-controls="reels-cliente-<?= $indiceCliente ?>" aria-pressed="false">
                <?= e($nomeCliente) ?>
            </button>
        <?php endforeach; ?>
    </div>
    <?php foreach (array_keys($videosPorCliente) as $indiceCliente => $nomeCliente): ?>
        <section class="portfolio-videos-cliente" id="reels-cliente-<?= $indiceCliente ?>" aria-labelledby="reels-titulo-<?= $indiceCliente ?>">
            <h2 class="h3 fw-bold mb-4" id="reels-titulo-<?= $indiceCliente ?>"><?= e($nomeCliente) ?></h2>
            <div class="row g-4">
                <?php foreach ($videosPorCliente[$nomeCliente] as $video): ?>
                    <div class="col-lg-4 col-md-6">
                        <article class="trabalho-card rounded-4 h-100">
                            <a
                                class="reel-capa"
                                href="<?= e($video['video']) ?>"
                                data-reel
                                data-titulo="<?= e($nomeCliente . ' — ' . $video['nome']) ?>"
                                data-video-title="<?= e($video['nome']) ?>"
                                data-video-client="<?= e($nomeCliente) ?>"
                                aria-label="<?= e('Assistir ' . $video['nome'] . ' — ' . $nomeCliente) ?>"
                            >
                                <img src="<?= e($video['imagem']) ?>" width="720" height="1280" alt="" loading="lazy">
                                <span class="reel-play" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                            </a>
                            <div class="trabalho-card-conteudo">
                                <h3 class="mb-0"><?= e($video['nome']) ?></h3>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<div class="modal fade reel-modal" id="reelModal" tabindex="-1" aria-labelledby="reelModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-black text-white">
            <div class="modal-header border-0">
                <h2 class="modal-title fs-6" id="reelModalTitle"></h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar vídeo"></button>
            </div>
            <div class="modal-body pt-0">
                <video controls playsinline preload="none" aria-label="Reprodução do Reel"></video>
                <p class="reel-erro mt-3 mb-0" role="alert" hidden>Não foi possível reproduzir o vídeo. <a class="text-white text-decoration-underline" href="#">Abrir o arquivo</a></p>
            </div>
        </div>
    </div>
</div>
<script src="include/portfolio-videos.js" defer></script>
