document.addEventListener('DOMContentLoaded', function () {
  const filterButtons = document.querySelectorAll('[data-filter-btn]');

  filterButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      const category = this.getAttribute('data-filter-value');
      const target = this.getAttribute('data-filter-target');
      const cards = document.querySelectorAll(target + ' .search-card');

      cards.forEach(function (card) {
        const cardCategory = card.getAttribute('data-category') || 'all';
        const matches = category === 'all' || cardCategory === category;
        card.style.display = matches ? '' : 'none';
      });

      filterButtons.forEach(function (btn) {
        const isActive = btn === button;
        btn.classList.toggle('active', isActive);
        btn.setAttribute('aria-pressed', String(isActive));
      });
    });
  });
});
