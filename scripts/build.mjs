/**
 * Production build for the static Netlify preview.
 *
 * - copies static-preview/*.html and the theme's shared assets into dist/
 * - lightly minifies CSS (comments + whitespace); JS is copied as-is
 * - verifies that every local link/asset and in-page anchor resolves
 *
 * No dependencies: run with `node scripts/build.mjs`.
 */
import { cpSync, mkdirSync, readFileSync, readdirSync, rmSync, statSync, writeFileSync, existsSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const dist = join(root, 'dist');
const previewDir = join(root, 'static-preview');
const themeAssets = join(root, 'theme', 'dentista', 'assets');

rmSync(dist, { recursive: true, force: true });
mkdirSync(dist, { recursive: true });

for (const file of ['index.html', '404.html']) {
	if (!existsSync(join(previewDir, file))) {
		console.error(`Missing static-preview/${file}. Run: php scripts/render-static.php`);
		process.exit(1);
	}
	cpSync(join(previewDir, file), join(dist, file));
}
cpSync(themeAssets, join(dist, 'assets'), { recursive: true });
for (const extra of ['_headers', 'robots.txt']) {
	if (existsSync(join(previewDir, extra))) cpSync(join(previewDir, extra), join(dist, extra));
}

let before = 0;
let after = 0;
const cssDir = join(dist, 'assets', 'css');
for (const name of readdirSync(cssDir).filter((n) => n.endsWith('.css'))) {
	const cssPath = join(cssDir, name);
	const src = readFileSync(cssPath, 'utf8');
	const out = src
		.replace(/\/\*[\s\S]*?\*\//g, '')
		.replace(/\s*([{};,>])\s*/g, '$1')
		.replace(/\s{2,}/g, ' ')
		.trim();
	before += src.length;
	after += out.length;
	writeFileSync(cssPath, out);
}

/* ---------- Verification ---------- */
const errors = [];
const walk = (dir) => readdirSync(dir).flatMap((n) => {
	const p = join(dir, n);
	return statSync(p).isDirectory() ? walk(p) : [p];
});

for (const page of ['index.html', '404.html']) {
	const html = readFileSync(join(dist, page), 'utf8');
	const ids = new Set([...html.matchAll(/\sid="([^"]+)"/g)].map((m) => m[1]));
	const refs = [...html.matchAll(/\s(?:href|src)="([^"]+)"/g)].map((m) => m[1].replace(/&amp;/g, '&'))
		// scripts the story loads on demand (space-separated URLs)
		.concat([...html.matchAll(/\sdata-gsap="([^"]+)"/g)].flatMap((m) => m[1].split(/\s+/)));
	for (const ref of refs) {
		if (/^(https?:|mailto:|tel:|data:)/.test(ref)) continue;
		if (ref.startsWith('#')) {
			if (ref !== '#' && page === 'index.html' && !ids.has(ref.slice(1))) errors.push(`${page}: missing anchor ${ref}`);
			continue;
		}
		const [path, hash] = ref.split('#');
		if (path === '/' || path === '') {
			if (hash && page !== 'index.html') continue; // /#section on 404 -> homepage
			continue;
		}
		const target = join(dist, path.replace(/^\.?\//, ''));
		if (!existsSync(target)) errors.push(`${page}: missing file ${ref}`);
	}
	// Duplicate ids break anchors and aria references.
	const all = [...html.matchAll(/\sid="([^"]+)"/g)].map((m) => m[1]);
	const dup = all.filter((id, i) => all.indexOf(id) !== i);
	if (dup.length) errors.push(`${page}: duplicate ids ${[...new Set(dup)].join(', ')}`);
}

const files = walk(dist);
const size = files.reduce((n, f) => n + statSync(f).size, 0);
console.log(`dist/: ${files.length} files, ${(size / 1024).toFixed(1)} KB (CSS ${(before / 1024).toFixed(1)} -> ${(after / 1024).toFixed(1)} KB)`);

if (errors.length) {
	console.error('\nBuild verification failed:\n - ' + errors.join('\n - '));
	process.exit(1);
}
console.log('Verification passed: all local links, assets and anchors resolve.');
