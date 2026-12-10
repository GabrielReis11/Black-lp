// O destino GA4 é configurado pela tag Google publicada no GTM.
window.blackTrackEvent = function (name, parameters) {
    window.dataLayer = window.dataLayer || [];
    function gtag() {
        window.dataLayer.push(arguments);
    }
    gtag('event', name, { ...parameters, send_to: 'G-CZS88LNDE4' });
};

document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[data-portfolio-service]');
        if (!link) return;
        window.blackTrackEvent('portfolio_click', {
            service_name: link.dataset.portfolioService,
            client_name: link.dataset.portfolioClient,
            link_url: link.href,
            link_text: link.textContent.trim(),
            transport_type: 'beacon'
        });
    });

    document.querySelectorAll('video').forEach(function (video) {
        let started = false;
        let completed = false;
        const milestones = new Set();

        function trackVideo(name, percent) {
            window.blackTrackEvent(name, {
                video_title: video.dataset.videoTitle || '',
                client_name: video.dataset.videoClient || '',
                video_url: video.currentSrc || video.src,
                video_provider: 'self_hosted',
                video_duration: Math.round(video.duration || 0),
                video_current_time: Math.round(video.currentTime || 0),
                video_percent: percent
            });
        }

        video.addEventListener('emptied', function () {
            started = false;
            completed = false;
            milestones.clear();
        });

        video.addEventListener('playing', function () {
            if (started) return;
            started = true;
            trackVideo('video_start', 0);
        });

        video.addEventListener('timeupdate', function () {
            if (!started || video.seeking || !Number.isFinite(video.duration) || video.duration <= 0) return;
            const percent = video.currentTime / video.duration * 100;
            [25, 50, 75].forEach(function (milestone) {
                if (percent >= milestone && !milestones.has(milestone)) {
                    milestones.add(milestone);
                    trackVideo('video_progress', milestone);
                }
            });
        });

        video.addEventListener('ended', function () {
            if (completed) return;
            completed = true;
            trackVideo('video_complete', 100);
        });
    });
});
