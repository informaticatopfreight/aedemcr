/**
 * AEDEMCR · animaciones e interacción.
 * GSAP + ScrollTrigger + SplitText + Lenis (incluidos en el tema, sin CDNs).
 *
 * Si el sistema pide "reducir movimiento" o el JS de animación falla, la web se ve completa y estática.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasGsap = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
	var i18n = (window.AEDEM && window.AEDEM.i18n) || {};
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	window.AEDEM_READY = true;

	if (!hasGsap || reduced) {
		root.classList.add('anim-off');
	}

	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

	/* ------------------------------------------------------------------
	 * Lo que funciona siempre (con o sin animaciones)
	 * ------------------------------------------------------------------ */
	initMenu();
	initHeader();
	initLightbox();
	initLoadMore();
	initCopy();
	initCookies();
	initNeurons();

	if (!hasGsap || reduced) {
		$$('.loader').forEach(function (l) { l.classList.add('is-done'); });
		return;
	}

	/* ------------------------------------------------------------------
	 * Animaciones
	 * ------------------------------------------------------------------ */
	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;
	var SplitText = window.SplitText;
	gsap.registerPlugin(ScrollTrigger);
	if (SplitText) gsap.registerPlugin(SplitText);
	gsap.defaults({ ease: 'expo.out', duration: 1.2 });

	var lenis = null;
	if (typeof window.Lenis !== 'undefined') {
		lenis = new window.Lenis({ lerp: 0.1, anchors: { offset: -90 } });
		lenis.on('scroll', ScrollTrigger.update);
		gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
		gsap.ticker.lagSmoothing(0);
		window.aedemLenis = lenis;
	}

	(document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(start);

	function start() {
		var loader = $('.loader');
		var seen = false;
		try { seen = sessionStorage.getItem('aedem-intro') === '1'; } catch (e) {}

		if (loader && !seen) {
			if (lenis) lenis.stop();
			playLoader(loader).then(function () {
				try { sessionStorage.setItem('aedem-intro', '1'); } catch (e) {}
				if (lenis) lenis.start();
				intro();
			});
		} else {
			if (loader) loader.classList.add('is-done');
			intro();
		}
		initReveals();
		initProgress();
		initMarquee();
		initHighlight();
		initCounters();
		initNerve();
		initStack();
		initHScroll();
		initFollow();
		initBand();
		initPulses();
		initParallax();
		initMagnetic();
		initCursor();
		window.addEventListener('load', function () { ScrollTrigger.refresh(); });
	}

	/* ---------- Loader: el impulso se dibuja y aparece AEDEMCR ---------- */
	function playLoader(loader) {
		return new Promise(function (resolve) {
			var path = loader.querySelector('path');
			var len = path.getTotalLength();
			var logo = loader.querySelector('.loader__logo');
			gsap.set(path, { strokeDasharray: len, strokeDashoffset: len });
			var tl = gsap.timeline({ onComplete: function () { loader.classList.add('is-done'); resolve(); } });
			tl.to(path, { strokeDashoffset: 0, duration: 1.1, ease: 'power2.inOut' })
				.from(logo, { autoAlpha: 0, y: 40, scale: 0.92, duration: 1.1 }, 0.4)
				.to(loader.querySelector('.loader__inner'), { y: -30, autoAlpha: 0, duration: 0.5, ease: 'power2.in' }, '+=0.2')
				.to(loader, { clipPath: 'inset(0 0 100% 0)', duration: 1, ease: 'expo.inOut' }, '-=0.15');
			loader.addEventListener('click', function () { tl.progress(1); });
		});
	}

	/* ---------- Entrada de la primera pantalla ---------- */
	function intro() {
		$$('[data-hero-title]').forEach(function (t, i) {
			gsap.set(t, { autoAlpha: 1 });
			if (SplitText) {
				var s = new SplitText(t, { type: 'lines,words,chars', linesClass: 'split-line', mask: 'lines' });
				gsap.from(s.chars, { yPercent: 120, rotate: 8, duration: 1.4, stagger: 0.03, delay: 0.05 + i * 0.1 });
			}
		});
		var fades = $$('[data-hero-fade]');
		gsap.set(fades, { autoAlpha: 1 });
		gsap.from(fades, { autoAlpha: 0, y: 34, stagger: 0.1, delay: 0.5 });

		var badge = $('[data-badge]');
		if (badge) {
			gsap.from(badge, { scale: 0, rotate: -120, duration: 1.6, delay: 0.7, ease: 'elastic.out(1, 0.6)' });
			// El sello gira más rápido al hacer scroll
			ScrollTrigger.create({
				trigger: '.hero', start: 'top top', end: 'bottom top',
				onUpdate: function (self) { gsap.to(badge, { rotate: self.progress * 220, overwrite: 'auto', duration: 0.6, ease: 'power2.out' }); }
			});
		}

		// El gran triángulo del logo sigue al ratón y gira al bajar
		var tri = $('[data-hero-tri]');
		if (tri) {
			gsap.from(tri, { yPercent: 30, rotate: -12, autoAlpha: 0, duration: 2, delay: 0.3 });
			if (finePointer) {
				var tx = gsap.quickTo(tri, 'x', { duration: 1.6, ease: 'power3.out' });
				var ty = gsap.quickTo(tri, 'y', { duration: 1.6, ease: 'power3.out' });
				window.addEventListener('mousemove', function (e) { tx((e.clientX / window.innerWidth - 0.5) * -40); ty((e.clientY / window.innerHeight - 0.5) * -30); }, { passive: true });
			}
			gsap.to(tri, { rotate: 18, yPercent: 12, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
		}

		// Al bajar, el titular se aleja un poco
		var heroInner = $('.hero__inner');
		if (heroInner) {
			gsap.to(heroInner, { yPercent: -12, autoAlpha: 0.25, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
		}
	}

	/* ---------- Aparición de bloques y titulares ---------- */
	function initReveals() {
		$$('[data-split]').forEach(function (el) {
			gsap.set(el, { autoAlpha: 1 });
			if (!SplitText) return;
			var s = new SplitText(el, { type: 'lines,words', linesClass: 'split-line', mask: 'lines' });
			gsap.from(s.words, {
				yPercent: 115, duration: 1.3, stagger: 0.04,
				scrollTrigger: { trigger: el, start: 'top 88%', once: true }
			});
		});

		var items = $$('[data-reveal]');
		gsap.set(items, { autoAlpha: 0, y: 50 });
		ScrollTrigger.batch(items, {
			start: 'top 92%', once: true,
			onEnter: function (batch) { gsap.to(batch, { autoAlpha: 1, y: 0, stagger: 0.09, duration: 1.2 }); }
		});

		// Párrafos de las páginas: suben suavemente
		$$('[data-prose] > *').forEach(function (el) {
			if (el.getBoundingClientRect().top < window.innerHeight) return;
			gsap.from(el, { autoAlpha: 0, y: 30, duration: 1, scrollTrigger: { trigger: el, start: 'top 94%', once: true } });
		});

		// Tarjetas de noticias
		ScrollTrigger.batch('.news-grid .card', {
			start: 'top 92%', once: true,
			onEnter: function (batch) { gsap.from(batch, { autoAlpha: 0, y: 70, stagger: 0.1, duration: 1.3 }); }
		});

		// Portada de una noticia: se "abre"
		$$('[data-cover]').forEach(function (fig) {
			var inner = fig.querySelector('.single__cover-inner');
			var img = fig.querySelector('img');
			gsap.from(inner, { clipPath: 'inset(12% 8% 12% 8% round 36px)', duration: 1.6, delay: 0.4, ease: 'expo.inOut' });
			gsap.from(img, { scale: 1.25, duration: 2, delay: 0.4, ease: 'expo.out' });
		});

		// Gran palabra del pie
		var word = $('[data-footer-word]');
		if (word) gsap.from(word.children, { yPercent: 60, autoAlpha: 0, stagger: 0.1, duration: 1.4, scrollTrigger: { trigger: word, start: 'top 95%', once: true } });
	}

	/* ---------- Barra de progreso de lectura ---------- */
	function initProgress() {
		var bar = $('[data-progress]');
		if (!bar) return;
		gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 0.3 } });
	}

	/* ---------- Cinta que acelera con el scroll ---------- */
	function initMarquee() {
		$$('[data-marquee]').forEach(function (m) {
			var track = m.querySelector('.marquee__track');
			var tween = gsap.to(track, { xPercent: -50, repeat: -1, duration: 38, ease: 'none' });
			var dir = 1;
			ScrollTrigger.create({
				onUpdate: function (self) {
					var v = self.getVelocity();
					if (self.direction !== dir) { dir = self.direction; }
					gsap.to(tween, { timeScale: dir * (1 + Math.min(Math.abs(v) / 300, 6)), duration: 0.3, overwrite: true });
					gsap.to(tween, { timeScale: dir, duration: 1.2, delay: 0.3, overwrite: false });
				}
			});
		});
	}

	/* ---------- Texto que se "enciende" palabra a palabra ---------- */
	function initHighlight() {
		$$('[data-highlight]').forEach(function (el) {
			if (!SplitText) return;
			var s = new SplitText(el, { type: 'words', wordsClass: 'word' });
			var key = /^(esclerosis|múltiple|familia\.?|derechos|calidad|vida)/i;
			gsap.set(s.words, { color: 'rgba(22,21,20,.16)' });
			var tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 45%', scrub: 0.6 } });
			s.words.forEach(function (w, i) {
				tl.to(w, { color: key.test(w.textContent) ? '#e1000f' : '#161514', duration: 0.4, ease: 'none' }, i * 0.1);
			});
		});
	}

	/* ---------- Contadores ---------- */
	function initCounters() {
		$$('[data-count]').forEach(function (el) {
			var end = parseInt(el.getAttribute('data-count'), 10) || 0;
			var isYear = end >= 1900 && end <= 2100;
			var obj = { v: isYear ? end - 40 : 0 };
			var fmt = function (n) { return n < 10000 ? String(n) : n.toLocaleString('es-ES'); };
			el.textContent = fmt(obj.v);
			gsap.to(obj, {
				v: end, duration: 2.4, ease: 'power3.out',
				scrollTrigger: { trigger: el, start: 'top 90%', once: true },
				onUpdate: function () { el.textContent = fmt(Math.round(obj.v)); }
			});
		});
	}

	/* ---------- El nervio: la mielina, el daño y la rehabilitación ---------- */
	function initNerve() {
		var section = $('[data-em]');
		if (!section) return;
		var myelin = $('[data-myelin]', section);
		var signal = $('[data-signal]', section);
		var label = $('[data-nerve-label]', section);
		if (!myelin || !signal) return;
		var len = myelin.getTotalLength();
		var texts = [
			label ? label.textContent : '',
			'Cuando el sistema inmunitario daña la mielina, el impulso se frena o se interrumpe.',
			'Con tratamiento, rehabilitación y acompañamiento, seguimos en movimiento.'
		];
		var state = { speed: 1, pos: 0, stage: 0 };

		// El impulso recorre el nervio continuamente
		gsap.ticker.add(function (t, dt) {
			state.pos = (state.pos + (dt / 1000) * 0.35 * state.speed) % 1;
			var p = myelin.getPointAtLength(state.pos * len);
			signal.setAttribute('cx', p.x);
			signal.setAttribute('cy', p.y);
		});

		var setStage = function (n) {
			if (n === state.stage || !label) return;
			state.stage = n;
			gsap.to(label, { autoAlpha: 0, y: -8, duration: 0.25, onComplete: function () {
				label.textContent = texts[n];
				gsap.fromTo(label, { autoAlpha: 0, y: 8 }, { autoAlpha: 1, y: 0, duration: 0.5 });
			} });
		};

		var tl = gsap.timeline({
			scrollTrigger: {
				trigger: section, start: 'top 60%', end: 'bottom 70%', scrub: 0.8,
				onUpdate: function (self) { setStage(self.progress < 0.33 ? 0 : (self.progress < 0.7 ? 1 : 2)); }
			}
		});
		tl.to(myelin, { strokeDasharray: '10 40', opacity: 0.45, duration: 1, ease: 'none' }, 0.6)
			.to(state, { speed: 0.25, duration: 1, ease: 'none' }, 0.6)
			.to(myelin, { strokeDasharray: '38 12', opacity: 1, duration: 1, ease: 'none' }, 2)
			.to(state, { speed: 1.4, duration: 1, ease: 'none' }, 2)
			.to({}, { duration: 0.4 });
	}

	/* ---------- Servicios: las tarjetas se apilan ---------- */
	function initStack() {
		var cards = $$('[data-stack] .stack__card');
		cards.forEach(function (card, i) {
			var next = cards[i + 1];
			if (!next) return;
			gsap.to(card, {
				scale: 0.92 + i * 0.015, ease: 'none',
				scrollTrigger: { trigger: next, start: 'top bottom', end: 'top 25%', scrub: true }
			});
		});
		cards.forEach(function (card) {
			gsap.from(card.querySelector('.stack__title'), { yPercent: 40, autoAlpha: 0, duration: 1.3, scrollTrigger: { trigger: card, start: 'top 80%', once: true } });
		});
	}

	/* ---------- Actualidad en horizontal (escritorio) ---------- */
	function initHScroll() {
		var section = $('[data-hscroll]');
		if (!section) return;
		var track = $('[data-hscroll-track]', section);
		var viewport = $('[data-hscroll-viewport]', section);
		var bar = $('[data-hscroll-bar]', section);
		var mm = gsap.matchMedia();

		mm.add('(min-width: 900px)', function () {
			section.classList.add('is-pinned');
			var dist = function () { return Math.max(0, track.scrollWidth - viewport.clientWidth); };
			var tween = gsap.to(track, {
				x: function () { return -dist(); }, ease: 'none',
				scrollTrigger: {
					trigger: section, start: 'top top', end: function () { return '+=' + dist(); },
					pin: true, scrub: 0.8, invalidateOnRefresh: true, anticipatePin: 1
				}
			});
			if (bar) gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: section, start: 'top top', end: function () { return '+=' + dist(); }, scrub: true } });
			// Las fotos se mueven dentro de su marco mientras avanzan
			$$('.card__media img', track).forEach(function (img) {
				gsap.fromTo(img, { xPercent: -6, scale: 1.14 }, { xPercent: 6, ease: 'none', scrollTrigger: { trigger: img.closest('.card'), containerAnimation: tween, start: 'left right', end: 'right left', scrub: true } });
			});
			return function () { section.classList.remove('is-pinned'); };
		});

		mm.add('(max-width: 899px)', function () {
			var onScroll = function () {
				var max = viewport.scrollWidth - viewport.clientWidth;
				if (bar) bar.style.transform = 'scaleX(' + (max > 0 ? viewport.scrollLeft / max : 0) + ')';
			};
			viewport.addEventListener('scroll', onScroll, { passive: true });
			return function () { viewport.removeEventListener('scroll', onScroll); };
		});
	}

	/* ---------- Colabora: burbuja que sigue al ratón ---------- */
	function initFollow() {
		var list = $('[data-follow-list]');
		var float = $('[data-follow-float]');
		if (!list || !float || !finePointer) return;
		var bubbles = $$('.collab__bubble', float);
		var xTo = gsap.quickTo(float, 'x', { duration: 0.7, ease: 'power3.out' });
		var yTo = gsap.quickTo(float, 'y', { duration: 0.7, ease: 'power3.out' });
		var rTo = gsap.quickTo(float, 'rotate', { duration: 0.9, ease: 'power3.out' });
		var lastX = 0;
		list.addEventListener('mousemove', function (e) {
			xTo(e.clientX + 110);
			yTo(e.clientY);
			rTo(Math.max(-25, Math.min(25, (e.clientX - lastX) * 1.5)));
			lastX = e.clientX;
		});
		$$('[data-follow]', list).forEach(function (a) {
			a.addEventListener('mouseenter', function (e) {
				var i = parseInt(a.getAttribute('data-follow'), 10);
				bubbles.forEach(function (b, j) { b.classList.toggle('is-active', i === j); });
				gsap.set(float, { x: e.clientX + 110, y: e.clientY });
				gsap.to(float, { autoAlpha: 1, scale: 1, duration: 0.6 });
			});
		});
		list.addEventListener('mouseleave', function () { gsap.to(float, { autoAlpha: 0, scale: 0.5, duration: 0.4 }); });
	}

	/* ---------- Banda: frases que se cruzan ---------- */
	function initBand() {
		$$('[data-band]').forEach(function (band) {
			$$('[data-band-row]', band).forEach(function (row) {
				var dir = parseFloat(row.getAttribute('data-band-row'));
				gsap.fromTo(row, { xPercent: dir > 0 ? 0 : -30 }, { xPercent: dir > 0 ? -30 : 0, ease: 'none', scrollTrigger: { trigger: band, start: 'top bottom', end: 'bottom top', scrub: true } });
			});
		});
	}

	/* ---------- Líneas de impulso que se dibujan ---------- */
	function initPulses() {
		$$('.band__pulse path, .page-hero__pulse path, .cta-band__pulse path, .notfound__pulse path').forEach(function (path) {
			var len = path.getTotalLength();
			gsap.set(path, { strokeDasharray: len, strokeDashoffset: len });
			var parent = path.closest('section, header, footer') || path;
			gsap.to(path, { strokeDashoffset: 0, duration: 2.2, ease: 'power2.inOut', scrollTrigger: { trigger: parent, start: 'top 85%', once: true } });
		});
	}

	function initParallax() {
		// Fotos de "Quiénes somos" a distintas velocidades
		$$('[data-speed]').forEach(function (el) {
			var sp = parseFloat(el.getAttribute('data-speed')) || 0;
			gsap.fromTo(el, { yPercent: sp * 60 }, { yPercent: -sp * 60, ease: 'none', scrollTrigger: { trigger: el.parentNode, start: 'top bottom', end: 'bottom top', scrub: true } });
			gsap.from(el.querySelector('img'), { scale: 1.25, duration: 1.8, scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
			gsap.from(el, { clipPath: 'inset(100% 0 0 0 round 22px)', duration: 1.4, ease: 'expo.inOut', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
		});
		var aboutTri = $('.about__tri');
		if (aboutTri) gsap.fromTo(aboutTri, { rotate: -30 }, { rotate: 40, ease: 'none', scrollTrigger: { trigger: aboutTri.parentNode, start: 'top bottom', end: 'bottom top', scrub: true } });

		$$('[data-parallax]').forEach(function (img) {
			gsap.fromTo(img, { yPercent: -8 }, { yPercent: 8, ease: 'none', scrollTrigger: { trigger: img.closest('[data-parallax-wrap]') || img, start: 'top bottom', end: 'bottom top', scrub: true } });
		});
	}

	/* ---------- Botones magnéticos ---------- */
	function initMagnetic() {
		if (!finePointer) return;
		$$('[data-magnetic]').forEach(function (btn) {
			var xTo = gsap.quickTo(btn, 'x', { duration: 0.8, ease: 'elastic.out(1, 0.4)' });
			var yTo = gsap.quickTo(btn, 'y', { duration: 0.8, ease: 'elastic.out(1, 0.4)' });
			btn.addEventListener('mousemove', function (e) {
				var r = btn.getBoundingClientRect();
				xTo((e.clientX - r.left - r.width / 2) * 0.3);
				yTo((e.clientY - r.top - r.height / 2) * 0.4);
			});
			btn.addEventListener('mouseleave', function () { xTo(0); yTo(0); });
		});
	}

	/* ---------- Cursor con etiqueta ("Leer", "Ver") ---------- */
	function initCursor() {
		var dot = $('.cursor');
		if (!dot || !finePointer) return;
		var label = $('.cursor__label', dot);
		var xTo = gsap.quickTo(dot, 'x', { duration: 0.35, ease: 'power3.out' });
		var yTo = gsap.quickTo(dot, 'y', { duration: 0.35, ease: 'power3.out' });
		window.addEventListener('mousemove', function (e) { xTo(e.clientX); yTo(e.clientY); dot.classList.add('is-visible'); }, { passive: true });
		document.addEventListener('mouseover', function (e) {
			var t = e.target.closest('[data-cursor]');
			if (t) {
				label.textContent = t.getAttribute('data-cursor');
				dot.classList.add('is-label');
				dot.classList.remove('is-link');
				return;
			}
			dot.classList.remove('is-label');
			dot.classList.toggle('is-link', !!e.target.closest('a, button, input, select, textarea, label'));
		});
		document.addEventListener('mouseleave', function () { dot.classList.remove('is-visible'); });
	}

	/* ==================================================================
	 * Sin dependencias de GSAP
	 * ================================================================== */

	/* ---------- Red de neuronas de la portada ---------- */
	function initNeurons() {
		var canvas = $('[data-neurons]');
		if (!canvas || !canvas.getContext) return;
		var ctx = canvas.getContext('2d');
		var dpr = Math.min(window.devicePixelRatio || 1, 2);
		var w = 0, h = 0, nodes = [], pulses = [], mouse = { x: -9999, y: -9999, active: false };
		var linkDist = 150, running = false, visible = true, raf = null, lastPulse = 0;

		var resize = function () {
			var r = canvas.getBoundingClientRect();
			w = r.width; h = r.height;
			canvas.width = w * dpr; canvas.height = h * dpr;
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			linkDist = Math.max(110, Math.min(170, w / 9));
			var count = Math.round(Math.min(110, Math.max(36, (w * h) / 15000)));
			nodes = [];
			for (var i = 0; i < count; i++) {
				nodes.push({
					x: Math.random() * w, y: Math.random() * h,
					vx: (Math.random() - 0.5) * 0.28, vy: (Math.random() - 0.5) * 0.28,
					r: 1.4 + Math.random() * 2.2, glow: 0
				});
			}
			pulses = [];
			if (reduced) draw(0);
		};

		var neighbours = function (n) {
			var out = [];
			for (var i = 0; i < nodes.length; i++) {
				var m = nodes[i];
				if (m === n) continue;
				var dx = m.x - n.x, dy = m.y - n.y;
				if (dx * dx + dy * dy < linkDist * linkDist) out.push(m);
			}
			return out;
		};

		var spawn = function (from, hops) {
			from = from || nodes[(Math.random() * nodes.length) | 0];
			var nb = neighbours(from);
			if (!nb.length) return;
			var to = nb[(Math.random() * nb.length) | 0];
			pulses.push({ a: from, b: to, t: 0, speed: 0.012 + Math.random() * 0.014, hops: hops === undefined ? 3 + ((Math.random() * 4) | 0) : hops });
		};

		var draw = function (time) {
			ctx.clearRect(0, 0, w, h);
			var i, j, n, m, dx, dy, d2, a;

			for (i = 0; i < nodes.length; i++) {
				n = nodes[i];
				if (!reduced) {
					n.x += n.vx; n.y += n.vy;
					if (n.x < -20) n.x = w + 20; if (n.x > w + 20) n.x = -20;
					if (n.y < -20) n.y = h + 20; if (n.y > h + 20) n.y = -20;
					if (mouse.active) {
						dx = mouse.x - n.x; dy = mouse.y - n.y; d2 = dx * dx + dy * dy;
						if (d2 < 220 * 220) { n.x += dx * 0.004; n.y += dy * 0.004; }
					}
				}
				n.glow *= 0.95;
			}

			// Conexiones
			ctx.lineWidth = 1;
			for (i = 0; i < nodes.length; i++) {
				n = nodes[i];
				for (j = i + 1; j < nodes.length; j++) {
					m = nodes[j];
					dx = m.x - n.x; dy = m.y - n.y; d2 = dx * dx + dy * dy;
					if (d2 < linkDist * linkDist) {
						a = (1 - Math.sqrt(d2) / linkDist) * 0.22;
						ctx.strokeStyle = 'rgba(22,21,20,' + a.toFixed(3) + ')';
						ctx.beginPath(); ctx.moveTo(n.x, n.y); ctx.lineTo(m.x, m.y); ctx.stroke();
					}
				}
				if (mouse.active) {
					dx = mouse.x - n.x; dy = mouse.y - n.y; d2 = dx * dx + dy * dy;
					if (d2 < 200 * 200) {
						a = (1 - Math.sqrt(d2) / 200) * 0.5;
						ctx.strokeStyle = 'rgba(225,0,15,' + a.toFixed(3) + ')';
						ctx.beginPath(); ctx.moveTo(n.x, n.y); ctx.lineTo(mouse.x, mouse.y); ctx.stroke();
					}
				}
			}

			// Impulsos nerviosos que viajan de neurona en neurona
			if (!reduced) {
				if (time - lastPulse > 260 && pulses.length < 14) { spawn(); lastPulse = time; }
				for (i = pulses.length - 1; i >= 0; i--) {
					var p = pulses[i];
					p.t += p.speed;
					var x = p.a.x + (p.b.x - p.a.x) * p.t, y = p.a.y + (p.b.y - p.a.y) * p.t;
					var tx = p.a.x + (p.b.x - p.a.x) * Math.max(0, p.t - 0.25), ty = p.a.y + (p.b.y - p.a.y) * Math.max(0, p.t - 0.25);
					var g = ctx.createLinearGradient(tx, ty, x, y);
					g.addColorStop(0, 'rgba(225,0,15,0)'); g.addColorStop(1, 'rgba(225,0,15,.9)');
					ctx.strokeStyle = g; ctx.lineWidth = 2.2;
					ctx.beginPath(); ctx.moveTo(tx, ty); ctx.lineTo(x, y); ctx.stroke();
					ctx.fillStyle = '#e1000f';
					ctx.beginPath(); ctx.arc(x, y, 2.6, 0, Math.PI * 2); ctx.fill();
					if (p.t >= 1) {
						p.b.glow = 1;
						pulses.splice(i, 1);
						if (p.hops > 0) spawn(p.b, p.hops - 1);
					}
				}
			}

			// Neuronas
			for (i = 0; i < nodes.length; i++) {
				n = nodes[i];
				if (n.glow > 0.05) {
					ctx.fillStyle = 'rgba(225,0,15,' + (n.glow * 0.25).toFixed(3) + ')';
					ctx.beginPath(); ctx.arc(n.x, n.y, n.r + 10 * n.glow, 0, Math.PI * 2); ctx.fill();
				}
				ctx.fillStyle = n.glow > 0.2 ? '#e1000f' : 'rgba(22,21,20,.42)';
				ctx.beginPath(); ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2); ctx.fill();
			}
		};

		var loop = function (time) {
			if (!running) return;
			draw(time || 0);
			raf = requestAnimationFrame(loop);
		};
		var play = function () {
			if (running || reduced || !visible || document.hidden) return;
			running = true; raf = requestAnimationFrame(loop);
		};
		var pause = function () { running = false; if (raf) cancelAnimationFrame(raf); };

		resize();
		var rt;
		window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(resize, 200); });
		var hero = canvas.parentElement;
		hero.addEventListener('pointermove', function (e) {
			var r = canvas.getBoundingClientRect();
			mouse.x = e.clientX - r.left; mouse.y = e.clientY - r.top; mouse.active = true;
		});
		hero.addEventListener('pointerleave', function () { mouse.active = false; });
		hero.addEventListener('click', function (e) {
			if (e.target.closest('a, button')) return;
			// Un clic "dispara" impulsos desde la neurona más cercana
			var r = canvas.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top, best = null, bd = Infinity;
			nodes.forEach(function (n) { var d = (n.x - x) * (n.x - x) + (n.y - y) * (n.y - y); if (d < bd) { bd = d; best = n; } });
			if (best) { best.glow = 1; for (var k = 0; k < 5; k++) spawn(best, 4); }
		});
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				visible = entries[0].isIntersecting;
				visible ? play() : pause();
			}).observe(canvas);
		}
		document.addEventListener('visibilitychange', function () { document.hidden ? pause() : play(); });
		play();
	}

	function initMenu() {
		var toggle = $('[data-menu-toggle]');
		var nav = $('#site-nav');
		if (!toggle || !nav) return;
		var setOpen = function (open) {
			document.body.classList.toggle('menu-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (window.aedemLenis) open ? window.aedemLenis.stop() : window.aedemLenis.start();
			if (open && hasGsap && !reduced) {
				window.gsap.fromTo(nav.querySelectorAll('.menu > li'), { y: 60, autoAlpha: 0 }, { y: 0, autoAlpha: 1, stagger: 0.05, duration: 1, delay: 0.25, ease: 'expo.out' });
				window.gsap.fromTo(nav.querySelector('.nav__footer'), { autoAlpha: 0 }, { autoAlpha: 0.85, delay: 0.6 });
			}
		};
		toggle.addEventListener('click', function () { setOpen(!document.body.classList.contains('menu-open')); });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
	}

	function initHeader() {
		var header = $('[data-header]');
		if (!header) return;
		var last = window.scrollY;
		var ticking = false;
		var update = function () {
			var y = window.scrollY;
			header.classList.toggle('is-scrolled', y > 30);
			header.classList.toggle('is-hidden', y > 300 && y > last + 2 && !document.body.classList.contains('menu-open') && !header.contains(document.activeElement));
			if (y < last - 2) header.classList.remove('is-hidden');
			last = y;
			ticking = false;
		};
		window.addEventListener('scroll', function () {
			if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
		}, { passive: true });
		update();
		var top = $('[data-to-top]');
		if (top) top.addEventListener('click', function (e) {
			e.preventDefault();
			if (window.aedemLenis) window.aedemLenis.scrollTo(0, { duration: 1.6 }); else window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	/* ---------- Visor de fotos ---------- */
	function initLightbox() {
		var scopes = $$('[data-lightbox-scope]');
		var cover = $('[data-cover] img');
		if (!scopes.length && !cover) return;

		var items = [];
		var addImg = function (img) {
			var link = img.closest('a');
			if (link && !isImageLink(link)) return;
			var full = (link && isImageLink(link)) ? link.href : (img.getAttribute('data-lightbox-src') || largestFromSrcset(img) || img.src);
			var fig = img.closest('figure');
			var cap = fig && fig.querySelector('figcaption') ? fig.querySelector('figcaption').textContent : (img.alt || '');
			var idx = items.length;
			items.push({ src: full, caption: cap, alt: img.alt || '' });
			(link || img).addEventListener('click', function (e) { e.preventDefault(); open(idx); });
			img.style.cursor = 'zoom-in';
		};
		if (cover) addImg(cover);
		scopes.forEach(function (s) { $$('img', s).forEach(addImg); });
		if (!items.length) return;

		var svg = function (d) { return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="' + d + '"/></svg>'; };
		var box = document.createElement('div');
		box.className = 'lightbox';
		box.setAttribute('role', 'dialog');
		box.setAttribute('aria-modal', 'true');
		box.setAttribute('aria-label', 'Fotos');
		box.innerHTML =
			'<div class="lightbox__bar"><span class="lightbox__count"></span><button type="button" class="lightbox__close" aria-label="' + (i18n.close || 'Cerrar') + '">' + svg('M6 6l12 12M18 6 6 18') + '</button></div>' +
			'<div class="lightbox__stage"><img class="lightbox__img" alt="">' +
			'<button type="button" class="lightbox__prev" aria-label="' + (i18n.prev || 'Anterior') + '">' + svg('m15 5-7 7 7 7') + '</button>' +
			'<button type="button" class="lightbox__next" aria-label="' + (i18n.next || 'Siguiente') + '">' + svg('m9 5 7 7-7 7') + '</button></div>' +
			'<div class="lightbox__caption"></div>';
		document.body.appendChild(box);

		var imgEl = $('.lightbox__img', box);
		var count = $('.lightbox__count', box);
		var caption = $('.lightbox__caption', box);
		var current = 0;
		var lastFocus = null;
		var single = items.length < 2;

		var show = function (i, dir) {
			current = (i + items.length) % items.length;
			var it = items[current];
			var apply = function () { imgEl.src = it.src; imgEl.alt = it.alt; caption.textContent = it.caption; count.textContent = (current + 1) + ' / ' + items.length; };
			if (hasGsap && !reduced && dir) {
				window.gsap.to(imgEl, { autoAlpha: 0, x: -40 * dir, duration: 0.2, ease: 'power2.in', onComplete: function () {
					apply();
					window.gsap.fromTo(imgEl, { autoAlpha: 0, x: 40 * dir }, { autoAlpha: 1, x: 0, duration: 0.5, ease: 'expo.out' });
				} });
			} else {
				apply();
			}
		};
		var open = function (i) {
			lastFocus = document.activeElement;
			show(i);
			box.classList.add('is-open');
			if (window.aedemLenis) window.aedemLenis.stop();
			document.body.style.overflow = 'hidden';
			$('.lightbox__close', box).focus();
			if (hasGsap && !reduced) window.gsap.fromTo(imgEl, { scale: 0.92, autoAlpha: 0 }, { scale: 1, autoAlpha: 1, duration: 0.7, ease: 'expo.out' });
		};
		var close = function () {
			box.classList.remove('is-open');
			if (window.aedemLenis) window.aedemLenis.start();
			document.body.style.overflow = '';
			if (lastFocus) lastFocus.focus();
		};
		$('.lightbox__prev', box).hidden = single;
		$('.lightbox__next', box).hidden = single;
		$('.lightbox__close', box).addEventListener('click', close);
		$('.lightbox__prev', box).addEventListener('click', function () { show(current - 1, -1); });
		$('.lightbox__next', box).addEventListener('click', function () { show(current + 1, 1); });
		box.addEventListener('click', function (e) { if (e.target === box || e.target.classList.contains('lightbox__stage')) close(); });
		document.addEventListener('keydown', function (e) {
			if (!box.classList.contains('is-open')) return;
			if (e.key === 'Escape') close();
			if (e.key === 'ArrowLeft' && !single) show(current - 1, -1);
			if (e.key === 'ArrowRight' && !single) show(current + 1, 1);
		});
		var sx = null;
		box.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
		box.addEventListener('touchend', function (e) {
			if (sx === null || single) return;
			var dx = e.changedTouches[0].clientX - sx;
			if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
			sx = null;
		});
	}

	function isImageLink(a) { return /\.(jpe?g|png|gif|webp|avif)(\?.*)?$/i.test(a.getAttribute('href') || ''); }

	function largestFromSrcset(img) {
		var set = img.getAttribute('srcset');
		if (!set) return null;
		var best = null, bestW = 0;
		set.split(',').forEach(function (part) {
			var p = part.trim().split(/\s+/);
			var w = parseInt(p[1], 10) || 0;
			if (w > bestW) { bestW = w; best = p[0]; }
		});
		return best;
	}

	/* ---------- "Ver más noticias" sin recargar ---------- */
	function initLoadMore() {
		var btn = $('[data-load-more]');
		var target = $('[data-load-target]');
		var pag = $('[data-pagination]');
		if (!btn || !target || !window.fetch || !window.DOMParser) return;
		if (pag) pag.classList.add('is-enhanced');
		var label = btn.querySelector('span');
		var original = label ? label.textContent : '';
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			if (btn.classList.contains('is-loading')) return;
			btn.classList.add('is-loading');
			if (label) label.textContent = i18n.loading || 'Cargando…';
			fetch(btn.href, { credentials: 'same-origin' })
				.then(function (r) { return r.text(); })
				.then(function (html) {
					var doc = new DOMParser().parseFromString(html, 'text/html');
					var cards = Array.prototype.slice.call(doc.querySelectorAll('[data-load-target] > .card'));
					cards.forEach(function (c) { target.appendChild(c); });
					if (hasGsap && !reduced) {
						window.gsap.fromTo(cards, { autoAlpha: 0, y: 70 }, { autoAlpha: 1, y: 0, stagger: 0.1, duration: 1.2, ease: 'expo.out' });
						window.ScrollTrigger.refresh();
					}
					var next = doc.querySelector('[data-load-more]');
					if (next) {
						btn.href = next.href;
						btn.classList.remove('is-loading');
						if (label) label.textContent = original;
					} else {
						btn.parentNode.remove();
					}
				})
				.catch(function () { window.location.href = btn.href; });
		});
	}

	function initCopy() {
		$$('[data-copy]').forEach(function (b) {
			b.addEventListener('click', function () {
				var text = b.getAttribute('data-copy');
				var done = function () {
					var old = b.getAttribute('aria-label');
					b.setAttribute('aria-label', i18n.copied || 'Copiado');
					b.classList.add('is-copied');
					setTimeout(function () { if (old) b.setAttribute('aria-label', old); b.classList.remove('is-copied'); }, 1600);
				};
				if (navigator.clipboard) navigator.clipboard.writeText(text).then(done); else window.prompt('', text);
			});
		});
	}

	/* ---------- Cookies y contenido externo ---------- */
	function initCookies() {
		var panel = $('[data-cookies]');
		var KEY = 'aedem_consent';
		var YEAR = 365 * 24 * 3600 * 1000;

		var read = function () {
			try {
				var c = JSON.parse(localStorage.getItem(KEY) || 'null');
				if (c && c.ts && Date.now() - c.ts < YEAR) return c;
			} catch (e) {}
			return null;
		};
		var write = function (external) {
			try { localStorage.setItem(KEY, JSON.stringify({ external: !!external, ts: Date.now(), v: 1 })); } catch (e) {}
		};

		var loadEmbed = function (el) {
			if (el.classList.contains('is-loaded')) return;
			var f = document.createElement('iframe');
			f.src = el.getAttribute('data-consent-src');
			f.title = el.getAttribute('data-consent-title') || '';
			f.loading = 'lazy';
			f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen';
			f.allowFullscreen = true;
			f.referrerPolicy = 'strict-origin-when-cross-origin';
			el.innerHTML = '';
			el.appendChild(f);
			el.classList.add('is-loaded');
		};
		var loadAll = function () { $$('[data-consent-src]').forEach(loadEmbed); };

		$$('[data-consent-load]').forEach(function (b) {
			b.addEventListener('click', function () { loadEmbed(b.closest('[data-consent-src]')); });
		});

		var consent = read();
		if (consent && consent.external) loadAll();
		if (!panel) return;

		var prefs = $('[data-cookies-prefs]', panel);
		var ext = $('[data-cookies-external]', panel);
		var saveBtn = $('[data-cookies-save]', panel);
		var cfgBtn = $('[data-cookies-config]', panel);

		var show = function (withPrefs) {
			var c = read();
			ext.checked = !!(c && c.external);
			prefs.hidden = !withPrefs;
			saveBtn.hidden = !withPrefs;
			cfgBtn.hidden = !!withPrefs;
			panel.hidden = false;
			requestAnimationFrame(function () { panel.classList.add('is-visible'); });
		};
		var hide = function () {
			panel.classList.remove('is-visible');
			setTimeout(function () { panel.hidden = true; }, 500);
		};
		var decide = function (external) {
			write(external);
			if (external) loadAll();
			hide();
		};

		$('[data-cookies-accept]', panel).addEventListener('click', function () { decide(true); });
		$('[data-cookies-reject]', panel).addEventListener('click', function () { decide(false); });
		saveBtn.addEventListener('click', function () {
			var had = read();
			decide(ext.checked);
			// Si se retira el permiso, se recarga para quitar el contenido externo ya cargado.
			if (had && had.external && !ext.checked) window.location.reload();
		});
		cfgBtn.addEventListener('click', function () { show(true); });
		$$('[data-cookies-open]').forEach(function (b) { b.addEventListener('click', function () { show(true); }); });

		if (!consent) setTimeout(function () { show(false); }, 1200);
	}
})();
