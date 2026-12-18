/**
 * Signature chapter: opening close-up → "Your first visit, minute by minute".
 *
 * Motion:   one GSAP timeline scrubbed by ScrollTrigger while the scene is
 *           pinned. It opens on a close-up of the arrival scene (tea by the
 *           window) and pulls back into the room; then text, clock, caption
 *           and illustration advance together through five states.
 * Reduced:  no pinning or tweening; the illustration switches state instantly
 *           as each step scrolls into view (IntersectionObserver).
 * No JS:    CSS shows a readable vertical story with a sticky illustration.
 *
 * Loading:  GSAP, ScrollTrigger and SplitText are not loaded with the page. The opening
 *           is a still (one measurement, one transform); the libraries are prefetched
 *           once the page has loaded, and run on the visitor's first intent to scroll,
 *           when the scrubbed timeline is built. Their URLs are in data-gsap (visit.php).
 */
(function () {
	'use strict';

	var root = document.querySelector('[data-visit]');
	if (!root) { return; }
	// html.visit-boot (dentista_boot_script(), in <head>) lays the story out in its pinned
	// form from the first paint, with the scene hidden. Each mode below removes it in the same
	// task as it sets its own classes, so no frame shows a half-switched layout.
	var html = document.documentElement;

	var steps = Array.prototype.slice.call(root.querySelectorAll('.visit__step'));
	var visual = root.querySelector('.visit__visual');
	var timeEl = root.querySelector('[data-visit-time]');
	var captionEl = root.querySelector('[data-visit-caption]');
	var arc = root.querySelector('.visit__dial-arc');
	var railButtons = Array.prototype.slice.call(root.querySelectorAll('[data-goto]'));
	var minutes = steps.map(function (s) { return parseFloat(s.getAttribute('data-minute')) || 0; });
	var captions = steps.map(function (s) { return s.getAttribute('data-caption') || ''; });
	var byId = function (id) { return document.getElementById(id); };
	var current = -1;

	function fmt(m) {
		var total = Math.round(m * 60);
		var whole = Math.floor(total / 60);
		var secs = total % 60;
		return (whole < 10 ? '0' : '') + whole + ':' + (secs < 10 ? '0' : '') + secs;
	}
	function setClock(m) {
		if (timeEl) { timeEl.textContent = fmt(m); }
		if (arc) { arc.style.strokeDashoffset = String(60 - m); }
	}
	function setCurrent(i) {
		if (i === current) { return; }
		current = i;
		steps.forEach(function (s, n) { s.classList.toggle('is-current', n === i); });
		railButtons.forEach(function (b, n) {
			b.classList.toggle('is-active', n === i);
			if (n === i) { b.setAttribute('aria-current', 'step'); } else { b.removeAttribute('aria-current'); }
		});
		if (captionEl && captions[i]) { captionEl.textContent = captions[i]; }
	}

	/* ---------- Reduced motion / fallback: instant state changes ---------- */
	function staticMode() {
		root.classList.remove('visit--animated');
		html.classList.remove('visit-boot');
		var circle = byId('v-scan-circle');
		var pct = byId('v-scan-pct');
		if (circle) { circle.setAttribute('r', '1200'); }
		if (pct) { pct.textContent = '100%'; }
		if (!('IntersectionObserver' in window)) { return function () {}; }
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				var i = parseInt(en.target.getAttribute('data-step'), 10);
				visual.setAttribute('data-state', String(i));
				setClock(minutes[i]);
				setCurrent(i);
			});
		}, { rootMargin: '-45% 0px -45% 0px' });
		steps.forEach(function (s) { io.observe(s); });
		return function () {
			io.disconnect();
			if (circle) { circle.setAttribute('r', '0'); }
		};
	}

	/* ---------- GSAP, loaded on demand ---------- */
	var gsapUrls = (root.getAttribute('data-gsap') || '').split(/\s+/).filter(Boolean);
	var gsapLoading = null;
	var gsap = null;
	// Resolves once GSAP and its plugins have run (in order). home.js waits for the
	// 'dentista:gsap' event rather than loading them itself.
	function loadGsap() {
		if (!gsapLoading) {
			gsapLoading = new Promise(function (resolve, reject) {
				if (window.gsap && window.ScrollTrigger) { resolve(); return; }
				var left = gsapUrls.length;
				if (!left) { reject(new Error('No GSAP URLs')); return; }
				gsapUrls.forEach(function (url) {
					var s = document.createElement('script');
					s.src = url;
					s.async = false; // run in insertion order: gsap, then its plugins
					s.onload = function () { left -= 1; if (!left) { resolve(); } };
					s.onerror = reject;
					document.head.appendChild(s);
				});
			}).then(function () {
				gsap = window.gsap;
				gsap.registerPlugin(window.ScrollTrigger);
				if (window.SplitText) { gsap.registerPlugin(window.SplitText); }
				// No automatic refreshes on DOMContentLoaded/load (each re-measures and re-records the
				// whole story); the only late change to the story's layout is the web fonts arriving.
				window.ScrollTrigger.config({ ignoreMobileResize: true, autoRefreshEvents: 'visibilitychange,resize' });
				if (document.fonts && document.fonts.status !== 'loaded') {
					document.fonts.ready.then(function () { if (window.ScrollTrigger.getAll().length) { window.ScrollTrigger.refresh(); } });
				}
				document.dispatchEvent(new CustomEvent('dentista:gsap'));
			});
		}
		return gsapLoading;
	}
	// Warm the cache once the page has loaded, at low priority, so the first scroll doesn't wait
	// on the network. Prefetching downloads without running anything.
	function prefetchGsap() {
		if (window.gsap) { return; }
		gsapUrls.forEach(function (url) {
			var l = document.createElement('link');
			l.rel = 'prefetch';
			l.as = 'script';
			l.href = url;
			document.head.appendChild(l);
		});
	}

	/* ---------- Full motion: pinned, scrubbed scene ---------- */
	function animatedMode() {
		root.classList.add('visit--animated');
		current = -1;

		var el = {
			pin: root.querySelector('.visit__pin'),
			hero: root.querySelector('.visit__hero'),
			win: root.querySelector('.hero__window'),
			heroCopy: root.querySelectorAll('.hero__copy, .visit__proof, .visit__cue'),
			copy: root.querySelector('.visit__copy'),
			caption: root.querySelector('.visit__caption'),
			arrive: byId('v-arrive'),
			chair: byId('v-chair'),
			blanket: byId('v-blanket'),
			phones: byId('v-phones'),
			pause: byId('v-pause'),
			circle: byId('v-scan-circle'),
			tooth: byId('v-tooth'),
			contours: byId('v-contours'),
			scanline: byId('v-scanline'),
			scanBar: byId('v-scan-bar'),
			pct: byId('v-scan-pct'),
			callouts: root.querySelectorAll('.v-callout'),
			lamp: byId('v-lamp'),
			glow: byId('v-glow'),
			dim: byId('v-dim'),
			sheet: byId('v-sheet'),
			items: root.querySelectorAll('.v-item'),
			total: byId('v-total'),
			sign: byId('v-sign'),
			beam: byId('v-beam'),
			sun: byId('v-sun'),
			warm: byId('v-warm')
		};

		/*
		 * Opening close-up: scale the scene about its top-left corner so the tea cup
		 * sits in the arched window of the cover, while the scene still covers the
		 * whole viewport (the window opens to full screen on scroll).
		 * Recomputed on every refresh (resize/orientation).
		 */
		var CUP = { x: 324, y: 575 }; // in SVG viewBox units (720 × 800)
		var hero = { s: 1, x: 0, y: 0, open: 1 };
		function boxIn(node, ancestor) {
			// Layout box relative to an ancestor, ignoring transforms (offsets are untransformed).
			var x = 0, y = 0, n = node;
			while (n && n !== ancestor) { x += n.offsetLeft; y += n.offsetTop; n = n.offsetParent; }
			return { x: x, y: y, w: node.offsetWidth, h: node.offsetHeight };
		}
		function measureHero() {
			var W = el.pin.clientWidth;
			var H = el.pin.clientHeight;
			var cl = visual.offsetLeft;
			var ct = visual.offsetTop;
			var cw = visual.offsetWidth;
			var ch = visual.offsetHeight;
			var k = Math.max(cw / 720, ch / 800);
			var cupX = (cw - 720 * k) / 2 + CUP.x * k;
			var cupY = (ch - 800 * k) / 2 + CUP.y * k;
			var mobile = W <= 900;
			var win = boxIn(el.win, el.pin);
			// The cup sits in the lower middle of the arch, under the curve.
			var tx = win.x + win.w / 2;
			var ty = win.y + win.h * (mobile ? 0.6 : 0.62);
			// Zoom enough to cover the screen AND to put the cup at (tx, ty) with
			// scene left on every side of it (otherwise the cover clamp drags it off).
			var s = 1.04 * Math.max(
				W / cw, H / ch, mobile ? 2.1 : 2.6,
				tx / cupX, ty / cupY, (W - tx) / (cw - cupX), (H - ty) / (ch - cupY)
			);
			var x = tx - cl - cupX * s;
			var y = ty - ct - cupY * s;
			x = Math.min(-cl, Math.max(W - cl - cw * s, x));
			y = Math.min(-ct, Math.max(H - ct - ch * s, y));
			// How far the arch must grow (about its own origin) to uncover the whole screen.
			var open = 2.6 * Math.max(W / Math.max(win.w, 1), H / Math.max(win.h, 1));
			hero = { s: s, x: x, y: y, open: open };
		}

		/*
		 * Until the visitor shows an intent to scroll, the opening is a still: the same
		 * close-up, placed with one measurement and one transform. The scrubbed timeline
		 * (SplitText, ~120 tweens, the pin) is built on the first wheel, touch, key,
		 * pointer movement, click or scroll, so it doesn't block the main thread while the
		 * page loads. The pin's scroll distance is reserved now and the still is held in
		 * place with position: sticky (visit.css), so nothing moves when it's built.
		 */
		var spacer = root.querySelector('.visit__spacer');
		var SCROLL_SCREENS = 6;
		function placeStill() {
			measureHero();
			visual.style.transformOrigin = '0 0';
			visual.style.transform = 'translate(' + hero.x + 'px, ' + hero.y + 'px) scale(' + hero.s + ')';
			visual.style.setProperty('--zoom', String(hero.s));
			spacer.style.paddingBottom = Math.round(window.innerHeight * SCROLL_SCREENS) + 'px';
		}
		placeStill();
		root.classList.add('is-still');
		html.classList.remove('visit-boot');

		// Snapping holds off while an in-page link (e.g. "Prices" in the menu) scrolls the page
		// past the story; otherwise the long smooth scroll can be caught and snapped to a state.
		// Listening from the start also catches a click that is itself the first intent.
		var holdSnap = false;
		var holdTimer = 0;
		var release = function () { holdSnap = false; };
		var onLinkClick = function (e) {
			var a = e.target.closest && e.target.closest('a[href*="#"]');
			if (!a || a.pathname !== window.location.pathname || !a.hash || root.contains(document.getElementById(a.hash.slice(1)))) { return; }
			holdSnap = true;
			linkScrolling = true;
			clearTimeout(holdTimer);
			holdTimer = setTimeout(function () { release(); scrollDone(); }, 3000);
		};
		// A link's smooth scroll is in flight: building now would stop it (a ScrollTrigger refresh
		// puts the scroll position back), so the build waits until it lands. The sticky still
		// keeps the opening in place meanwhile.
		var linkScrolling = false;
		var afterScroll = null;
		var scrollDone = function () {
			linkScrolling = false;
			if (afterScroll) { var run = afterScroll; afterScroll = null; run(); }
		};
		window.addEventListener('scrollend', scrollDone);
		var userScroll = ['wheel', 'touchstart'];
		document.addEventListener('click', onLinkClick, true);
		userScroll.forEach(function (t) { window.addEventListener(t, release, { passive: true }); });

		// 'click' covers activation without pointer events (assistive tech, keyboard), caught in the
		// capture phase so the scene exists before an in-page link starts its smooth scroll.
		var intents = ['wheel', 'touchstart', 'keydown', 'pointerdown', 'pointermove', 'click', 'scroll'];
		var built = null;
		var onIntent = function () {
			if (built) { return; }
			intents.forEach(function (t) { window.removeEventListener(t, onIntent, true); });
			window.removeEventListener('resize', placeStill);
			// The pin's distance is already reserved, so the page is the same height before and
			// after the build; but refreshing briefly removes the pin spacing, which can pull the
			// scroll position back (e.g. right after a jump to a #fragment). Put it back.
			built = true;
			loadGsap().then(function buildNow() {
				if (stopped) { return; }
				if (linkScrolling && 'onscrollend' in window) { afterScroll = buildNow; return; }
				var y = window.scrollY;
				visual.style.transform = '';
				spacer.style.paddingBottom = '';
				root.classList.remove('is-still');
				var undo = null;
				scene = gsap.context(function () { undo = buildScene(); });
				scene.add(function () { return undo; }); // reverted with the context
				if (Math.abs(window.scrollY - y) > 1) { window.scrollTo(0, y); }
				// Building refreshes ScrollTrigger, which stops a smooth scroll already under way
				// (e.g. the link click that was the first intent): main.js resumes it.
				document.dispatchEvent(new CustomEvent('dentista:scene'));
			}, function () {
				// GSAP could not be loaded: show the readable static story instead.
				if (!stopped) { stopAll(); stopMode = staticMode(); }
			});
		};
		var stopped = false;
		var scene = null;
		intents.forEach(function (t) { window.addEventListener(t, onIntent, { capture: true, passive: true }); });
		window.addEventListener('resize', placeStill);
		if (document.fonts) { document.fonts.ready.then(function () { if (!built && !stopped) { placeStill(); } }); }
		if (document.readyState === 'complete') { prefetchGsap(); } else { window.addEventListener('load', prefetchGsap); }
		// Already scrolled (reload mid-page, or a link to a later chapter): build right away.
		if (window.scrollY > 0) { onIntent(); }

		function buildScene() {
			/* Headings reveal word by word through masks (falls back to a plain fade). */
			var splits = steps.map(function (s) {
				var h = s.querySelector('.visit__title');
				return window.SplitText ? new window.SplitText(h, { type: 'words', mask: 'words' }) : { words: [h], revert: function () {} };
			});
			var rest = steps.map(function (s) { return s.querySelectorAll('.visit__text, .visit__notes li, .visit__cta'); });

			measureHero();
			window.ScrollTrigger.addEventListener('refreshInit', measureHero);
			window.ScrollTrigger.config({ autoRefreshEvents: 'visibilitychange,resize' });

			/* Initial state = opening close-up of the arrival scene. */
			gsap.set(visual, { transformOrigin: '0 0' });
			gsap.set(el.copy, { autoAlpha: 0 });
			gsap.set(el.caption, { opacity: 0 });
			gsap.set(el.arrive, { opacity: 1, x: 0 });
			gsap.set(el.chair, { opacity: 0, x: 180, scale: 1, transformOrigin: '30% 60%' });
			gsap.set([el.blanket, el.phones], { opacity: 0 });
			gsap.set(el.pause, { opacity: 0, scale: 0.5, transformOrigin: '50% 50%' });
			gsap.set(el.circle, { attr: { r: 0 } });
			gsap.set([el.tooth, el.sign], { attr: { 'stroke-dasharray': 1, 'stroke-dashoffset': 1 } });
			gsap.set(el.contours, { opacity: 0 });
			gsap.set(el.scanline, { y: 0 });
			gsap.set(el.scanBar, { scaleX: 0, transformOrigin: '0% 50%' });
			gsap.set(el.callouts, { opacity: 0, x: -10 });
			gsap.set(el.lamp, { y: -320 });
			gsap.set(el.glow, { opacity: 0 });
			gsap.set(el.dim, { opacity: 0 });
			gsap.set(el.sheet, { y: 720, rotation: -8, transformOrigin: '50% 100%' });
			gsap.set(el.items, { opacity: 0, y: 10 });
			steps.forEach(function (s, i) {
				gsap.set(s, { opacity: i === 0 ? 1 : 0 });
				if (i > 0) {
					gsap.set(splits[i].words, { yPercent: 110 });
					gsap.set(rest[i], { opacity: 0, y: 14 });
				}
			});

			var clock = { m: 0 };
			var scan = { p: 0 };
			var money = { v: 0 };
			setClock(0);
			setCurrent(0);

			var HERO = 1.0;
			var LABELS = [1.0, 2.2, 3.7, 5.1, 6.5];
			var END = 7.1;

			var snapPoints = [0].concat(LABELS.map(function (l) { return l / END; }), [1]);
			var snapDir = window.ScrollTrigger.snapDirectional(snapPoints);

			var tl = gsap.timeline({
				defaults: { ease: 'power2.inOut' },
				scrollTrigger: {
					trigger: el.pin,
					start: 'top top',
					end: function () { return '+=' + Math.round(window.innerHeight * SCROLL_SCREENS); },
					pin: true,
				pinSpacer: root.querySelector('.visit__spacer'), // rendered in visit.php: no DOM move (and no second LCP) on pin
					scrub: 0.7,
					anticipatePin: 1,
					invalidateOnRefresh: true,
					snap: {
						snapTo: function (value, self) { return holdSnap ? value : snapDir(value, self.direction); },
						inertia: false, // always settle on the nearest state; never skip one on a fast flick
						duration: { min: 0.25, max: 0.8 },
						delay: 0.1,
						ease: 'power1.inOut'
					}
				},
				// Track the step from the timeline itself (not the scroll position): the scrubbed
				// timeline keeps catching up after scrolling stops, so this never goes stale.
				onUpdate: function () {
					var t = tl.time();
					var idx = 0;
					LABELS.forEach(function (l, i) { if (t >= l - 0.6) { idx = i; } });
					setCurrent(idx);
				}
			});
			tl.addLabel('hero', 0);
			LABELS.forEach(function (t, i) { tl.addLabel('s' + i, t); });

			var tickClock = function () { setClock(clock.m); };
			function clockTo(m, at, dur) {
				tl.to(clock, { m: m, duration: dur, ease: 'none', onUpdate: tickClock }, at);
			}
			function swapText(from, to, at) {
				tl.to(rest[from], { opacity: 0, duration: 0.2, ease: 'power1.in' }, at);
				tl.to(splits[from].words, { yPercent: -110, duration: 0.3, stagger: 0.015, ease: 'power2.in' }, at);
				tl.set(steps[from], { opacity: 0 }, at + 0.34);
				tl.set(steps[to], { opacity: 1 }, at + 0.34);
				tl.fromTo(splits[to].words, { yPercent: 110 }, { yPercent: 0, duration: 0.5, stagger: 0.035, ease: 'power3.out' }, at + 0.36);
				tl.fromTo(rest[to], { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.35, stagger: 0.05, ease: 'power2.out' }, at + 0.55);
			}

			/* Time passing: sunlight drifts across the floor, the room warms slightly. */
			tl.to(el.beam, { skewX: -24, x: 90, transformOrigin: '50% 0%', duration: END, ease: 'none' }, 0);
			tl.to(el.sun, { y: -26, duration: END, ease: 'none' }, 0);
			tl.to(el.warm, { opacity: 0.1, duration: END, ease: 'none' }, 0);

			/* Opening → 00:00: pull back from the tea cup into the room. */
			tl.fromTo(visual,
				{ scale: function () { return hero.s; }, '--zoom': function () { return hero.s; }, x: function () { return hero.x; }, y: function () { return hero.y; }, borderRadius: 0 },
				{ scale: 1, '--zoom': 1, x: 0, y: 0, borderRadius: 6, duration: 0.85, ease: 'power2.inOut', immediateRender: true }, 0.1);
			// The words leave first; then the arched window opens out to the whole screen.
			tl.to(el.heroCopy, { autoAlpha: 0, y: -24, duration: 0.25, ease: 'power1.in' }, 0.02);
			tl.fromTo(el.win, { scale: 1 }, { scale: function () { return hero.open; }, duration: 0.5, ease: 'power2.in', immediateRender: true }, 0.08);
			tl.to(el.hero, { autoAlpha: 0, duration: 0.02, ease: 'none' }, 0.58);
			tl.to(el.copy, { autoAlpha: 1, duration: 0.35, ease: 'power1.out' }, 0.62);
			tl.fromTo(splits[0].words, { yPercent: 110 }, { yPercent: 0, duration: 0.45, stagger: 0.035, ease: 'power3.out' }, 0.62);
			tl.fromTo(rest[0], { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.3, stagger: 0.05, ease: 'power2.out' }, 0.75);
			tl.to(el.caption, { opacity: 1, duration: 0.2 }, 0.85);

			/* 00:00 → 05:00  Arrive → Comfort */
			clockTo(minutes[1], 1.3, 0.9);
			swapText(0, 1, 1.3);
			tl.to(el.arrive, { x: -150, opacity: 0, duration: 0.55, ease: 'power2.in' }, 1.3);
			tl.to(el.chair, { x: 0, opacity: 1, duration: 0.7, ease: 'power3.out' }, 1.55);
			tl.fromTo(el.blanket, { y: -70, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4, ease: 'power2.out' }, 1.85);
			tl.fromTo(el.phones, { y: -40, opacity: 0 }, { y: 0, opacity: 1, duration: 0.35, ease: 'power2.out' }, 1.95);
			tl.to(el.pause, { opacity: 1, scale: 1, duration: 0.3, ease: 'back.out(2)' }, 2.0);

			/* 05:00 → 15:00  Comfort → 3D scan (circle opens from the headrest) */
			clockTo(minutes[2], 2.5, 1.1);
			swapText(1, 2, 2.55);
			tl.to(el.pause, { opacity: 0, scale: 0.6, duration: 0.2 }, 2.5);
			tl.to(el.chair, { scale: 1.18, duration: 0.6, ease: 'power2.in' }, 2.55);
			tl.to(el.circle, { attr: { r: 1100 }, duration: 0.6, ease: 'power2.in' }, 2.55);
			tl.to(el.tooth, { attr: { 'stroke-dashoffset': 0 }, duration: 0.55, ease: 'power1.inOut' }, 2.95);
			tl.to(el.contours, { opacity: 0.4, duration: 0.4 }, 3.1);
			tl.to(el.scanline, { y: 400, duration: 0.7, ease: 'none' }, 3.0);
			tl.to(el.scanBar, { scaleX: 1, duration: 0.7, ease: 'none' }, 3.0);
			tl.to(scan, {
				p: 100, duration: 0.7, ease: 'none',
				onUpdate: function () { el.pct.textContent = Math.round(scan.p) + '%'; }
			}, 3.0);
			tl.to(el.callouts, { opacity: 1, x: 0, duration: 0.25, stagger: 0.1, ease: 'power2.out' }, 3.35);

			/* 15:00 → 25:00  Scan → Clean (circle closes, lamp swings in) */
			clockTo(minutes[3], 3.95, 1.1);
			swapText(2, 3, 4.05);
			tl.to(el.callouts, { opacity: 0, duration: 0.15 }, 3.95);
			tl.to(el.circle, { attr: { r: 0 }, duration: 0.55, ease: 'power2.inOut' }, 4.0);
			tl.to(el.chair, { scale: 1, duration: 0.55, ease: 'power2.out' }, 4.0);
			tl.to(el.lamp, { y: 0, duration: 0.55, ease: 'power3.out' }, 4.3);
			tl.to(el.glow, { opacity: 1, duration: 0.35 }, 4.65);

			/* 25:00 → 50:00  Clean → Plan (written plan slides up) */
			clockTo(minutes[4], 5.35, 1.1);
			swapText(3, 4, 5.45);
			tl.to(el.glow, { opacity: 0.35, duration: 0.3 }, 5.35);
			tl.to(el.dim, { opacity: 0.22, duration: 0.4 }, 5.35);
			tl.to(el.sheet, { y: 0, rotation: -2, duration: 0.7, ease: 'power3.out' }, 5.4);
			tl.to(el.items, { opacity: 1, y: 0, duration: 0.25, stagger: 0.08, ease: 'power2.out' }, 5.85);
			tl.fromTo(money, { v: 0 }, {
				v: 48, duration: 0.3, ease: 'power1.out',
				onUpdate: function () { el.total.textContent = '$' + Math.round(money.v); }
			}, 6.0);
			tl.to(el.sign, { attr: { 'stroke-dashoffset': 0 }, duration: 0.35, ease: 'power1.inOut' }, 6.15);

			/* 50:00 → 60:00  The visit ends */
			clockTo(60, 6.55, 0.55);
			tl.to({}, { duration: 0.01 }, END - 0.01);

			/* Rail: jump to a step. */
			var onRail = function (e) {
				var i = parseInt(e.currentTarget.getAttribute('data-goto'), 10);
				var st = tl.scrollTrigger;
				var y = st.start + (st.end - st.start) * (LABELS[i] / tl.duration());
				window.scrollTo({ top: Math.round(y), behavior: 'smooth' });
			};
			railButtons.forEach(function (b) { b.addEventListener('click', onRail); });

			// A new pin queues a full refresh for the next frame, and a refresh restores the scroll
			// position it started from: it would cancel a smooth scroll begun by the same
			// interaction that built the scene (e.g. a first tap on "Find a time"). Refreshing
			// now, synchronously, settles everything first and makes the queued refresh a no-op.
			window.ScrollTrigger.refresh();

			return function () {
				window.ScrollTrigger.removeEventListener('refreshInit', measureHero);
				railButtons.forEach(function (b) { b.removeEventListener('click', onRail); });
				splits.forEach(function (s) { s.revert(); });
			};
		}

		return function () {
			stopped = true;
			if (scene) { scene.revert(); }
			intents.forEach(function (t) { window.removeEventListener(t, onIntent, true); });
			window.removeEventListener('resize', placeStill);
			window.removeEventListener('load', prefetchGsap);
			document.removeEventListener('click', onLinkClick, true);
			userScroll.forEach(function (t) { window.removeEventListener(t, release); });
			window.removeEventListener('scrollend', scrollDone);
			clearTimeout(holdTimer);
			visual.style.transform = '';
			visual.style.transformOrigin = '';
			visual.style.removeProperty('--zoom');
			spacer.style.paddingBottom = '';
			root.classList.remove('visit--animated', 'is-still');
		};
	}

	/* ---------- Mode: follows the reduced-motion setting, also when it changes ---------- */
	var reduce = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: true };
	var stopMode = null;
	function stopAll() { if (stopMode) { stopMode(); stopMode = null; } }
	function applyMode() {
		stopAll();
		stopMode = reduce.matches || !gsapUrls.length ? staticMode() : animatedMode();
	}
	applyMode();
	if (reduce.addEventListener) { reduce.addEventListener('change', applyMode); } else if (reduce.addListener) { reduce.addListener(applyMode); }
})();
