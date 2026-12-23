// Render the site's small set of static PHP includes without a server runtime.
import { readFileSync, writeFileSync, readdirSync, mkdirSync, cpSync } from 'node:fs';
import { basename, join, dirname, posix } from 'node:path';

const read = file => readFileSync(file, 'utf8');
const pages = readdirSync('.').filter(file => file.endsWith('.php'));
const output = process.argv[2] || 'dist';
const used = new Set();
const names = new Map();
const excluded = new Set(['QR.jpeg', 'arrow.html', 'arrowHover.html']);

function indexAssets(dir) {
    for (const file of readdirSync(dir, { withFileTypes: true })) {
        const path = dir + '/' + file.name;
        if (file.isDirectory()) indexAssets(path);
        else if (!excluded.has(file.name)) names.set(path.toLowerCase(), path);
    }
}
indexAssets('assets');
mkdirSync(output, { recursive: true });
function includeAsset(asset) {
    if (used.has(asset)) return;
    if (!names.has(asset.toLowerCase()) || !/\.(css|js|svg|png|jpe?g|jfif|webp|gif)$/i.test(asset)) {
        throw new Error('Unexpected asset ' + asset);
    }
    used.add(asset);
    if (!asset.endsWith('.css')) return;
    for (const [, url] of read(asset).matchAll(/url\(['"]?([^)'" ]+)/g)) {
        if (/^(https?:|data:|#)/.test(url)) continue;
        const file = names.get(posix.join(posix.dirname(asset), url).toLowerCase());
        if (file) includeAsset(file);
    }
}

function render(file) {
    return read(file)
        .replace(/<\?php\s+include\s*\(?\s*['"](include\/\w+\.php)['"]\s*\)?\s*;\s*\?>/g,
            (_, partial) => render(partial))
        .replace(/<\?=\s*date\("Y"\)\s*\?>/g, String(new Date().getFullYear()));
}

for (const file of pages) {
    const html = render(file)
        .replace(/href="([\w-]+)\.php/g, (_, slug) => {
            if (!pages.includes(slug + '.php')) throw new Error('Missing page ' + slug);
            return 'href="' + slug + '.html';
        })
        .replace(/(src|href)="(assets\/[^"]+)"/g, (_, attr, url) => {
            const asset = names.get(decodeURI(url).toLowerCase());
            if (!asset) throw new Error(file + ' references missing asset ' + url);
            includeAsset(asset);
            return attr + '="' + asset + '"';
        });
    if (html.includes('<?') || html.includes('.php')) throw new Error('Unresolved PHP in ' + file);
    writeFileSync(join(output, file.replace(/\.php$/, '.html')), html);
}
for (const asset of used) {
    const target = join(output, asset);
    mkdirSync(dirname(target), { recursive: true });
    cpSync(asset, target);
}
console.log('Built ' + pages.length + ' static pages with ' + used.size + ' assets.');
