<header>
    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top" aria-label="Navegação principal">
        <div class="container">
            <a class="navbar-brand" href="index.php" aria-label="Black Conteúdo Criativo — início">
                <img src="img/logo-nav.png" alt="Black Conteúdo Criativo" width="125" height="auto">
            </a>

            <button
                class="navbar-toggler d-lg-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Abrir menu"
            >
                <span class="navbar-menu-icon" aria-hidden="true">☰</span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                <ul class="navbar-nav align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="index.php" <?= $pagina === 'inicio' ? 'aria-current="page"' : '' ?>>Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="sobre.php" <?= $pagina === 'sobre' ? 'aria-current="page"' : '' ?>>Sobre a Black</a></li>
                    <li class="nav-item dropdown">
                        <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Serviços</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="servicos.php">Todos os serviços</a></li>
                            <?php foreach ($servicos as $menuSlug => $menuServico): ?>
                                <li><a class="dropdown-item" href="servicos.php?servico=<?= e($menuSlug) ?>"><?= e($menuServico['nome']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <!-- Projetos: oculto temporariamente enquanto a página é ajustada.
                    <li class="nav-item"><a class="nav-link" href="projetos.php" <?= $pagina === 'projetos' ? 'aria-current="page"' : '' ?>>Projetos</a></li>
                    -->
                    <li class="nav-item"><a class="btn btn-light rounded-pill fw-semibold px-3" href="contato.php" <?= $pagina === 'contato' ? 'aria-current="page"' : '' ?>>Fale com a Black</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
