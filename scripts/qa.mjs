/**
 * Browser test for homepage chapters 02–09 (dist/ build): interactions,
 * calculator maths, form validation + demo message, reduced motion, no-JS,
 * overflow and console errors. Saves section screenshots.
 * Usage: node scripts/qa.mjs   (set CHROME_PATH if needed; run qa-story.mjs for chapter 01)
 */
import { chromium } from 'playwright-core';
import { createServer } from 'node:http';
import { readFile, mkdir } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import { dirname, extname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const dist = join(root, 'dist');
const out = join(root, 'screenshots', 'home');
await mkdir(out, { recursive: true });

const types = { '.html': 'text/html', '.css': 'text/css', '.js': 'text/javascript', '.svg': 'image/svg+xml', '.woff2': 'font/woff2' };
const server = createServer(async (req, res) => {
	const p = new URL(req.url, 'http://x').pathname;
	try { res.writeHead(200, { 'Content-Type': types[extname(p)] || 'text/html' }).end(await readFile(join(dist, p === '/' ? 'index.html' : p))); }
	catch { res.writeHead(404).end(); }
}).listen(0);
const base = `http://localhost:${server.address().port}/`;
const exe = process.env.CHROME_PATH || [join(process.env.LOCALAPPDATA || '', 'ms-playwright/chromium-1248/chrome-win64/chrome.exe')].find(existsSync);
const browser = await chromium.launch({ executablePath: exe });

const results = [];
const check = (name, ok, extra = '') => { results.push(ok); console.log(`${ok ? 'PASS' : 'FAIL'}  ${name}${extra ? ' — ' + extra : ''}`); };
const SECTIONS = ['visit', 'care', 'practice', 'place', 'promises', 'cases', 'voices', 'prices', 'faq', 'contact'];

async function open(opts = {}) {
	const ctx = await browser.newContext({ viewport: opts.viewport || { width: 1440, height: 900 }, deviceScaleFactor: 1, reducedMotion: opts.reduce ? 'reduce' : 'no-preference', javaScriptEnabled: !opts.noJs });
	const page = await ctx.newPage();
	const errors = [];
	page.on('pageerror', (e) => errors.push(e.message));
	page.on('console', (m) => { if (m.type() === 'error') { errors.push(m.text()); } });
	await page.goto(base, { waitUntil: 'networkidle' });
	await page.waitForTimeout(600);
	// Keep the fixed reserve bar out of section screenshots (its behaviour is still tested by class).
	if (!opts.noJs) { await page.addStyleTag({ content: '.sticky-cta { visibility: hidden !important; }' }); }
	return { ctx, page, errors };
}
const goTo = async (page, id, wait = 1400) => {
	await page.evaluate((i) => document.getElementById(i).scrollIntoView({ block: 'start' }), id);
	await page.waitForTimeout(wait);
};
const overflow = (page) => page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);

