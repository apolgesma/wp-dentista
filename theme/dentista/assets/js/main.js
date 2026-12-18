/**
 * Dentista — vanilla JS (shared by the WordPress theme and static preview).
 * No dependencies. Respects prefers-reduced-motion.
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

	/* ---------- Header: scrolled state ---------- */
	var header = $('.site-header');
	function onScroll() {
		if (header) { header.classList.toggle('is-scrolled', window.scrollY > 8); }
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* ---------- Mobile menu ---------- */
	var toggle = $('.nav-toggle');
	var nav = $('#primary-nav');
	function setNav(open) {
		document.body.classList.toggle('nav-open', open);
		if (toggle) {
			toggle.setAttribute('aria-expanded', String(open));
		}
	}
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			setNav(toggle.getAttribute('aria-expanded') !== 'true');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) { setNav(false); }
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && document.body.classList.contains('nav-open')) {
				setNav(false);
				toggle.focus();
			}
		});
		var mq = window.matchMedia('(min-width: 921px)');
		var closeOnDesktop = function () { if (mq.matches) { setNav(false); } };
		if (mq.addEventListener) { mq.addEventListener('change', closeOnDesktop); }
	}

	/* ---------- Smooth scrolling for in-page links (with focus management) ---------- */
	// Chapters off-screen skip rendering (content-visibility) and stand in at an estimated
	// height until they are near the viewport, so a long smooth scroll can end a little off
	// as the chapters it passes render at their real height. When it ends, check where the
	// target landed and glide the rest of the way (at most a few short corrections).
	var scrolling = null; // the in-page target being scrolled to, until it lands
	function scrollToTarget(target, tries) {
		tries = tries || 0;
		scrolling = target;
		var before = target.getBoundingClientRect().top;
		target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
		if (tries >= 3) { return; }
		var done = false;
		var settle = function () {
			if (done) { return; }
			done = true;
			window.removeEventListener('scrollend', settle);
			var margin = parseFloat(getComputedStyle(target).scrollMarginTop) || 0;
			var off = target.getBoundingClientRect().top - margin;
			// Stop if it landed, or if the page cannot scroll any further toward it.
			var atEnd = off > 0 && window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 1;
			if (Math.abs(off) > 2 && !atEnd && Math.abs(off) < Math.abs(before)) { scrollToTarget(target, tries + 1); } else if (scrolling === target) { scrolling = null; }
		};
		if ('onscrollend' in window) { window.addEventListener('scrollend', settle); }
		setTimeout(settle, reduceMotion ? 50 : 1600); // no scrollend event (older Safari), or nothing to scroll
	}
	// The homepage story builds its scene on the first interaction, and that stops a smooth
	// scroll begun by the same click (visit.js): carry on to the target once it's built.
	document.addEventListener('dentista:scene', function () { if (scrolling) { scrollToTarget(scrolling); } });
	window.addEventListener('wheel', function () { scrolling = null; }, { passive: true });
	window.addEventListener('touchstart', function () { scrolling = null; }, { passive: true });

	document.addEventListener('click', function (e) {
		var link = e.target.closest('a[href*="#"]');
		if (!link || e.defaultPrevented) { return; }
		var url;
		try { url = new URL(link.href, window.location.href); } catch (err) { return; }
		if (url.pathname !== window.location.pathname || url.origin !== window.location.origin || !url.hash || url.hash === '#') { return; }
		var target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
		if (!target) { return; }
		e.preventDefault();
		scrollToTarget(target);
		if (window.history && history.pushState) { history.pushState(null, '', url.hash); }
		if (!target.hasAttribute('tabindex')) { target.setAttribute('tabindex', '-1'); }
		target.focus({ preventScroll: true });
	});

	/* ---------- Active nav link on scroll ---------- */
	var navLinks = $$('.primary-nav .menu a[href*="#"]');
	if ('IntersectionObserver' in window && navLinks.length) {
		var map = {};
		navLinks.forEach(function (a) {
			var id = a.hash && a.hash.slice(1);
			var sec = id && document.getElementById(id);
			if (sec) { map[id] = a; }
		});
		var spy = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting && map[en.target.id]) {
					navLinks.forEach(function (a) { a.classList.remove('is-active'); });
					map[en.target.id].classList.add('is-active');
				}
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		Object.keys(map).forEach(function (id) { spy.observe(document.getElementById(id)); });
	}

	/* ---------- Sticky CTA: show after the hero, hide near the form and footer ---------- */
	var sticky = $('[data-sticky-cta]');
	var hero = $('.visit__hero');
	var contact = $('#contact');
	if (sticky && 'IntersectionObserver' in window) {
		var pastHero = !hero;
		var inContact = false;
		var inStory = false;
		var story = $('.visit__pin');
		var inFooter = false;
		var footer = $('.site-footer');
		var render = function () { sticky.classList.toggle('is-visible', pastHero && !inContact && !inStory && !inFooter); };
		// The footer closes with its own "Reserve a first visit" link.
		if (footer) {
			new IntersectionObserver(function (en) { inFooter = en[0].isIntersecting; render(); }).observe(footer);
		}
		// The pinned story has its own CTA; keep the bar out of its way.
		if (story) {
			new IntersectionObserver(function (en) { inStory = en[0].isIntersecting; render(); }, { threshold: 0.5 }).observe(story);
		}
		if (hero) {
			new IntersectionObserver(function (en) { pastHero = !en[0].isIntersecting; render(); }, { rootMargin: '-120px 0px 0px 0px' }).observe(hero);
		}
		if (contact) {
			new IntersectionObserver(function (en) { inContact = en[0].isIntersecting; render(); }, { threshold: 0.25 }).observe(contact);
		}
		render();
	} else if (sticky) {
		sticky.classList.add('is-visible');
	}
})();
