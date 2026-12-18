/**
 * Tiny static server for dist/ (npm start). Default port 4173.
 * Like Netlify, it compresses text responses (brotli or gzip) and sends long-lived
 * cache headers for /assets/, so local Lighthouse runs measure what production serves.
 */
import { createServer } from 'node:http';
import { readFile } from 'node:fs/promises';
import { brotliCompressSync, gzipSync, constants } from 'node:zlib';
import { dirname, extname, join, normalize, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const dist = resolve(dirname(fileURLToPath(import.meta.url)), '..', 'dist');
const port = Number(process.env.PORT) || 4173;
const types = {
	'.html': 'text/html; charset=utf-8', '.css': 'text/css; charset=utf-8', '.js': 'text/javascript; charset=utf-8',
	'.svg': 'image/svg+xml', '.png': 'image/png', '.woff2': 'font/woff2', '.txt': 'text/plain; charset=utf-8',
	'.md': 'text/markdown; charset=utf-8', '.json': 'application/json; charset=utf-8', '.xml': 'application/xml; charset=utf-8',
};
const compressible = /^(text\/|image\/svg|application\/(json|xml))/;
const packed = new Map(); // compressed bodies, so each file is only compressed once
const pack = (key, body, fn) => {
	const hit = packed.get(key);
	if (hit && hit.src.equals(body)) { return hit.out; }
	const out = fn(body);
	packed.set(key, { src: body, out });
	return out;
};

function send(req, res, status, type, body, cache, key = req.url) {
	const headers = { 'Content-Type': type, 'X-Content-Type-Options': 'nosniff' };
	if (cache) { headers['Cache-Control'] = cache; }
	const accept = String(req.headers['accept-encoding'] || '');
	if (compressible.test(type) && body.length > 1024) {
		headers.Vary = 'Accept-Encoding';
		if (/\bbr\b/.test(accept)) {
			headers['Content-Encoding'] = 'br';
			body = pack('br ' + key, body, (b) => brotliCompressSync(b, { params: { [constants.BROTLI_PARAM_QUALITY]: 11 } }));
		} else if (/\bgzip\b/.test(accept)) {
			headers['Content-Encoding'] = 'gzip';
			body = pack('gz ' + key, body, (b) => gzipSync(b, { level: 9 }));
		}
	}
	res.writeHead(status, headers).end(body);
}

createServer(async (req, res) => {
	const url = new URL(req.url, 'http://localhost');
	let rel = normalize(decodeURIComponent(url.pathname)).replace(/^([/\\])+/, '');
	if (!rel || rel.endsWith('/') || rel.endsWith('\\')) rel += 'index.html';
	const file = join(dist, rel);
	if (!file.startsWith(dist)) { res.writeHead(403).end('Forbidden'); return; }
	try {
		const body = await readFile(file);
		const cache = /^assets[/\\]/.test(rel) ? 'public, max-age=31536000, immutable' : 'public, max-age=0, must-revalidate';
		send(req, res, 200, types[extname(file)] || 'application/octet-stream', body, cache);
	} catch {
		const nf = await readFile(join(dist, '404.html')).catch(() => Buffer.from('Not found'));
		send(req, res, 404, 'text/html; charset=utf-8', nf);
	}
}).listen(port, () => console.log(`Serving dist/ at http://localhost:${port}`));
