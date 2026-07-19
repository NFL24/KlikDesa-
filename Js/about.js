document.addEventListener('DOMContentLoaded', () => {
  const headers = document.querySelectorAll('.accordion-header');

  headers.forEach(header => {
    header.addEventListener('click', () => {
      const activeHeader = document.querySelector('.accordion-header.active');
      if (activeHeader && activeHeader !== header) {
        activeHeader.classList.remove('active');
        activeHeader.nextElementSibling.style.maxHeight = null;
        activeHeader.nextElementSibling.classList.remove('active');
      }

      header.classList.toggle('active');
      const content = header.nextElementSibling;

      if (header.classList.contains('active')) {
        content.classList.add('active');
        content.style.maxHeight = content.scrollHeight + "px";
      } else {
        content.classList.remove('active');
        content.style.maxHeight = null;
      }
    });
  });
});
