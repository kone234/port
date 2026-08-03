$(function () { 
  /* ========= 상세 Main 이미지 ========== */
  const targets = document.querySelectorAll('.mainCapImg');

  lenis.on('scroll', ({ scroll }) => {
    targets.forEach(target => {
      const rect = target.getBoundingClientRect();
      const triggerPoint = window.innerHeight * 0.8;

      if (rect.top < triggerPoint) {
        target.classList.add('play');
      } else {
        target.classList.remove('play');
      }
    });
  });
});