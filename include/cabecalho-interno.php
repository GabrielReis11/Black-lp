<header class="position-relative overflow-hidden bg-black text-white py-5">
    <div id="particles-js" class="position-absolute top-0 start-0 w-100 h-100 pe-none" aria-hidden="true"></div>
    <div class="container position-relative pt-5">
        <?php if ($pagina === 'servicos'): ?>
            <a class="text-white text-decoration-underline d-inline-block mb-3" href="<?= $slug === null ? 'index.php' : 'servicos.php' ?>"><?= $slug === null ? 'Início' : 'Todos os serviços' ?></a>
        <?php endif; ?>
        <h1 class="display-4 fw-bold"><?= e($titulo) ?></h1>
        <?php if (empty($invalido)): ?>
            <p class="lead col-lg-8 mb-0"><?= e($descricao) ?></p>
        <?php endif; ?>
    </div>
</header>
