/** Tiny static server for dist/ (npm start). Default port 4173. */
import { createServer } from 'node:http';
import { readFile } from 'node:fs/promises';
import { dirname, extname, join, normalize, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const dist = resolve(dirname(fileURLToPath(import.meta.url)), '..', 'dist');
const port = Number(process.env.PORT) || 4173;
const types = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'text/javascript', '.svg': 'image/svg+xml', '.png': 'image/png', '.txt': 'text/plain' };

createServer(async (req, res) => {
	const url = new URL(req.url, 'http://localhost');
	let rel = normalize(decodeURIComponent(url.pathname)).replace(/^([/\\])+/, '');
	if (!rel || rel.endsWith('/')) rel += 'index.html';
	const file = join(dist, rel);
	if (!file.startsWith(dist)) { res.writeHead(403).end('Forbidden'); return; }
	try {
		const body = await readFile(file);
		res.writeHead(200, { 'Content-Type': types[extname(file)] || 'application/octet-stream' }).end(body);
	} catch {
		const nf = await readFile(join(dist, '404.html')).catch(() => 'Not found');
		res.writeHead(404, { 'Content-Type': 'text/html; charset=utf-8' }).end(nf);
	}
}).listen(port, () => console.log(`Serving dist/ at http://localhost:${port}`));