async function interactions(name, viewport) {
	const { ctx, page, errors } = await open({ viewport });
	const ids = await page.evaluate(() => [...document.querySelectorAll('main > section[id]')].map((s) => s.id));
	check(`${name}: chapters in order`, JSON.stringify(ids) === JSON.stringify(SECTIONS), ids.join(','));

	// 01 Opening: headline and "I'd like …" sentence beside (desktop) or under (mobile) the arched window
	const mobile = viewport.width <= 900;
	const startShown = () => page.evaluate(() => { const c = document.querySelector('.visit__start'); const r = c.getBoundingClientRect(); return getComputedStyle(c.closest('.visit__hero')).visibility === 'visible' && parseFloat(getComputedStyle(c.closest('.hero__copy')).opacity) > 0.95 && r.top >= 0 && r.bottom <= innerHeight; });
	check(`${name}: opening sentence and button fully on screen`, await startShown());
	const layout = await page.evaluate(() => {
		const w = document.querySelector('.hero__window').getBoundingClientRect();
		const c = document.querySelector('.hero__copy').getBoundingClientRect();
		const v = document.querySelector('.visit__visual').getBoundingClientRect();
		const px = w.left + w.width / 2, py = w.top + w.height * 0.62;
		const clear = getComputedStyle(document.querySelector('.hero__window')).backgroundColor === 'rgba(0, 0, 0, 0)';
		return { apart: innerWidth > 900 ? c.right <= w.left : c.top >= w.bottom - 1, w: Math.round(w.width), h: Math.round(w.height), seesScene: clear && px > v.left && px < v.right && py > v.top && py < v.bottom };
	});
	check(`${name}: words and arched window do not overlap; the scene shows through the arch`, layout.apart && layout.w > 150 && layout.h > 120 && layout.seesScene, JSON.stringify(layout));
	await page.selectOption('#start-reason', 'Emergencies');
	check(`${name}: "Something hurts" offers a call instead`, await page.evaluate(() => document.querySelector('[data-start-routine]').hidden && !document.querySelector('[data-start-urgent]').hidden && document.querySelector('[data-start-urgent] a').href.startsWith('tel:') && document.querySelector('[data-start-when-wrap]').hidden));
	await page.selectOption('#start-reason', 'Whitening');
	await page.selectOption('#start-when', 'Saturday');
	await page.click('[data-start-go]');
	await page.waitForTimeout(2200);
	const carried = await page.evaluate(() => ({ svc: document.getElementById('f-service').value, when: document.querySelector('#appointment-form input[name="when"]:checked').value, focus: document.activeElement.id, top: Math.round(document.getElementById('contact').getBoundingClientRect().top) }));
	check(`${name}: Continue carries both answers to the form and focuses the name`, carried.svc === 'Whitening' && carried.when === 'Saturday' && carried.focus === 'f-name' && Math.abs(carried.top) < 120, JSON.stringify(carried));
	await page.evaluate(() => { document.getElementById('appointment-form').reset(); window.scrollTo(0, innerHeight * 0.9); });
	await page.waitForTimeout(1200);
	check(`${name}: the opening leaves once the story starts`, !(await startShown()));

	// 02 Care menu
	await goTo(page, 'care');
	const closed = await page.evaluate(() => [...document.querySelectorAll('.care__item')].every((i) => i.querySelector('.care__toggle').getAttribute('aria-expanded') === 'false' && i.querySelector('.care__panel').hasAttribute('inert') && i.querySelector('.care__panel').getBoundingClientRect().height < 2));
	check(`${name}: care rows start collapsed and inert`, closed);
	const row = page.locator('.care__toggle').nth(2);
	await row.click();
	await page.waitForTimeout(900);
	const opened = await page.evaluate(() => { const i = document.querySelectorAll('.care__item')[2]; return { exp: i.querySelector('.care__toggle').getAttribute('aria-expanded'), h: i.querySelector('.care__panel').getBoundingClientRect().height, inert: i.querySelector('.care__panel').hasAttribute('inert') }; });
	check(`${name}: care row expands`, opened.exp === 'true' && opened.h > 60 && !opened.inert, JSON.stringify(opened));
	if (name === 'desktop') { await page.locator('#care').screenshot({ path: join(out, `care-open-${name}.png`) }); }
	await page.locator('.care__item').nth(2).locator('.care__ask').click();
	await page.waitForTimeout(1600);
	const svc = await page.evaluate(() => ({ v: document.getElementById('f-service').value, top: document.getElementById('contact').getBoundingClientRect().top }));
	check(`${name}: "Ask about this" pre-selects the service and scrolls to the form`, svc.v === 'Whitening' && Math.abs(svc.top) < 120, JSON.stringify(svc));
	await goTo(page, 'care', 300);
	await row.click();
	await page.waitForTimeout(900);
	check(`${name}: care row collapses again`, await page.evaluate(() => document.querySelectorAll('.care__panel')[2].getBoundingClientRect().height < 2));

	// 03 Figures: the true values from the start, never a count from 0
	const primed = await page.evaluate(() => [...document.querySelectorAll('[data-counter]')].map((e) => e.textContent));
	check(`${name}: margin figures hold their real values before they are reached`, primed.join(' ') === '18 12,000 4.9 98', primed.join(' '));
	await goTo(page, 'practice', 2600);
	const tallies = await page.evaluate(() => [...document.querySelectorAll('[data-counter]')].map((e) => e.textContent));
	const shown = await page.evaluate(() => [...document.querySelectorAll('.tally dd')].every((d) => !d.classList.contains('is-primed') || d.getBoundingClientRect().top > innerHeight));
	check(`${name}: margin figures show their values once reached`, JSON.stringify(tallies) === JSON.stringify(['18', '12,000', '4.9', '98']) && shown, tallies.join(' '));

	// 05 Cases
	await goTo(page, 'cases', 2600);
	const tabsShown = await page.evaluate(() => !document.querySelector('.cases__tabs').hidden && document.querySelectorAll('.case:not([hidden])').length === 1);
	check(`${name}: case tabs shown, one case visible`, tabsShown);
	const tabRow = await page.evaluate(() => new Set([...document.querySelectorAll('.cases__tab')].map((t) => Math.round(t.getBoundingClientRect().top))).size);
	check(`${name}: case tabs sit on one line`, tabRow === 1, String(tabRow));
	const swept = await page.evaluate(() => document.querySelector('.cases__stage').style.getPropertyValue('--pos'));
	check(`${name}: compare settles at 50% after its intro sweep`, swept === '50%', swept);
	await page.locator('.cases__tab').nth(1).click();
	check(`${name}: second tab shows the veneer case`, await page.evaluate(() => !document.getElementById('case-1').hidden && document.getElementById('case-0').hidden && document.querySelector('.cases__tab[aria-selected="true"]').textContent.includes('veneers')));
	await page.keyboard.press('ArrowRight');
	check(`${name}: arrow keys move between case tabs`, await page.evaluate(() => document.activeElement.id === 'case-tab-2' && !document.getElementById('case-2').hidden));
	const pos = await page.evaluate(() => {
		const r = document.getElementById('case-range-2');
		r.value = 20; r.dispatchEvent(new Event('input', { bubbles: true }));
		const st = r.closest('.cases__stage');
		return { pos: st.style.getPropertyValue('--pos'), clip: getComputedStyle(st.querySelector('.cases__layer--before')).clipPath };
	});
	check(`${name}: dragging the comparison moves the split`, pos.pos === '20%' && pos.clip.includes('80%'), JSON.stringify(pos));
	if (name === 'desktop') { await page.locator('#cases').screenshot({ path: join(out, `cases-aligners-${name}.png`) }); }

	// 06 Voices
	await goTo(page, 'voices');
	const ctrlFirst = await page.evaluate(() => document.querySelector('.voices__controls').getBoundingClientRect().top < document.querySelector('.voices__foot .fine').getBoundingClientRect().top + (innerWidth > 680 ? 40 : 0));
	check(`${name}: review arrows come before the note`, ctrlFirst);
	await page.click('[data-voices-next]');
	await page.waitForTimeout(1200);
	const v2 = await page.evaluate(() => ({ count: document.querySelector('[data-voices-current]').textContent, active: [...document.querySelectorAll('.voice')].filter((v) => getComputedStyle(v).visibility === 'visible' && parseFloat(getComputedStyle(v).opacity) > 0.9).map((v) => v.querySelector('.voice__name').textContent) }));
	check(`${name}: next shows review 2 only`, v2.count === '02' && v2.active.length === 1 && v2.active[0] === 'Priya S.', JSON.stringify(v2));
	await page.click('[data-voices-prev]');
	await page.click('[data-voices-prev]');
	check(`${name}: previous wraps to the last review`, (await page.textContent('[data-voices-current]')) === '04');

	// 07 Estimate maths
	await goTo(page, 'prices');
	const calc = async (t, mode) => {
		await page.selectOption('#calc-treatment', t);
		await page.locator(`.seg input[value="${mode}"]`).check();
		await page.waitForTimeout(800);
		return page.textContent('[data-calc-amount]');
	};
	const cases = [['cleaning', 'ppo', '$0'], ['crown', 'ppo', '$650'], ['crown', 'plan', '$1,040'], ['crown', 'none', '$1,300'], ['cleaning', 'plan', '$0'], ['aligners', 'ppo', '$3,120'], ['whiten', 'ppo', '$399']];
	for (const [t, m, want] of cases) {
		const got = await calc(t, m);
		check(`${name}: estimate ${t} / ${m} = ${want}`, got === want, got);
	}
	await page.selectOption('#calc-treatment', 'implant');
	await page.click('[data-calc-cta]');
	await page.waitForTimeout(1500);
	const msg = await page.inputValue('#f-message');
	const moreOpen = await page.evaluate(() => document.querySelector('[data-request-more]').open);
	check(`${name}: "exact quote" pre-fills the message and unfolds it`, msg.includes('Single implant') && moreOpen, msg);
	await page.fill('#f-message', '');
	await page.evaluate(() => { document.querySelector('[data-request-more]').open = false; });

	// 08 Questions
	await goTo(page, 'faq');
	await page.locator('.qa__q').nth(2).click();
	await page.waitForTimeout(700);
	const faq = await page.evaluate(() => [...document.querySelectorAll('.qa')].map((d) => d.open));
	check(`${name}: opening a question closes the others`, JSON.stringify(faq) === JSON.stringify([false, false, true, false, false, false]), JSON.stringify(faq));
	const ansH = await page.evaluate(() => document.querySelectorAll('.qa__a')[2].getBoundingClientRect().height);
	check(`${name}: answer is visible`, ansH > 20, String(ansH));

	// 09 Form
	await goTo(page, 'contact');
	await page.click('.request__submit');
	const v = await page.evaluate(() => ({ errs: [...document.querySelectorAll('.field__error')].filter((e) => !e.hidden).length, focus: document.activeElement.id, inv: document.getElementById('f-name').getAttribute('aria-invalid'), desc: document.getElementById('f-name').getAttribute('aria-describedby') }));
	check(`${name}: empty submit shows three errors and focuses the name`, v.errs === 3 && v.focus === 'f-name' && v.inv === 'true' && v.desc === 'f-name-error', JSON.stringify(v));
	await page.fill('#f-name', 'Sam Rivera');
	await page.fill('#f-phone', '5125550199');
	check(`${name}: phone formats as typed`, (await page.inputValue('#f-phone')) === '(512) 555-0199');
	await page.fill('#f-email', 'sam@example');
	await page.click('.request__submit');
	check(`${name}: bad email blocks submit`, await page.evaluate(() => document.activeElement.id === 'f-email' && document.querySelector('[data-form-status]').hidden));
	await page.fill('#f-email', 'sam@example.com');
	await page.locator('#appointment-form .chip', { hasText: 'Saturday' }).click();
	const folded = await page.evaluate(() => { const d = document.querySelector('[data-request-more]'); return !d.open && document.getElementById('f-name').getBoundingClientRect().top < document.getElementById('f-email').getBoundingClientRect().top; });
	check(`${name}: contact details come first, comfort options folded away`, folded);
	await page.click('[data-request-more] > summary');
	await page.locator('#appointment-form .chip', { hasText: 'A weighted blanket' }).click();
	const chips = await page.evaluate(() => ({ when: document.querySelector('input[name="when"]:checked').value, comfort: [...document.querySelectorAll('input[name="comfort[]"]:checked')].map((i) => i.value) }));
	check(`${name}: time and comfort chips select`, chips.when === 'Saturday' && chips.comfort.join() === 'A weighted blanket', JSON.stringify(chips));
	if (name === 'desktop') { await page.locator('#contact').screenshot({ path: join(out, `contact-filled-${name}.png`) }); }
	await page.click('.request__submit');
	await page.waitForTimeout(600);
	const done = await page.evaluate(() => { const s = document.querySelector('[data-form-status]'); return { hidden: s.hidden, text: s.textContent, name: document.getElementById('f-name').value, when: document.querySelector('input[name="when"]:checked').value }; });
	check(`${name}: valid submit shows the demo notice (nothing sent) and resets`, !done.hidden && /nothing was sent/.test(done.text) && done.name === '' && done.when === 'Any time', JSON.stringify(done));
	const sticky = await page.evaluate(() => document.querySelector('[data-sticky-cta]').classList.contains('is-visible'));
	check(`${name}: sticky bar hides at the form`, !sticky);

	// Overflow at every chapter
	let worst = 0;
	for (const id of SECTIONS.slice(1)) { await goTo(page, id, 200); worst = Math.max(worst, await overflow(page)); }
	check(`${name}: no horizontal overflow`, worst <= 0, `${worst}px`);

	// Clean screenshots of each chapter
	const fresh = await open({ viewport });
	for (const id of SECTIONS.slice(1)) {
		await goTo(fresh.page, id, 1800);
		await fresh.page.locator(`#${id}`).screenshot({ path: join(out, `${id}-${name}.png`) });
	}
	check(`${name}: no console errors`, errors.length === 0 && fresh.errors.length === 0, [...errors, ...fresh.errors].join(' | '));
	await fresh.ctx.close();
	await ctx.close();
}

