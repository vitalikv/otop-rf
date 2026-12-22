(function () {
    const viewer = document.getElementById('image-viewer');
    if (!viewer || !viewer.showModal) return;

    const fullImage = viewer.querySelector('img');
    const close = viewer.querySelector('button');
    close.addEventListener('click', () => viewer.close());
    viewer.addEventListener('click', event => {
        if (event.target === viewer) viewer.close();
    });

    document.querySelectorAll('.v_opis_2 img').forEach(image => {
        if (image.closest('a')) return;
        function enableZoom() {
            if (image.naturalWidth <= 550 && image.naturalHeight <= 500 && image.naturalWidth <= image.width) return;
            image.tabIndex = 0;
            image.classList.add('zoomable');
            image.setAttribute('role', 'button');
            image.setAttribute('aria-label', image.alt ? 'Увеличить — ' + image.alt : 'Увеличить изображение');
            image.addEventListener('click', () => {
                fullImage.src = image.currentSrc || image.src;
                fullImage.alt = image.alt;
                viewer.showModal();
            });
            image.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    image.click();
                }
            });
        }
        if (image.complete) enableZoom();
        else image.addEventListener('load', enableZoom, { once: true });
    });
})();
