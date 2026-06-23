document.addEventListener('DOMContentLoaded', function () {
  const headers = document.querySelectorAll('.js-dl-custom-header');
  const heroes = document.querySelectorAll('.dl-video-hero');

  if (heroes.length) {
    document.body.classList.add('dl-sow-has-video-hero');
  }

  function getScrollThreshold() {
    if (window.matchMedia('(max-width: 768px)').matches) {
      return Math.max(120, Math.round(window.innerHeight * 0.16));
    }
    return 80;
  }

  function updateHeaders() {
    const threshold = getScrollThreshold();

    headers.forEach(function (header) {
      if (window.scrollY > threshold) {
        header.classList.add('dl-custom-header--scrolled');
      } else {
        header.classList.remove('dl-custom-header--scrolled');
      }
    });
  }

  updateHeaders();
  window.addEventListener('scroll', updateHeaders, { passive: true });
  window.addEventListener('resize', updateHeaders, { passive: true });
});
