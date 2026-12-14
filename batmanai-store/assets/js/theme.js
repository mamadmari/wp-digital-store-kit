/**
 * BatmanAI Store — اسکریپت سبک قالب (بدون وابستگی).
 */
(function () {
    'use strict';

    var burger = document.querySelector('.bm-burger');
    var nav = document.getElementById('bm-nav');
    if (burger && nav) {
        burger.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    var header = document.getElementById('bm-header');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
})();
