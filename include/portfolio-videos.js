document.addEventListener('DOMContentLoaded', function () {
    const clientSelector = document.querySelector('.reel-clientes');
    if (clientSelector) {
        const buttons = clientSelector.querySelectorAll('button');
        function selectClient(selectedButton) {
            buttons.forEach(function (button) {
                const selected = button === selectedButton;
                button.setAttribute('aria-pressed', String(selected));
                document.getElementById(button.getAttribute('aria-controls')).hidden = !selected;
            });
        }

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                const changed = button.getAttribute('aria-pressed') !== 'true';
                selectClient(button);
                if (changed) {
                    window.blackTrackEvent?.('select_client', {
                        client_name: button.textContent.trim(),
                        service_name: 'producao-de-videos'
                    });
                }
            });
        });
        selectClient(buttons[0]);
        clientSelector.hidden = false;
    }

    const modalElement = document.getElementById('reelModal');
    if (!modalElement || !window.bootstrap) return;

    const modal = new bootstrap.Modal(modalElement);
    const player = modalElement.querySelector('video');
    const title = document.getElementById('reelModalTitle');
    const error = modalElement.querySelector('.reel-erro');
    let trigger;

    document.querySelectorAll('[data-reel]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            trigger = link;
            title.textContent = link.dataset.titulo;
            error.hidden = true;
            error.querySelector('a').href = link.href;
            player.poster = link.querySelector('img').src;
            player.dataset.videoTitle = link.dataset.videoTitle;
            player.dataset.videoClient = link.dataset.videoClient;
            player.src = link.href;
            modal.show();
        });
    });

    modalElement.addEventListener('shown.bs.modal', function () {
        player.play().catch(function () {
            // Os controles permitem iniciar a reprodução quando o navegador exige outro clique.
        });
    });

    player.addEventListener('error', function () {
        error.hidden = false;
    });

    modalElement.addEventListener('hide.bs.modal', function () {
        player.pause();
    });

    modalElement.addEventListener('hidden.bs.modal', function () {
        player.removeAttribute('src');
        player.load();
        trigger?.focus();
    });
});
