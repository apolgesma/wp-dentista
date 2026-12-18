/**
 * Browser test for the signature scroll story (dist/ build).
 * Scrolls through every state at desktop, mobile and reduced motion, checks
 * that text, clock and illustration stay in sync, and saves screenshots.
 * Usage: node scripts/qa-story.mjs   (set CHROME_PATH if needed)
 */
import { chromium } from 'playwright-core';
import { createServer } from 'node:http';
import { readFile, mkdir } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import { dirname, extname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const dist = join(root, 'dist');
const out = join(root, 'screenshots', 'story');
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
const EXPECT = [
	{ time: '00:00', title: 'Arrive to quiet.', show: ['v-arrive'], hide: ['v-chair', 'v-sheet'] },
	{ time: '05:00', title: 'Tell us how you like it.', show: ['v-chair', 'v-blanket', 'v-pause'], hide: ['v-arrive'] },
	{ time: '15:00', title: 'Four minutes. No goop.', show: ['v-scan'], hide: [] },
	{ time: '25:00', title: 'A clean at your pace.', show: ['v-chair', 'v-glow'], hide: ['v-pause'] },
	{ time: '50:00', title: 'Leave with a plan and a price.', show: ['v-sheet'], hide: [] },
];

async function state(page) {
	return page.evaluate(() => {
		const op = (id) => { const e = document.getElementById(id); return e ? parseFloat(getComputedStyle(e).opacity) : -1; };
		const cur = document.querySelector('.visit__step.is-current');
		const r = document.getElementById('v-scan-circle').getAttribute('r');
		const vis = document.querySelector('.visit__visual').getBoundingClientRect();
		const sheet = document.getElementById('v-sheet').getBoundingClientRect();
		const curOpacity = cur ? parseFloat(getComputedStyle(cur).opacity) : 0;
		return {
			time: document.querySelector('[data-visit-time]').textContent,
			title: cur ? cur.querySelector('h3').textContent : null,
			curOpacity,
			visibleTitles: [...document.querySelectorAll('.visit__step')].filter((s) => parseFloat(getComputedStyle(s).opacity) > 0.5).length,
			op: { 'v-arrive': op('v-arrive'), 'v-chair': op('v-chair'), 'v-blanket': op('v-blanket'), 'v-pause': op('v-pause'), 'v-glow': op('v-glow'), 'v-sheet': sheet.top < vis.bottom - 50 ? 1 : 0, 'v-scan': parseFloat(r) > 600 ? 1 : 0 },
			visTop: Math.round(vis.top),
			active: document.querySelector('.visit__rail .is-active')?.textContent.trim(),
		};
	});
}

async function runMotion(name, viewport) {
	const ctx = await browser.newContext({ viewport, deviceScaleFactor: 1 });
	const page = await ctx.newPage();
	const errors = [];
	page.on('pageerror', (e) => errors.push(e.message));
	page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
	page.on('requestfailed', (r) => errors.push('failed: ' + r.url()));
	await page.goto(base, { waitUntil: 'networkidle' });
	await page.waitForTimeout(400);

	check(`${name}: animated mode active`, await page.locator('.visit--animated').count() === 1);

	// Opening close-up: scene fills the viewport edge to edge, headline legible on its label, story copy hidden.
	const opening = () => page.evaluate(() => {
		const r = document.querySelector('.visit__visual').getBoundingClientRect();
		const h = document.querySelector('.visit__hero');
		const hr = h.getBoundingClientRect();
		const copy = getComputedStyle(document.querySelector('.visit__copy'));
		return {
			rect: [r.left, r.top, r.width, r.height].map((n) => Math.round(n)),
			// The scene must fill everything the headline label doesn't (on mobile the label spans the bottom).
			covers: r.left <= 0.5 && r.top <= 0.5 && r.right >= innerWidth - 0.5 &&
				r.bottom >= (hr.left <= 1 && hr.right >= innerWidth - 1 ? hr.top : innerHeight) - 0.5,
			heroVisible: parseFloat(getComputedStyle(h).opacity) > 0.95 && hr.bottom <= innerHeight + 1 && hr.top >= 0,
			copyHidden: parseFloat(copy.opacity) < 0.05 || copy.visibility === 'hidden',
			h1: document.querySelector('h1').textContent.trim(),
			triggers: window.ScrollTrigger ? ScrollTrigger.getAll().length : 0,
			gsap: !!window.gsap,
			still: document.querySelector('.visit').classList.contains('is-still'),
			boot: document.documentElement.classList.contains('visit-boot'),
		};
	});
	const checkOpening = (open, when) => {
		check(`${name}: opening scene covers the viewport (${when})`, open.covers, open.rect.join(','));
		check(`${name}: opening headline visible, story copy hidden (${when})`, open.heroVisible && open.copyHidden && open.h1 === 'Dentistry, unhurried.', open.h1);
	};

	// At load the opening is a still: no timeline or pin yet (built on the first intent to scroll).
	const still = await opening();
	check(`${name}: still opening at load, GSAP not loaded, timeline not built yet`, still.still && !still.boot && still.triggers === 0 && !still.gsap, JSON.stringify({ still: still.still, boot: still.boot, triggers: still.triggers, gsap: still.gsap }));
	check(`${name}: GSAP prefetched after load`, await page.evaluate(() => document.querySelectorAll('link[rel="prefetch"][href*="gsap"]').length === 3));
	checkOpening(still, 'still');
	check(`${name}: exactly one h1`, await page.locator('h1').count() === 1);

	// First intent (pointer movement) builds the scene; the opening must not move when it does.
	await page.mouse.move(viewport.width / 2, viewport.height / 2);
	await page.waitForTimeout(400);
	const built = await opening();
	check(`${name}: scene built on first intent`, !built.still && built.triggers > 0, `${built.triggers} triggers`);
	checkOpening(built, 'built');
	check(`${name}: building does not move the opening`, built.rect.every((n, i) => Math.abs(n - still.rect[i]) <= 1), `${still.rect} -> ${built.rect}`);
	await page.screenshot({ path: join(out, `${name}-00-opening.png`) });

	const st = await page.evaluate(() => {
		const t = ScrollTrigger.getAll().find((s) => s.pin);
		const tl = t.animation;
		return { start: t.start, end: t.end, labels: ['s0', 's1', 's2', 's3', 's4'].map((l) => tl.labels[l] / tl.duration()) };
	});
	check(`${name}: pin spans 6 viewports`, Math.abs((st.end - st.start) - viewport.height * 6) < 4, `${st.end - st.start}px`);

	const tops = [];
	for (let i = 0; i < 5; i++) {
		const y = Math.round(st.start + (st.end - st.start) * st.labels[i]) + 2;
		await page.evaluate((y) => window.scrollTo(0, y), y);
		await page.waitForTimeout(1500); // scrub + snap settle
		const s = await state(page);
		tops.push(s.visTop);
		const e = EXPECT[i];
		const shown = e.show.every((id) => s.op[id] > 0.9);
		const hidden = e.hide.every((id) => s.op[id] < 0.1);
		check(`${name}: step ${i + 1} text in sync`, s.title === e.title && s.curOpacity > 0.95 && s.visibleTitles === 1, `${s.title} (${s.visibleTitles} visible)`);
		check(`${name}: step ${i + 1} clock ${e.time}`, s.time === e.time, s.time);
		check(`${name}: step ${i + 1} illustration state`, shown && hidden, JSON.stringify(s.op));
		check(`${name}: step ${i + 1} rail active`, s.active && s.active.includes(['Arrive', 'Comfort', 'Scan', 'Clean', 'Plan'][i]), s.active);
		await page.screenshot({ path: join(out, `${name}-${i + 1}-${['arrive', 'comfort', 'scan', 'clean', 'plan'][i]}.png`) });

		if (i < 4) {
			// Mid-transition frame (between this state and the next).
			const mid = Math.round(st.start + (st.end - st.start) * ((st.labels[i] + st.labels[i + 1]) / 2 + 0.03));
			await page.evaluate((y) => window.scrollTo(0, y), mid);
			await page.waitForTimeout(250);
			await page.screenshot({ path: join(out, `${name}-${i + 1}b-transition.png`) });
		}
	}
	check(`${name}: scene stays pinned (visual does not move)`, Math.max(...tops) - Math.min(...tops) <= 2, tops.join(','));

	// A fast jump into the middle of a transition settles on the nearest step (never skips ahead).
	await page.evaluate((y) => window.scrollTo(0, y), Math.round(st.start + (st.end - st.start) * st.labels[1]) + 2);
	await page.waitForTimeout(1200);
	const flickTo = Math.round(st.start + (st.end - st.start) * (st.labels[1] + (st.labels[2] - st.labels[1]) * 0.7));
	await page.evaluate((y) => window.scrollTo(0, y), flickTo);
	await page.waitForTimeout(2200);
	const flick = await state(page);
	check(`${name}: fast flick settles on the nearest step`, flick.title === EXPECT[2].title, flick.title);

	// Leaving the pin releases the scene and reaches the closing section.
	await page.evaluate((y) => window.scrollTo(0, y), st.end + 200);
	await page.waitForTimeout(1200);
	const closingVisible = await page.evaluate(() => { const r = document.getElementById('care').getBoundingClientRect(); return r.top < innerHeight; });
	check(`${name}: scroll continues past the story`, closingVisible);
	const leaving = await state(page);
	check(`${name}: state is final after a fast scroll out (rail + text on "Plan")`, leaving.title === EXPECT[4].title && /Plan/.test(leaving.active || ''), `${leaving.title} / ${leaving.active}`);
	await page.screenshot({ path: join(out, `${name}-6-after.png`) });

	// Rail navigation jumps to a state.
	await page.evaluate((y) => window.scrollTo(0, y), Math.round(st.start + (st.end - st.start) * st.labels[0]) + 2);
	await page.waitForTimeout(900);
	await page.click('.visit__rail [data-goto="3"]');
	await page.waitForTimeout(2600);
	const afterRail = await state(page);
	check(`${name}: rail button jumps to "Clean"`, afterRail.title === EXPECT[3].title, afterRail.title);

	// Scrolling backwards restores earlier states.
	await page.evaluate((y) => window.scrollTo(0, y), Math.round(st.start + (st.end - st.start) * st.labels[0]) + 2);
	await page.waitForTimeout(1500);
	const back = await state(page);
	check(`${name}: reverse scroll restores arrival`, back.title === EXPECT[0].title && back.op['v-arrive'] > 0.9 && back.op['v-chair'] < 0.1, back.title);

	const overflow = await page.evaluate(() => document.documentElement.scrollWidth > innerWidth);
	check(`${name}: no horizontal overflow`, !overflow);
	check(`${name}: no console errors`, errors.length === 0, errors.join(' | '));
	await ctx.close();
}

async function runReduced(name, viewport) {
	const ctx = await browser.newContext({ viewport, reducedMotion: 'reduce' });
	const page = await ctx.newPage();
	const errors = [];
	page.on('pageerror', (e) => errors.push(e.message));
	await page.goto(base, { waitUntil: 'networkidle' });
	check(`${name}: no pinning in reduced motion`, await page.locator('.visit--animated').count() === 0 && await page.evaluate(() => !window.ScrollTrigger || ScrollTrigger.getAll().filter((s) => s.pin).length === 0));
	for (let i = 0; i < 5; i++) {
		await page.locator(`.visit__step[data-step="${i}"] h3`).evaluate((h) => h.scrollIntoView({ block: 'center' }));
		await page.waitForTimeout(300);
		const s = await page.evaluate(() => ({ state: document.querySelector('.visit__visual').dataset.state, time: document.querySelector('[data-visit-time]').textContent }));
		check(`${name}: step ${i + 1} switches illustration instantly`, s.state === String(i), `state=${s.state}`);
		if (i === 2) { await page.screenshot({ path: join(out, `${name}-scan.png`) }); }
	}
	check(`${name}: no console errors`, errors.length === 0, errors.join(' | '));
	await ctx.close();
}

async function runNoJs(name) {
	const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 }, javaScriptEnabled: false });
	const page = await ctx.newPage();
	await page.goto(base);
	const titles = await page.$$eval('.visit__step h3', (h) => h.map((x) => getComputedStyle(x.closest('li')).opacity));
	check(`${name}: all five steps readable without JS`, titles.length === 5 && titles.every((o) => o === '1'));
	await page.locator('.visit__step[data-step="2"]').scrollIntoViewIfNeeded();
	await page.screenshot({ path: join(out, `${name}.png`) });
	await ctx.close();
}

await runMotion('desktop', { width: 1440, height: 900 });
await runMotion('laptop', { width: 1280, height: 720 });
await runMotion('mobile', { width: 390, height: 844 });
await runReduced('reduced', { width: 1280, height: 800 });
await runNoJs('nojs');

await browser.close();
server.close();
const failed = results.filter((r) => !r).length;
console.log(`\n${results.length - failed}/${results.length} checks passed`);
process.exit(failed ? 1 : 0);
