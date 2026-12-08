/* FK Labs BD – public site behaviour */
(function () {
    'use strict';
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
    var root = document.documentElement;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    var animOn = root.classList.contains('anim') && !reduced;
    var hasGsap = !!(window.gsap && window.ScrollTrigger);
    var useMotion = animOn && hasGsap;
    var lenis = null;

    if (!useMotion) { root.classList.add('motion-fallback'); }
    else { clearTimeout(window.__mf); gsap.registerPlugin(ScrollTrigger); }

    /* ---------- smooth scroll ---------- */
    if (useMotion && window.Lenis && fine) {
        lenis = new Lenis({ lerp: 0.1, smoothWheel: true });
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
        gsap.ticker.lagSmoothing(0);
    }
    var scrollToY = function (y) { if (lenis) lenis.scrollTo(y, { duration: 1.3 }); else window.scrollTo({ top: y, behavior: reduced ? 'auto' : 'smooth' }); };

    /* ---------- header + progress ---------- */
    var header = $('#header'), bar = $('#progressBar');
    var forceLight = document.body.classList.contains('page-light');
    var onScroll = function () {
        var y = window.pageYOffset || 0;
        if (header) header.classList.toggle('scrolled', forceLight || y > 40);
        if (bar) { var h = document.documentElement.scrollHeight - window.innerHeight; bar.style.setProperty('--p', h > 0 ? Math.min(1, y / h) : 0); }
    };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

    /* ---------- drawer ---------- */
    var ham = $('#hamburger'), drawer = $('#drawer'), back = $('#drawerBackdrop'), dclose = $('#drawerClose');
    var setDrawer = function (open) {
        if (!drawer) return;
        drawer.classList.toggle('open', open); back.classList.toggle('open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true'); ham.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
        if (lenis) { open ? lenis.stop() : lenis.start(); }
    };
    if (ham) ham.addEventListener('click', function () { setDrawer(true); });
    if (back) back.addEventListener('click', function () { setDrawer(false); });
    if (dclose) dclose.addEventListener('click', function () { setDrawer(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setDrawer(false); });
    $$('.drawer a').forEach(function (a) { a.addEventListener('click', function () { setDrawer(false); }); });
    window.addEventListener('resize', function () { if (window.innerWidth > 1180) setDrawer(false); });

    /* ---------- in-page anchors ---------- */
    $$('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var h = a.getAttribute('href');
            if (!h || h.length < 2) { if (h === '#') e.preventDefault(); return; }
            var t = document.querySelector(h); if (!t) return;
            e.preventDefault();
            scrollToY(t.getBoundingClientRect().top + window.pageYOffset - (header ? header.offsetHeight : 0));
        });
    });
    var toTop = $('#toTop'); if (toTop) toTop.addEventListener('click', function (e) { e.preventDefault(); scrollToY(0); });

    /* ---------- toasts ---------- */
    $$('.toast').forEach(function (t, i) {
        var kill = function () { t.style.transition = 'opacity .4s, transform .4s'; t.style.opacity = '0'; t.style.transform = 'translateX(30px)'; setTimeout(function () { t.remove(); }, 450); };
        var b = $('button', t); if (b) b.addEventListener('click', kill);
        setTimeout(kill, 7000 + i * 800);
    });

    /* ---------- hero slider ---------- */
    var hero = $('.hero');
    if (hero) {
        var slides = $$('.hero-slide', hero), dots = $$('.hero-dot', hero), n = slides.length, cur = 0, timer = null;
        var dur = (parseInt(document.body.getAttribute('data-hero-sec'), 10) || 6) * 1000;
        hero.style.setProperty('--dur', dur + 'ms');
        var now = $('#heroNow');
        var schedule = function () { clearTimeout(timer); if (n > 1 && !reduced) timer = setTimeout(function () { go(cur + 1); }, dur); };
        var go = function (k) {
            k = (k + n) % n; if (k === cur && n > 1 && slides[cur].classList.contains('active')) { schedule(); return; }
            slides[cur].classList.remove('active'); if (dots[cur]) dots[cur].classList.remove('active');
            cur = k;
            slides[cur].classList.add('active'); if (dots[cur]) dots[cur].classList.add('active');
            hero.classList.toggle('img-mode', slides[cur].classList.contains('has-img'));
            if (now) now.textContent = (cur + 1 < 10 ? '0' : '') + (cur + 1);
            schedule();
        };
        dots.forEach(function (d) { d.addEventListener('click', function () { go(parseInt(d.getAttribute('data-go'), 10)); }); });
        $$('.hero-arrows button', hero).forEach(function (b) { b.addEventListener('click', function () { go(cur + parseInt(b.getAttribute('data-step'), 10)); }); });
        var sx = null;
        hero.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
        hero.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1)); sx = null; }, { passive: true });
        document.addEventListener('visibilitychange', function () { if (document.hidden) clearTimeout(timer); else schedule(); });
        schedule();

        // 3D scene follows the mouse
        var scene = $('#hvScene');
        if (scene && fine && !reduced) {
            var raf = 0, tx = -14, ty = 6;
            hero.addEventListener('mousemove', function (e) {
                var r = hero.getBoundingClientRect();
                var px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5;
                tx = -14 + px * 16; ty = 6 - py * 12;
                if (!raf) raf = requestAnimationFrame(function () { scene.style.setProperty('--ry', tx + 'deg'); scene.style.setProperty('--rx', ty + 'deg'); raf = 0; });
            });
            hero.addEventListener('mouseleave', function () { scene.style.setProperty('--ry', '-14deg'); scene.style.setProperty('--rx', '6deg'); });
        }
    }

    /* ---------- tabs: project filter + package panels ---------- */
    var burst = function (els) {
        if (useMotion) gsap.fromTo(els, { opacity: 0, y: 26 }, { opacity: 1, y: 0, duration: .7, ease: 'power3.out', stagger: .07, clearProps: 'transform' });
    };
    var grid = $('#projGrid');
    $$('.tab[data-filter]').forEach(function (t) {
        t.addEventListener('click', function () {
            $$('.tab[data-filter]').forEach(function (x) { x.classList.toggle('active', x === t); });
            var f = t.getAttribute('data-filter'), shown = [];
            $$('.proj', grid).forEach(function (p) { var ok = f === '*' || p.getAttribute('data-cat') === f; p.classList.toggle('hide', !ok); if (ok) shown.push(p); });
            burst(shown); if (useMotion) setTimeout(function () { ScrollTrigger.refresh(); }, 60);
        });
    });
    $$('.tab[data-tab]').forEach(function (t) {
        t.addEventListener('click', function () {
            var wrap = t.closest('.pk-wrap');
            $$('.tab', wrap).forEach(function (x) { x.classList.toggle('active', x === t); });
            $$('.pk-panel', wrap).forEach(function (p) { p.classList.toggle('active', p.id === t.getAttribute('data-tab')); });
            var panel = document.getElementById(t.getAttribute('data-tab'));
            burst($$('.pk', panel)); if (useMotion) setTimeout(function () { ScrollTrigger.refresh(); }, 60);
        });
    });

    /* ---------- FAQ: one open at a time ---------- */
    $$('.faq-item').forEach(function (d) {
        d.addEventListener('toggle', function () { if (d.open) $$('.faq-item').forEach(function (o) { if (o !== d) o.open = false; }); });
    });

    /* ---------- custom cursor label ---------- */
    var cur2 = $('#cursor');
    if (cur2 && fine) {
        var cx = -100, cy = -100, ax = -100, ay = -100, sc = 0, on = false;
        document.addEventListener('mousemove', function (e) { cx = e.clientX; cy = e.clientY; });
        (function loop() { ax += (cx - ax) * .18; ay += (cy - ay) * .18; cur2.style.transform = 'translate3d(' + ax + 'px,' + ay + 'px,0) scale(' + sc + ')'; sc += ((on ? 1 : 0) - sc) * .2; requestAnimationFrame(loop); })();
        $$('[data-cursor]').forEach(function (el) {
            el.addEventListener('mouseenter', function () { cur2.innerHTML = '<span>' + el.getAttribute('data-cursor') + '</span>'; on = true; });
            el.addEventListener('mouseleave', function () { on = false; });
        });
    }

    if (!useMotion) return;

    /* ==================== GSAP layer ==================== */

    /* word-by-word 3D title reveal */
    var splitEl = function (el) {
        var walk = function (node) {
            Array.prototype.slice.call(node.childNodes).forEach(function (ch) {
                if (ch.nodeType === 3) {
                    var frag = document.createDocumentFragment();
                    ch.textContent.split(/(\s+)/).forEach(function (tok) {
                        if (!tok) return;
                        if (/^\s+$/.test(tok)) { frag.appendChild(document.createTextNode(' ')); return; }
                        var w = document.createElement('span'); w.className = 'sw';
                        var s = document.createElement('span'); s.textContent = tok; w.appendChild(s); frag.appendChild(w);
                    });
                    ch.parentNode.replaceChild(frag, ch);
                } else if (ch.nodeType === 1 && ch.tagName !== 'BR') walk(ch);
            });
        };
        walk(el); el.classList.add('is-split');
        return $$('.sw > span', el);
    };
    $$('.split').forEach(function (el) {
        var words = splitEl(el);
        gsap.fromTo(words, { yPercent: 115, rotateX: -75, opacity: 0, transformOrigin: '50% 100%' },
            { yPercent: 0, rotateX: 0, opacity: 1, duration: 1.1, ease: 'power4.out', stagger: .06, scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
    });

    /* generic reveals */
    var kinds = { up: { y: 40 }, left: { x: -70 }, right: { x: 70 }, zoom: { scale: .9 }, '': { y: 40 } };
    $$('[data-stagger]').forEach(function (g) { $$('[data-r]', g).forEach(function (c, i) { c.__d = Math.min(i % 6, 5) * .09; }); });
    $$('[data-r]').forEach(function (el) {
        var k = el.getAttribute('data-r') || '';
        var from = Object.assign({ opacity: 0 }, kinds[k] || kinds['']);
        gsap.fromTo(el, from, { opacity: 1, x: 0, y: 0, scale: 1, duration: 1.05, delay: el.__d || 0, ease: 'power3.out', clearProps: 'transform', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
    });

    /* count-up numbers */
    $$('[data-count]').forEach(function (el) {
        var end = parseInt(el.getAttribute('data-count'), 10) || 0, o = { v: 0 };
        ScrollTrigger.create({ trigger: el, start: 'top 92%', once: true, onEnter: function () {
            gsap.to(o, { v: end, duration: 1.8, ease: 'power2.out', onUpdate: function () { el.textContent = Math.round(o.v); } });
        } });
    });

    /* skill bars */
    $$('.skill').forEach(function (el) { ScrollTrigger.create({ trigger: el, start: 'top 92%', once: true, onEnter: function () { el.classList.add('is-in'); } }); });

    /* process connector line draws while scrolling */
    $$('.steps').forEach(function (s) {
        var b = $('.steps-line b', s); if (!b) return;
        gsap.to(b, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: s, start: 'top 75%', end: 'bottom 70%', scrub: .6 } });
    });

    /* 3D tilt cards */
    if (fine) {
        $$('.tilt').forEach(function (c) {
            c.addEventListener('mousemove', function (e) {
                var r = c.getBoundingClientRect(), px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
                gsap.to(c, { rotateY: px * 9, rotateX: -py * 9, transformPerspective: 900, duration: .5, ease: 'power2.out', overwrite: 'auto' });
            });
            c.addEventListener('mouseleave', function () { gsap.to(c, { rotateX: 0, rotateY: 0, duration: .8, ease: 'power3.out', overwrite: 'auto' }); });
        });
        /* magnetic buttons */
        $$('.magnetic').forEach(function (b) {
            b.addEventListener('mousemove', function (e) {
                var r = b.getBoundingClientRect();
                gsap.to(b, { x: (e.clientX - r.left - r.width / 2) * .22, y: (e.clientY - r.top - r.height / 2) * .32, duration: .4, ease: 'power2.out' });
            });
            b.addEventListener('mouseleave', function () { gsap.to(b, { x: 0, y: 0, duration: .9, ease: 'elastic.out(1,.45)' }); });
        });
    }

    /* gentle parallax on big visual panels */
    $$('.about-panel, .about-photo, .detail-img, .prof-photo').forEach(function (el) {
        gsap.fromTo(el, { y: 26 }, { y: -26, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
