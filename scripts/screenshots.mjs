/**
 * Overview screenshots of the dist/ build: opening at desktop and mobile,
 * mobile menu, 404, and the WordPress theme thumbnail (theme/dentista/screenshot.png).
 * Section and story screenshots come from qa.mjs and qa-story.mjs.
 * Usage: node scripts/screenshots.mjs   (set CHROME_PATH if needed)
 */
import { chromium } from 'playwright-core';
import { createServer } from 'node:http';
import { readFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import { dirname, extname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const dist = join(root, 'dist');
const out = join(root, 'screenshots');
const types = { '.html': 'text/html', '.css': 'text/css', '.js': 'text/javascript', '.svg': 'image/svg+xml', '.woff2': 'font/woff2' };
const server = createServer(async (req, res) => {
	const p = new URL(req.url, 'http://x').pathname;
	try { res.writeHead(200, { 'Content-Type': types[extname(p)] || 'text/html' }).end(await readFile(join(dist, p === '/' ? 'index.html' : p))); }
	catch { res.writeHead(404).end(); }
}).listen(0);
const base = `http://localhost:${server.address().port}/`;
const exe = process.env.CHROME_PATH || [join(process.env.LOCALAPPDATA || '', 'ms-playwright/chromium-1248/chrome-win64/chrome.exe')].find(existsSync);
const browser = await chromium.launch({ executablePath: exe });

async function shot(path, viewport, url = base, before) {
	const page = await browser.newPage({ viewport, deviceScaleFactor: 1 });
	await page.goto(url, { waitUntil: 'networkidle' });
	await page.waitForTimeout(1200);
	if (before) { await before(page); }
	await page.screenshot({ path });
	await page.close();
	console.log('saved', path);
}

await shot(join(out, 'desktop-hero.png'), { width: 1440, height: 900 });
await shot(join(out, 'mobile-hero.png'), { width: 390, height: 844 });
await shot(join(out, 'laptop-hero.png'), { width: 1280, height: 720 });
await shot(join(out, 'desktop-opening.png'), { width: 1440, height: 900 }, base, async (p) => { await p.evaluate(() => window.scrollTo(0, innerHeight * 0.35)); await p.waitForTimeout(1500); });
await shot(join(out, 'mobile-menu.png'), { width: 390, height: 844 }, base, async (p) => { await p.click('.nav-toggle'); await p.waitForTimeout(600); });
await shot(join(out, '404.png'), { width: 1440, height: 900 }, base + '404.html');
await shot(join(root, 'theme', 'dentista', 'screenshot.png'), { width: 1200, height: 900 });

await browser.close();
server.close();
