(() => {
  'use strict';
  document.querySelectorAll('.umami img').forEach((image) => {
    image.addEventListener('error', () => image.closest('.umami-card__image, .umami-hero__media')?.classList.add('is-missing'), { once: true });
  });
  document.querySelectorAll('.umami-nav__toggle').forEach((button) => {
    button.addEventListener('click', () => {
      const nav = button.closest('.umami-header, .umami-nav');
      const expanded = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', String(!expanded));
      nav?.classList.toggle('is-open', !expanded);
    });
  });
})();