await interactions('desktop', { width: 1440, height: 900 });
await interactions('mobile', { width: 390, height: 844 });

// Reduced motion: no reveals or sweeps, final values shown at once, controls still work.
{
	const { ctx, page, errors } = await open({ reduce: true });
	await goTo(page, 'practice', 300);
	const r = await page.evaluate(() => ({
		split: document.querySelectorAll('[data-split] .line-mask, [data-split] [style*="translate"]').length,
		tallies: [...document.querySelectorAll('[data-counter]')].map((e) => e.textContent).join(' '),
		ring: getComputedStyle(document.querySelector('.map__ring')).display,
	}));
	check('reduced motion: headings are not split or moved', r.split === 0, String(r.split));
	check('reduced motion: counters show final values immediately', r.tallies === '18 12,000 4.9 98', r.tallies);
	check('reduced motion: map pulse removed', r.ring === 'none');
	await goTo(page, 'cases', 1500);
	check('reduced motion: no comparison sweep', (await page.evaluate(() => document.querySelector('.cases__stage').style.getPropertyValue('--pos'))) === '50%');
	await goTo(page, 'prices', 200);
	await page.selectOption('#calc-treatment', 'crown');
	check('reduced motion: estimate updates instantly', (await page.textContent('[data-calc-amount]')) === '$650');
	check('reduced motion: no console errors', errors.length === 0, errors.join(' | '));
	await ctx.close();
}

