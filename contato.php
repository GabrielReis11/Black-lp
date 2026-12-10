<?php
$pagina = 'contato';
$titulo = 'Fale com a Black';
$descricao = 'Escolha o assunto do seu projeto e converse pelo WhatsApp com quem vai cuidar dele.';
require __DIR__ . '/include/interna-topo.php';
?>
<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6"><section class="border rounded-4 h-100 p-4">
            <h2 class="h3">Design, Instagram e fotografia</h2>
            <p>Converse com Jéssica sobre seu perfil, um ensaio fotográfico ou a cobertura do seu evento.</p>
            <a class="btn-custom" href="<?= e(getWhatsLink($jessica)) ?>">Falar com Jéssica pelo WhatsApp</a>
        </section></div>
        <div class="col-md-6"><section class="border rounded-4 h-100 p-4">
            <h2 class="h3">Sites e vídeos</h2>
            <p>Converse com Gabriel sobre seu site, uma gravação ou a edição do seu vídeo.</p>
            <a class="btn-custom" href="<?= e(getWhatsLink($contatoGabriel)) ?>">Falar com Gabriel pelo WhatsApp</a>
        </section></div>
    </div>
</div>
<?php require __DIR__ . '/include/interna-fim.php'; ?>
