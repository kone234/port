$(function () {
    /* ========= LENIS ========== */
    const lenis = new Lenis({
        duration: 2.4,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smooth: true,
        smoothTouch: false
    });
    function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
    requestAnimationFrame(raf);
    window.lenis = lenis;
    
    /* ========= REVEAL ========== */
    const revealItems = [];

    $('.reveal').each(function () {
        revealItems.push({
        el: this,
        top: $(this).offset().top
        });
    });

    function revealCheck(scroll) {
        const windowH = window.innerHeight;

        revealItems.forEach(item => {
        if (!item.el.classList.contains('show') &&
            scroll + windowH * 0.85 > item.top) {
            item.el.classList.add('show');
        }
        });
    }

    function updateRevealPositions() {
        revealItems.forEach(item => {
        item.top = $(item.el).offset().top;
        });
    }

    $(window).on('resize', updateRevealPositions);

    
    /* ========= TOP BUTTON ========== */
    lenis.on('scroll', ({ scroll }) => {
        revealCheck(scroll);
        scroll > 400
        ? $('#topBtn').addClass('show')
        : $('#topBtn').removeClass('show');        
    });

    $('#topBtn').on('click', function () {
        lenis.scrollTo(0, { duration: 2 });
    });

});