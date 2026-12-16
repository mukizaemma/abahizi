/* Story pop-ups (Meet the Heroines / Transform) and the partner quote slider. Loaded on every page. */
(function () {
    'use strict';

    function initStoryDialogs() {
        document.querySelectorAll('[data-lh-story-open]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var dlg = document.getElementById(btn.getAttribute('data-lh-story-open'));
                if (!dlg) {
                    return;
                }
                if (typeof dlg.showModal === 'function') {
                    dlg.showModal();
                } else {
                    dlg.setAttribute('open', '');
                }
                document.documentElement.classList.add('lh-story-open');
            });
        });

        document.querySelectorAll('.lh-story-dialog').forEach(function (dlg) {
            function close() {
                if (typeof dlg.close === 'function') {
                    dlg.close();
                } else {
                    dlg.removeAttribute('open');
                    document.documentElement.classList.remove('lh-story-open');
                }
            }
            dlg.addEventListener('close', function () {
                document.documentElement.classList.remove('lh-story-open');
            });
            dlg.addEventListener('click', function (e) {
                if (e.target === dlg) {
                    close();
                }
            });
            dlg.querySelectorAll('[data-lh-story-close]').forEach(function (c) {
                c.addEventListener('click', close);
            });
        });
    }

    function initQuoteSliders() {
        document.querySelectorAll('[data-lh-quotes]').forEach(function (root) {
            var track = root.querySelector('[data-lh-quotes-track]');
            var slides = track ? Array.prototype.slice.call(track.children) : [];
            var dots = Array.prototype.slice.call(root.querySelectorAll('[data-lh-quotes-dot]'));
            var prev = root.querySelector('[data-lh-quotes-prev]');
            var next = root.querySelector('[data-lh-quotes-next]');
            if (!track || slides.length < 2) {
                return;
            }

            var current = 0;
            var timer = null;
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            function go(i, smooth) {
                current = (i + slides.length) % slides.length;
                track.scrollTo({ left: current * track.clientWidth, behavior: smooth === false || reduce ? 'auto' : 'smooth' });
                mark();
            }

            function mark() {
                dots.forEach(function (d, i) {
                    d.classList.toggle('is-active', i === current);
                    d.setAttribute('aria-current', i === current ? 'true' : 'false');
                });
                slides.forEach(function (s, i) {
                    s.setAttribute('aria-hidden', i === current ? 'false' : 'true');
                });
            }

            function start() {
                if (reduce) {
                    return;
                }
                stop();
                timer = window.setInterval(function () {
                    go(current + 1);
                }, 8000);
            }

            function stop() {
                if (timer) {
                    window.clearInterval(timer);
                    timer = null;
                }
            }

            if (prev) {
                prev.addEventListener('click', function () { go(current - 1); start(); });
            }
            if (next) {
                next.addEventListener('click', function () { go(current + 1); start(); });
            }
            dots.forEach(function (d, i) {
                d.addEventListener('click', function () { go(i); start(); });
            });

            // keep the active dot in step with manual swiping
            var scrollTick = null;
            track.addEventListener('scroll', function () {
                window.clearTimeout(scrollTick);
                scrollTick = window.setTimeout(function () {
                    var w = track.clientWidth || 1;
                    var i = Math.round(track.scrollLeft / w);
                    if (i !== current) {
                        current = Math.max(0, Math.min(slides.length - 1, i));
                        mark();
                    }
                }, 80);
            }, { passive: true });

            root.addEventListener('mouseenter', stop);
            root.addEventListener('mouseleave', start);
            root.addEventListener('focusin', stop);
            root.addEventListener('focusout', start);

            mark();
            start();
        });
    }

    function boot() {
        initStoryDialogs();
        initQuoteSliders();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
