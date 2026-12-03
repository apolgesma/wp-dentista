/**
 * Copies third-party runtime files from node_modules into the theme
 * (they are committed, so the theme and Netlify need no npm install).
 * Usage: npm install && node scripts/vendor.mjs
 */
import { cpSync, mkdirSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const nm = join(root, 'node_modules');
const assets = join(root, 'theme', 'dentista', 'assets');

const copies = [
	['gsap/dist/gsap.min.js', 'vendor/gsap/gsap.min.js'],
	['gsap/dist/ScrollTrigger.min.js', 'vendor/gsap/ScrollTrigger.min.js'],
	['gsap/dist/SplitText.min.js', 'vendor/gsap/SplitText.min.js'],
	['gsap/README.md', 'vendor/gsap/README.md'],
	['@fontsource-variable/newsreader/files/newsreader-latin-opsz-normal.woff2', 'fonts/newsreader-opsz-normal.woff2'],
	['@fontsource-variable/newsreader/files/newsreader-latin-opsz-italic.woff2', 'fonts/newsreader-opsz-italic.woff2'],
	['@fontsource-variable/newsreader/LICENSE', 'fonts/LICENSE-newsreader.txt'],
	['@fontsource-variable/hanken-grotesk/files/hanken-grotesk-latin-wght-normal.woff2', 'fonts/hanken-grotesk-wght-normal.woff2'],
	['@fontsource-variable/hanken-grotesk/LICENSE', 'fonts/LICENSE-hanken-grotesk.txt'],
];

for (const [from, to] of copies) {
	const dest = join(assets, to);
	mkdirSync(dirname(dest), { recursive: true });
	cpSync(join(nm, from), dest);
	console.log('copied', to);
}
