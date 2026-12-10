<?php
$pagina = 'sobre';
$titulo = 'Sobre a Black';
$descricao = 'Na Black Conteúdo Criativo, Jéssica e Gabriel trabalham juntos para apresentar marcas no Instagram, em sites e em vídeo.';
require __DIR__ . '/include/interna-topo.php';
?>
<div class="container py-5">
    <section class="row align-items-center g-4 g-lg-5 mb-5" aria-labelledby="sobre-empresa">
        <div class="col-12 col-md-6">
            <img class="img-fluid w-100 rounded-4" src="img/sobre-black.jpg" width="1440" height="1524" alt="Gabriel e Jéssica juntos, com equipamentos de gravação em mãos">
        </div>
        <div class="col-12 col-md-6">
            <h2 id="sobre-empresa" class="fw-bold mb-3">Nossa história</h2>
            <p>A história da Black começa com a Jéssica e seu trabalho com redes sociais. Desde 2020, ela desenha para marcas e profissionais que precisam explicar, em um post, algo que conhecem de perto no dia a dia. Ao criar para uma psicóloga, uma consultora ou um escritório, muda o vocabulário, muda o ritmo e muda até o que merece aparecer na imagem. Foi desse cuidado com as diferenças que nasceu a Black Conteúdo Criativo.</p>
            <p>O design foi o ponto de partida. Para decidir o que colocar numa arte, era preciso entender o que os clientes daquela marca perguntavam, como ela costumava responder e o que uma imagem sozinha deixava de contar. Esse olhar atravessa o trabalho da Jéssica até hoje, da escolha das pautas à criação dos carrosséis e à leitura dos resultados no Instagram.</p>
            <p>Com o Gabriel, essa história ganhou espaço também nos sites e nos vídeos. Há trabalhos que ficam mais claros quando a gente filma as mãos de quem faz. Outros pedem uma página em que o visitante possa ver exemplos com calma, conhecer a equipe e encontrar o contato certo. É aí que a captação, a edição e o desenvolvimento de sites se encontram com o design.</p>
            <p class="mb-0">Hoje, você pode contar com a Black para criar suas peças, cuidar do Instagram, desenvolver um site ou produzir um vídeo. A essência continua na conversa de perto: quem ouve sua história é também quem vai desenhar, planejar, programar ou filmar com você.</p>
        </div>
    </section>
    <div class="row g-4">
        <div class="col-md-6">
            <article class="equipe-card h-100 d-flex flex-column align-items-center text-center rounded-4 p-4">
                <span class="retrato-jessica mb-4">
                    <img src="img/foto-jessica.jpeg" width="160" height="160" alt="Jéssica Souza">
                </span>
                <h2 class="fw-bold">Jéssica Souza</h2>
                <p class="mb-4">Jéssica é fundadora e diretora criativa da Black. Formada em Análise e Desenvolvimento de Sistemas, cursa um MBA em Marketing e trabalha com estratégia de conteúdo e design para redes sociais desde 2020. Na Black, ela planeja como cada marca se apresenta ao público. Esse cuidado com a identidade da marca orienta tanto as escolhas de design quanto o que Jéssica busca registrar nos ensaios fotográficos e na cobertura de eventos.</p>
                <a class="btn-custom" href="<?= e(getWhatsLink($jessica)) ?>">Falar com Jéssica</a>
            </article>
        </div>
        <div class="col-md-6">
            <article class="equipe-card h-100 d-flex flex-column align-items-center text-center rounded-4 p-4">
                <img class="rounded-circle object-fit-cover mb-4" src="<?= e($gabriel['foto']) ?>" width="160" height="160" alt="<?= e($gabriel['nome']) ?>">
                <h2 class="fw-bold"><?= e($gabriel['nome']) ?></h2>
                <p class="mb-4">Formado em Engenharia Mecatrônica e em Análise e Desenvolvimento de Sistemas, Gabriel trabalha com programação desde 2020. Na Black, desenvolve sites institucionais e landing pages que apresentam o trabalho de cada cliente. Ampliou sua atuação para o audiovisual com a captação e a edição de vídeos, acompanhando cada produção da gravação ao corte final.</p>
                <a class="btn-custom" href="<?= e(getWhatsLink($contatoGabriel)) ?>">Falar com Gabriel</a>
            </article>
        </div>
    </div>
</div>
<?php require __DIR__ . '/include/interna-fim.php'; ?>
