(() => {
    const header = document.querySelector('[data-header]');
    const updateHeader = () => {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 18);
    };
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    const lightbox = document.querySelector('[data-lightbox]');
    const lightboxImage = document.querySelector('[data-lightbox-image]');

    const closeLightbox = () => {
        if (!lightbox || !lightboxImage) return;
        lightbox.hidden = true;
        lightboxImage.src = '';
        document.body.classList.remove('has-lightbox');
    };

    document.querySelectorAll('[data-gallery-open]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!lightbox || !lightboxImage) return;
            lightboxImage.src = button.dataset.galleryOpen || '';
            lightbox.hidden = false;
            document.body.classList.add('has-lightbox');
        });
    });

    document.querySelectorAll('[data-lightbox-close]').forEach((button) => {
        button.addEventListener('click', closeLightbox);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && lightbox && !lightbox.hidden) {
            closeLightbox();
        }
    });
})();
