/**
 * Dentista: homepage chapters 02–09.
 * Everything works without GSAP; GSAP only adds one-time reveals, and those
 * are skipped entirely when the visitor prefers reduced motion.
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
	var money = function (n) { return '$' + Math.round(n).toLocaleString('en-US'); };
	var pad = function (n) { return (n < 10 ? '0' : '') + n; };

	/* ---------- 02 Care menu: expandable rows ---------- */
	$$('.care__item').forEach(function (item) {
		var btn = $('.care__toggle', item);
		var panel = $('.care__panel', item);
		function set(open) {
			item.classList.toggle('is-open', open);
			btn.setAttribute('aria-expanded', String(open));
			if (open) { panel.removeAttribute('inert'); } else { panel.setAttribute('inert', ''); }
		}
		set(false);
		btn.addEventListener('click', function () { set(btn.getAttribute('aria-expanded') !== 'true'); });
	});

	/* ---------- Links that pre-fill the request form ---------- */
	var form = $('#appointment-form');
	document.addEventListener('click', function (e) {
		var link = e.target.closest('[data-service], [data-message]');
		if (!link || !form) { return; }
		var service = link.getAttribute('data-service');
		var message = link.getAttribute('data-message');
		var select = $('#f-service', form);
		if (service && select) {
			Array.prototype.forEach.call(select.options, function (opt) {
				if (opt.textContent.trim() === service) { select.value = opt.value; }
			});
		}
		var msg = $('#f-message', form);
		if (message && msg && !msg.value) {
			msg.value = message;
			// The note lives in the folded "comfort preferences" part; show it.
			var more = msg.closest('[data-request-more]');
			if (more) { more.open = true; }
		}
	});

	/* ---------- 01 Opening: "I'd like [reason], [when]." ---------- */
	var start = $('.visit__start');
	if (start) {
		var reason = $('[data-start-reason]', start);
		var whenSelect = $('[data-start-when]', start);
		var whenWrap = $('[data-start-when-wrap]', start);
		var routine = $('[data-start-routine]', start);
		var urgent = $('[data-start-urgent]', start);

		// "Something hurts" swaps the button for a call: pain shouldn't wait on a form.
		var syncReason = function () {
			var hurts = reason.value === 'Emergencies';
			routine.hidden = hurts;
			urgent.hidden = !hurts;
			if (whenWrap) { whenWrap.hidden = hurts; }
		};
		reason.addEventListener('change', syncReason);
		syncReason();

		// "Find a time": carry both answers into the request form. It never submits anything.
		$('[data-start-go]', start).addEventListener('click', function () {
			if (!form) { return; }
			var select = $('#f-service', form);
			Array.prototype.forEach.call(select.options, function (opt) {
				if (opt.textContent.trim() === reason.value) { select.value = opt.value; }
			});
			var match = whenSelect && $('input[name="when"][value="' + whenSelect.value + '"]', form);
			if (match) { match.checked = true; }
			// Smooth-scroll is handled globally (main.js); then put the cursor in the first empty field.
			setTimeout(function () { $('#f-name', form).focus({ preventScroll: true }); }, reduceMotion ? 0 : 900);
		});
	}

	/* ---------- 03 Figures in the letter's margin ---------- */
	// The figures are never counted up: a half-finished count ("2.9 average
	// review score") is a wrong claim on screen. The real number always shows;
	// figures still below the fold at load rise into place once, when reached.
	// The observer's first report says which figures start off-screen (no forced layout at load).
	var counters = $$('[data-counter]');
	if (!reduceMotion && 'IntersectionObserver' in window) {
		var seen = [];
		var countIo = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				var fig = en.target;
				var first = seen.indexOf(fig) < 0;
				if (first) { seen.push(fig); }
				if (en.isIntersecting) {
					countIo.unobserve(fig);
					fig.classList.remove('is-primed');
				} else if (first && en.boundingClientRect.top > 0) {
					fig.classList.add('is-primed'); // still below: rise into place when reached
				}
			});
		}, { rootMargin: '0px 0px -8% 0px' });
		counters.forEach(function (el, i) {
			var fig = el.closest('dd') || el;
			fig.style.transitionDelay = (i % 2) * 0.08 + 's';
			countIo.observe(fig);
		});
	}

	/* ---------- 05 Case notes: tabs + before/after ---------- */
	var tablist = $('.cases__tabs');
	var tabs = $$('.cases__tab');
	if (tablist && tabs.length) {
		var selectCase = function (i, focus) {
			tabs.forEach(function (t, n) {
				var on = n === i;
				t.setAttribute('aria-selected', String(on));
				t.tabIndex = on ? 0 : -1;
				document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
			});
			if (focus) { tabs[i].focus(); }
		};
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { selectCase(i); });
			t.addEventListener('keydown', function (e) {
				var to = null;
				if (e.key === 'ArrowRight') { to = (i + 1) % tabs.length; }
				if (e.key === 'ArrowLeft') { to = (i - 1 + tabs.length) % tabs.length; }
				if (e.key === 'Home') { to = 0; }
				if (e.key === 'End') { to = tabs.length - 1; }
				if (to !== null) { e.preventDefault(); selectCase(to, true); }
			});
		});
		tablist.hidden = false;
		selectCase(0);
	}
	$$('[data-compare]').forEach(function (stage) {
		var range = $('.cases__range', stage);
		var update = function () {
			stage.style.setProperty('--pos', range.value + '%');
			range.setAttribute('aria-valuetext', Math.round(range.value) + '% before, ' + Math.round(100 - range.value) + '% after');
		};
		range.addEventListener('input', function () { stage.setAttribute('data-touched', ''); update(); });
		update();
	});

	/* ---------- 06 Voices: one quote at a time ---------- */
	var stage = $('[data-voices]');
	var controls = $('[data-voices-controls]');
	if (stage && controls) {
		var quotes = $$('.voice', stage);
		var counter = $('[data-voices-current]', controls);
		var bar = $('[data-voices-bar]', controls);
		var current = 0;
		var show = function (i) {
			current = (i + quotes.length) % quotes.length;
			quotes.forEach(function (q, n) { q.classList.toggle('is-active', n === current); });
			counter.textContent = pad(current + 1);
			bar.style.setProperty('--p', (current + 1) / quotes.length);
		};
		$('[data-voices-prev]', controls).addEventListener('click', function () { show(current - 1); });
		$('[data-voices-next]', controls).addEventListener('click', function () { show(current + 1); });
		controls.hidden = false;
		show(0);
	}

	/* ---------- 07 Estimate sheet ---------- */
	$$('[data-calc]').forEach(function (sheet) {
		var select = $('select', sheet);
		var amount = $('[data-calc-amount]', sheet);
		var fee = $('[data-calc-fee]', sheet);
		var less = $('[data-calc-less]', sheet);
		var lessLabel = $('[data-calc-less-label]', sheet);
		var detail = $('[data-calc-detail]', sheet);
		var cta = $('[data-calc-cta]', sheet);
		var shown = parseFloat(amount.textContent.replace(/[^\d.]/g, '')) || 0;
		var raf = null;

		function animateTo(target) {
			if (raf) { cancelAnimationFrame(raf); }
			if (reduceMotion) { shown = target; amount.textContent = money(target); return; }
			var from = shown;
			var t0 = null;
			(function tick(ts) {
				if (t0 === null) { t0 = ts; }
				var p = Math.min((ts - t0) / 600, 1);
				shown = from + (target - from) * (1 - Math.pow(1 - p, 3));
				amount.textContent = money(shown);
				if (p < 1) { raf = requestAnimationFrame(tick); } else { shown = target; amount.textContent = money(target); }
			})(performance.now());
		}

		function calculate() {
			var opt = select.options[select.selectedIndex];
			var price = parseFloat(opt.getAttribute('data-price'));
			var coverage = parseFloat(opt.getAttribute('data-coverage'));
			var mode = $('input[name="coverage"]:checked', sheet).value;
			var off = 0;
			var label = 'Insurance pays about';
			var note;
			if (mode === 'ppo') {
				off = price * coverage;
				if (coverage >= 1) { note = 'Most PPO plans cover checkups and cleanings in full. We check your actual benefits before any visit.'; }
				else if (coverage > 0) { note = 'Assumes about ' + Math.round(coverage * 100) + '% PPO coverage. We check your actual benefits before any visit.'; }
				else { note = 'Cosmetic treatment is rarely covered by insurance.'; }
			} else if (mode === 'plan') {
				label = 'The Smile Plan saves';
				if (select.value === 'cleaning') { off = price; note = 'Two checkups and cleanings a year are included in the plan.'; }
				else { off = price * 0.2; note = 'Members save 20% on all other treatment.'; }
			} else {
				label = 'Covered';
				note = 'Our typical fee. Monthly financing is available for larger treatment.';
			}
			fee.textContent = money(price);
			lessLabel.textContent = label;
			less.textContent = '−' + money(off);
			detail.textContent = note;
			cta.setAttribute('data-message', 'Please send me an exact quote for: ' + opt.textContent.trim() + '.');
			animateTo(price - off);
		}
		sheet.addEventListener('change', calculate);
		sheet.addEventListener('submit', function (e) { e.preventDefault(); });
		calculate();
	});

	/* ---------- 08 Questions: one open at a time ---------- */
	$$('[data-faq]').forEach(function (wrap) {
		var items = $$('details', wrap);
		items.forEach(function (d) {
			d.addEventListener('toggle', function () {
				if (d.open) { items.forEach(function (o) { if (o !== d) { o.open = false; } }); }
			});
		});
	});

	/* ---------- 09 Request form validation ---------- */
	if (form) {
		var status = $('[data-form-status]', form);
		var required = $$('input[name="name"], input[name="phone"], input[name="email"]', form);
		var validators = {
			name: function (v) { return v.trim().length >= 2 ? '' : 'Please tell us your name.'; },
			phone: function (v) { return v.replace(/\D/g, '').length >= 10 ? '' : 'Please enter a 10-digit US phone number.'; },
			email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) ? '' : 'Please enter an email address like name@example.com.'; }
		};
		var check = function (input) {
			var msg = validators[input.name](input.value);
			var field = input.closest('.field');
			var err = $('[data-error]', field);
			field.classList.toggle('has-error', !!msg);
			input.setAttribute('aria-invalid', msg ? 'true' : 'false');
			err.id = err.id || input.id + '-error';
			err.textContent = msg;
			err.hidden = !msg;
			if (msg) { input.setAttribute('aria-describedby', err.id); } else { input.removeAttribute('aria-describedby'); }
			return !msg;
		};
		required.forEach(function (input) {
			input.addEventListener('blur', function () { if (input.value) { check(input); } });
			input.addEventListener('input', function () { if (input.closest('.field').classList.contains('has-error')) { check(input); } });
		});

		// Light phone formatting: (512) 555-0100
		var phone = $('input[name="phone"]', form);
		phone.addEventListener('input', function () {
			var d = phone.value.replace(/\D/g, '').replace(/^1(?=\d{10})/, '').slice(0, 10);
			if (d.length > 6) { phone.value = '(' + d.slice(0, 3) + ') ' + d.slice(3, 6) + '-' + d.slice(6); }
			else if (d.length > 3) { phone.value = '(' + d.slice(0, 3) + ') ' + d.slice(3); }
			else if (d.length) { phone.value = '(' + d; }
		});

		form.addEventListener('submit', function (e) {
			var firstBad = null;
			required.forEach(function (input) { if (!check(input) && !firstBad) { firstBad = input; } });
			if (firstBad) {
				e.preventDefault();
				firstBad.focus();
				if (status) { status.hidden = true; }
				return;
			}
			if (form.getAttribute('data-demo') === 'true') {
				e.preventDefault();
				status.hidden = false;
				status.setAttribute('data-type', 'success');
				status.textContent = 'Thank you, that all looks right. This is a demo preview, so nothing was sent or stored and no appointment was booked. In the WordPress theme this form emails the practice.';
				form.reset();
				var moreBox = $('[data-request-more]', form);
				if (moreBox) { moreBox.open = false; }
				status.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
			}
		});
	}

	/* ---------- One-time reveals (GSAP, motion allowed only) ----------
	   Triggered by IntersectionObserver rather than ScrollTrigger: observers cost nothing
	   on refresh/resize and stay correct while off-screen chapters skip rendering
	   (content-visibility in home.css). Only the pinned story uses ScrollTrigger.
	   GSAP isn't loaded with the page: visit.js loads it on the first intent to scroll (long
	   before these chapters are reached) and announces it with 'dentista:gsap'. */
	if (!('IntersectionObserver' in window)) { return; }
	if (window.gsap) { setupReveals(); } else { document.addEventListener('dentista:gsap', setupReveals, { once: true }); }

	function setupReveals() {
		var gsap = window.gsap;
		if (window.SplitText) { gsap.registerPlugin(window.SplitText); }

		gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', function (context) {
			var observers = [];
			// Run fn once, the first time el comes within `margin` of the viewport.
			var when = function (el, margin, fn) {
				var io = new IntersectionObserver(function (entries) {
					if (!entries[0].isIntersecting) { return; }
					io.disconnect();
					fn();
				}, { rootMargin: margin });
				io.observe(el);
				observers.push(io);
			};
			var REACHED = '0px 0px -12% 0px'; // the old ScrollTrigger start: 'top 88%'

			// Chapter headings rise line by line out of a mask. They are split (and their lines
			// lowered) half a screen before they are reached, then rise when they are.
			if (window.SplitText) {
				$$('[data-split]').forEach(function (el, i) {
					// context.add(name, fn) returns fn wrapped so what it creates later reverts with the context.
					when(el, '0px 0px 50% 0px', context.add('reveal' + i, function () {
						var played = false;
						var tween = null;
						window.SplitText.create(el, {
							type: 'lines',
							mask: 'lines',
							autoSplit: true,
							onSplit: function (self) {
								tween = gsap.from(self.lines, { yPercent: 105, duration: 1.2, ease: 'expo.out', stagger: 0.09, paused: !played });
								return tween;
							}
						});
						when(el, REACHED, function () { played = true; if (tween) { tween.play(); } });
					}));
				});
			}

			// The founder's signature writes itself once.
			// Only primed (hidden) while still below the fold, like the counters.
			var sig = $('.practice__signature path');
			if (sig) {
				var write = null;
				var sigIo = new IntersectionObserver(function (entries) {
					var en = entries[0];
					if (en.isIntersecting) {
						sigIo.disconnect();
						if (write) { write.play(); }
					} else if (!write && en.boundingClientRect.top > 0) {
						write = context.add('signature', function () {
							var len = sig.getTotalLength();
							return gsap.fromTo(sig, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 2.6, ease: 'power2.inOut', paused: true });
						})();
					}
				}, { rootMargin: REACHED });
				sigIo.observe(sig);
				observers.push(sigIo);
			}

			// The first comparison sweeps once to show that it can be dragged.
			var first = $('[data-compare]');
			if (first) {
				var range = $('.cases__range', first);
				var o = { v: 50 };
				var sweep = gsap.to(o, {
					keyframes: [{ v: 80, duration: 0.9, ease: 'power2.inOut' }, { v: 50, duration: 1.3, ease: 'expo.inOut' }],
					paused: true,
					onUpdate: function () {
						if (first.hasAttribute('data-touched')) { return; }
						range.value = o.v;
						first.style.setProperty('--pos', o.v + '%');
					}
				});
				when(first, '0px 0px -30% 0px', function () { sweep.play(); }); // was start: 'top 70%'
			}

			return function () { observers.forEach(function (io) { io.disconnect(); }); };
		});
	}
})();
