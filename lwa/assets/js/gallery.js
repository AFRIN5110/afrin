document.addEventListener('DOMContentLoaded', function () {
  const lightbox = document.querySelector('#lightbox');
  const lightboxImage = document.querySelector('#lightboxImage');
  const lightboxCaption = document.querySelector('#lightboxCaption');

  document.querySelectorAll('[data-lightbox-image]').forEach(function (button) {
    button.addEventListener('click', function () {
      const image = this.getAttribute('data-lightbox-image');
      const caption = this.getAttribute('data-lightbox-caption');
      if (lightbox && lightboxImage) {
        lightboxImage.src = image;
        lightboxCaption.textContent = caption;
        lightbox.classList.add('show');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  if (lightbox) {
    lightbox.addEventListener('click', function (event) {
      if (event.target === lightbox) {
        lightbox.classList.remove('show');
        document.body.style.overflow = '';
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        lightbox.classList.remove('show');
        document.body.style.overflow = '';
      }
    });
  }
});
