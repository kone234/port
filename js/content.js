$(function () {
  /* ========= MENU CLICK ========== */
  $('.menu').on('click', function () {
    const id = $(this).data('target');
    const $el = $('#' + id);
    if ($el.length) lenis.scrollTo($el[0], { offset: -80, duration: 2 });
  });

  /* ========= SCROLL TEXT ========== */
  const $text = $('.scrollText');
  const nodes = $text.contents();
  $text.empty();

  nodes.each(function () {
    if (this.nodeType === 3) {
      [...this.textContent].forEach(ch => {
        $text.append(
          $('<span class="char">').text(ch === ' ' ? '\u00A0' : ch)
        );
      });
    } else if (this.nodeName === 'BR') {
      $text.append('<br>');
    }
  });

  const charsArr = $text.find('.char').toArray();
  const textTop = $text.offset().top;

  function scrollTextAnimate(scroll) {
    const wH = window.innerHeight;

    let prog = (scroll + wH - textTop) / (wH * 0.9);
    prog = Math.max(0, Math.min(1, prog));

    const vis = prog * charsArr.length;

    charsArr.forEach((el, i) => {
      const lp = Math.min(1, vis - i);
      el.style.opacity = i < vis ? 0.15 + 0.85 * lp : 0.15;
    });
  }


  /* ========= SKILL BARS ========== */
  let skillDone = false;
  const skillEl = document.querySelector('.skillCard');

  if (skillEl) {
    new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting && !skillDone) {
        skillDone = true;

        document.querySelectorAll('.sitem').forEach(item => {
          item.querySelector('.sfill').style.width =
            item.dataset.pct + '%';
        });
      }
    }, { threshold: 0.3 }).observe(skillEl);
  }


  /* ========= WORKS FILTER ========== */
  $('.filterBtn').on('click', function () {
    const filter = $(this).data('filter');

    $('.filterBtn').removeClass('active');
    $(this).addClass('active');

    $('.wCont').each(function () {
      const cats = $(this).data('category') || '';
      const match = filter === 'all' || cats.split(' ').includes(filter);
      $(this).css('display', match ? '' : 'none');
    });
  });


  /* ========= LENIS SCROLL ========== */
  lenis.on('scroll', ({ scroll }) => {
    scrollTextAnimate(scroll);
  });

});