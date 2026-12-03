/**
 * Builds the downloadable zips in downloads/:
 *   dentista-<version>.zip   upload via WordPress → Appearance → Themes → Add New → Upload Theme
 *   dentista-static-preview.zip    the built dist/ site (Netlify drag-and-drop or any static host)
 *
 * Zip entries always use forward slashes (zips made by Windows' built-in tools can use
 * backslashes, which WordPress on Linux hosts extracts as literal file names).
 * No dependencies: uses Node's zlib (Node 22+ for zlib.crc32).
 * Usage: npm run build && node scripts/package.mjs
 */
import { readdirSync, readFileSync, statSync, writeFileSync, mkdirSync, existsSync } from 'node:fs';
import { deflateRawSync, crc32 } from 'node:zlib';
import { dirname, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const out = join(root, 'downloads');
mkdirSync(out, { recursive: true });

const SKIP = /(^|\/)(\.[^/]*|Thumbs\.db|desktop\.ini|node_modules)(\/|$)/;

function walk(dir) {
	return readdirSync(dir).flatMap((name) => {
		const p = join(dir, name);
		return statSync(p).isDirectory() ? walk(p) : [p];
	});
}

function dosTime(d) {
	return {
		time: (d.getHours() << 11) | (d.getMinutes() << 5) | Math.floor(d.getSeconds() / 2),
		date: ((d.getFullYear() - 1980) << 9) | ((d.getMonth() + 1) << 5) | d.getDate(),
	};
}

/** Write a zip of `srcDir`, with every entry placed under `prefix/`. */
function zip(srcDir, prefix, file) {
	const files = walk(srcDir)
		.map((p) => ({ p, name: (prefix ? prefix + '/' : '') + relative(srcDir, p).split('\\').join('/') }))
		.filter((f) => !SKIP.test(f.name))
		.sort((a, b) => a.name.localeCompare(b.name));

	const locals = [];
	const centrals = [];
	let offset = 0;
	for (const f of files) {
		const data = readFileSync(f.p);
		const packed = deflateRawSync(data, { level: 9 });
		const store = packed.length >= data.length; // keep already-compressed files (woff2) as-is
		const body = store ? data : packed;
		const name = Buffer.from(f.name, 'utf8');
		const { time, date } = dosTime(statSync(f.p).mtime);
		const crc = crc32(data);

		const local = Buffer.alloc(30);
		local.writeUInt32LE(0x04034b50, 0);
		local.writeUInt16LE(20, 4);
		local.writeUInt16LE(0x0800, 6); // UTF-8 names
		local.writeUInt16LE(store ? 0 : 8, 8);
		local.writeUInt16LE(time, 10);
		local.writeUInt16LE(date, 12);
		local.writeUInt32LE(crc, 14);
		local.writeUInt32LE(body.length, 18);
		local.writeUInt32LE(data.length, 22);
		local.writeUInt16LE(name.length, 26);
		locals.push(local, name, body);

		const central = Buffer.alloc(46);
		central.writeUInt32LE(0x02014b50, 0);
		central.writeUInt16LE(0x0314, 4); // made by: Unix, v2.0
		central.writeUInt16LE(20, 6);
		central.writeUInt16LE(0x0800, 8);
		central.writeUInt16LE(store ? 0 : 8, 10);
		central.writeUInt16LE(time, 12);
		central.writeUInt16LE(date, 14);
		central.writeUInt32LE(crc, 16);
		central.writeUInt32LE(body.length, 20);
		central.writeUInt32LE(data.length, 24);
		central.writeUInt16LE(name.length, 28);
		central.writeUInt32LE((0o100644 << 16) >>> 0, 38); // -rw-r--r--
		central.writeUInt32LE(offset, 42);
		centrals.push(central, name);

		offset += 30 + name.length + body.length;
	}

	const cd = Buffer.concat(centrals);
	const end = Buffer.alloc(22);
	end.writeUInt32LE(0x06054b50, 0);
	end.writeUInt16LE(files.length, 8);
	end.writeUInt16LE(files.length, 10);
	end.writeUInt32LE(cd.length, 12);
	end.writeUInt32LE(offset, 16);

	const buf = Buffer.concat([...locals, cd, end]);
	writeFileSync(join(out, file), buf);
	console.log(`${file}: ${files.length} files, ${(buf.length / 1024).toFixed(0)} KB`);
}

const theme = join(root, 'theme', 'dentista');
const version = (readFileSync(join(theme, 'style.css'), 'utf8').match(/^Version:\s*(\S+)/m) || [])[1] || 'dev';
zip(theme, 'dentista', `dentista-${version}.zip`);

if (!existsSync(join(root, 'dist', 'index.html'))) {
	console.error('dist/ not found: run `npm run build` first for the static preview zip.');
	process.exit(1);
}
zip(join(root, 'dist'), '', 'dentista-static-preview.zip');