// No JavaScript: everything readable.
{
	const { ctx, page } = await open({ noJs: true });
	const n = await page.evaluate(() => ({
		panels: [...document.querySelectorAll('.care__panel')].filter((p) => p.getBoundingClientRect().height > 40).length,
		voices: [...document.querySelectorAll('.voice')].filter((v) => getComputedStyle(v).visibility === 'visible' && getComputedStyle(v).opacity === '1').length,
		cases: [...document.querySelectorAll('.case')].filter((c) => c.getBoundingClientRect().height > 100).length,
		tabs: getComputedStyle(document.querySelector('.cases__tabs')).display,
		controls: getComputedStyle(document.querySelector('[data-voices-controls]')).display,
		amount: document.querySelector('[data-calc-amount]').textContent,
		form: document.getElementById('appointment-form').getAttribute('data-demo'),
	}));
	check('no-JS: all care details readable', n.panels === 7, String(n.panels));
	check('no-JS: all reviews readable', n.voices === 4, String(n.voices));
	check('no-JS: all three cases shown, tabs hidden', n.cases === 3 && n.tabs === 'none', JSON.stringify(n));
	check('no-JS: review controls hidden', n.controls === 'none');
	check('no-JS: estimate shows its default figure', n.amount === '$0');
	check('static preview form is marked demo', n.form === 'true');
	await ctx.close();
}

await browser.close();
server.close();
const passed = results.filter(Boolean).length;
console.log(`\n${passed}/${results.length} checks passed`);
process.exit(passed === results.length ? 0 : 1);
