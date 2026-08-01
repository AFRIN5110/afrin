document.addEventListener('DOMContentLoaded', function () {

  document.querySelectorAll('[data-modal-title]').forEach(function (button) {
    button.addEventListener('click', function () {
      const title = button.getAttribute('data-modal-title');
      const bodyText = button.getAttribute('data-modal-body');
      const modalTitle = document.querySelector('#detailModal .modal-title');
      const modalBody = document.querySelector('#detailModal .modal-body');
      if (modalTitle && modalBody) {
        modalTitle.textContent = title;
        modalBody.innerHTML = bodyText;
      }
    });
  });


});
