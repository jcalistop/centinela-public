import fs from 'node:fs';
import path from 'node:path';
import { execFileSync, spawnSync } from 'node:child_process';
import { marked } from 'marked';
import puppeteer from 'puppeteer';

const projectRoot = process.cwd();
const manualDir = path.join(projectRoot, 'docs', 'manual-usuario');
const sourceDir = path.join(manualDir, 'fuentes');
const buildDir = path.join(manualDir, 'build');
const htmlPath = path.join(buildDir, 'manual.html');
const workingPdfPath = path.join(buildDir, 'manual-working.pdf');
const finalPdfPath = path.join(manualDir, 'Manual_de_usuario_Centinela_v1.0.pdf');
const outlineScript = path.join(manualDir, 'tools', 'pdf_outline.py');

fs.mkdirSync(buildDir, { recursive: true });

function findChrome() {
    const candidates = [
        process.env.CHROME_PATH,
        process.env.PUPPETEER_EXECUTABLE_PATH,
        'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
        'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
        'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
        'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
        '/usr/bin/google-chrome',
        '/usr/bin/chromium',
        '/usr/bin/chromium-browser',
        '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
    ].filter(Boolean);

    const local = candidates.find((candidate) => fs.existsSync(candidate));
    if (local) return local;

    try {
        const bundled = puppeteer.executablePath();
        if (bundled && fs.existsSync(bundled)) return bundled;
    } catch {
        // Sin navegador instalado; se informa en el error siguiente.
    }

    throw new Error('No se encontró Chrome. Define CHROME_PATH o ejecuta npx puppeteer browsers install chrome.');
}

function findPython() {
    const candidates = [
        process.env.MANUAL_PYTHON,
        'python',
        'python3',
        'py',
    ].filter(Boolean);

    for (const candidate of candidates) {
        const probe = spawnSync(candidate, ['-c', 'import pypdf'], { encoding: 'utf8' });
        if (probe.status === 0) return candidate;
    }
    throw new Error('No se encontró Python con pypdf. Instala tools/requirements.txt o define MANUAL_PYTHON.');
}

const chromePath = findChrome();
const python = findPython();

function decodeEntities(text) {
    return text
        .replaceAll('&amp;', '&')
        .replaceAll('&lt;', '<')
        .replaceAll('&gt;', '>')
        .replaceAll('&quot;', '"')
        .replaceAll('&#39;', "'")
        .replaceAll('&nbsp;', ' ');
}

function plain(html) {
    return decodeEntities(
        html
            .replace(/<[^>]+>/g, '')
            .replace(/\s+/g, ' ')
            .trim(),
    );
}

function normalizeTitle(value) {
    return value
        .normalize('NFKD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/\s+/g, ' ')
        .trim()
        .toLowerCase();
}

function transformFigures(html) {
    return html.replace(/<p>\s*<img\b([^>]*?)>\s*<\/p>/g, (_match, attributes) => {
        const src = attributes.match(/\bsrc="([^"]*)"/)?.[1] ?? '';
        const alt = attributes.match(/\balt="([^"]*)"/)?.[1] ?? '';
        return `<figure><img src="${src}" alt="${alt}"><figcaption>${alt}</figcaption></figure>`;
    });
}

const files = fs.readdirSync(sourceDir)
    .filter((file) => file.endsWith('.md'))
    .sort();

const sections = [];
const headings = [];
let headingSequence = 0;

for (const file of files) {
    const markdown = fs.readFileSync(path.join(sourceDir, file), 'utf8');
    let html = marked.parse(markdown, { gfm: true, breaks: false });
    html = transformFigures(html);

    html = html.replace(/<h([1-6])(?:\s[^>]*)?>([\s\S]*?)<\/h\1>/g, (match, level, inner) => {
        const levelNumber = Number(level);
        if (levelNumber > 2) return match;
        headingSequence += 1;
        const id = `sec-${String(headingSequence).padStart(2, '0')}`;
        const text = plain(inner);
        headings.push({ id, level: levelNumber, text, file });
        return `<h${levelNumber} id="${id}">${inner}</h${levelNumber}>`;
    });

    const isFrontmatter = file.startsWith('00-');
    sections.push({
        file,
        html: `<section class="${isFrontmatter ? 'frontmatter' : 'chapter'}">\n${html}\n</section>`,
    });
}

function tocHtml(pageByHeading = {}) {
    return headings.map((heading) => {
        const page = pageByHeading[heading.id] ?? '00';
        return `<a class="toc-item toc-item--level-${heading.level}" href="#${heading.id}"><span class="toc-label">${heading.text}</span><span class="toc-page">${page}</span></a>`;
    }).join('\n');
}

const cover = `
<section class="cover">
    <div class="cover__top">
        <img class="cover__logo" src="../logo-centinela.png" alt="Centinela">
        <div class="cover__eyebrow">Manual de usuario</div>
    </div>
    <div class="cover__copy">
        <p class="cover__kicker">Plataforma de visualización de indicadores para los Servicios de Salud</p>
        <div class="cover__title">De la consulta<br>a la administración</div>
        <p class="cover__subtitle">Guía de uso de Centinela por roles</p>
        <div class="cover__rule"></div>
    </div>
    <div class="cover__meta">
        <div class="cover__meta-item"><span>Versión</span><strong>1.0</strong></div>
        <div class="cover__meta-item"><span>Corte</span><strong>Diciembre 2026</strong></div>
        <div class="cover__meta-item"><span>Base</span><strong>Copia local v5.8.7</strong></div>
    </div>
</section>`;

const backcover = `
<section class="backcover">
    <div class="backcover__mark"></div>
    <div class="backcover__title">Centinela</div>
    <p>Este manual recorre la plataforma desde la consulta hasta la administración. Para dudas operativas, usa el módulo Soporte dentro de Centinela.</p>
    <div class="backcover__small">Manual de usuario · Versión 1.0 · Diciembre 2026 · Copia local v5.8.7</div>
</section>`;

function buildHtml(pageByHeading) {
    return `<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manual de usuario de Centinela — De la consulta a la administración</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
${cover}
${sections[0].html}
<section class="toc">
    <div class="toc__eyebrow">Guía de lectura</div>
    <div class="toc__title">Contenido</div>
    <div class="toc__hint">Haz clic en una entrada para ir a la sección. Los números indican la página del PDF.</div>
    <div class="toc-grid">
${tocHtml(pageByHeading)}
    </div>
</section>
${sections.slice(1).map((section) => section.html).join('\n')}
${backcover}
</body>
</html>`;
}

function readOutline(pdfPath) {
    const result = execFileSync(python, ['-X', 'utf8', outlineScript, pdfPath], {
        encoding: 'utf8',
        maxBuffer: 20 * 1024 * 1024,
    });
    return JSON.parse(result);
}

function mapHeadingsToPages(outline) {
    const entries = outline.map((entry) => ({
        ...entry,
        normalized: normalizeTitle(entry.title),
        compact: normalizeTitle(entry.title).replace(/\s+/g, ''),
    }));
    const used = new Set();
    const pageByHeading = {};
    const unmapped = [];

    for (const heading of headings) {
        const wanted = normalizeTitle(heading.text);
        const wantedCompact = wanted.replace(/\s+/g, '');
        let index = entries.findIndex((entry, i) => !used.has(i) && entry.normalized === wanted);
        if (index === -1) {
            index = entries.findIndex((entry, i) => !used.has(i) && entry.compact === wantedCompact);
        }
        if (index === -1) {
            index = entries.findIndex((entry, i) => {
                if (used.has(i)) return false;
                return entry.normalized.includes(wanted) || wanted.includes(entry.normalized);
            });
        }
        if (index === -1) {
            unmapped.push(heading.text);
            continue;
        }
        used.add(index);
        pageByHeading[heading.id] = entries[index].page;
    }

    return { pageByHeading, unmapped };
}

const browser = await puppeteer.launch({
    headless: true,
    executablePath: chromePath,
    args: ['--no-sandbox'],
});

let pageByHeading = {};
let lastOutlineInfo = null;

for (let pass = 1; pass <= 5; pass += 1) {
    const html = buildHtml(pageByHeading);
    fs.writeFileSync(htmlPath, html, 'utf8');

    const page = await browser.newPage();
    await page.goto(`file:///${htmlPath.replaceAll('\\', '/')}`, { waitUntil: 'load', timeout: 120000 });
    await page.evaluate(async () => {
        await Promise.all([...document.images].map((img) => {
            if (img.complete) return Promise.resolve();
            return new Promise((resolve) => {
                img.addEventListener('load', resolve, { once: true });
                img.addEventListener('error', resolve, { once: true });
            });
        }));
        await document.fonts.ready;
    });
    await new Promise((resolve) => setTimeout(resolve, 400));

    await page.pdf({
        path: workingPdfPath,
        format: 'A4',
        printBackground: true,
        preferCSSPageSize: true,
        outline: true,
        tagged: true,
    });
    await page.close();

    const outlineInfo = readOutline(workingPdfPath);
    lastOutlineInfo = outlineInfo;
    const { pageByHeading: nextPageByHeading, unmapped } = mapHeadingsToPages(outlineInfo.outline);
    const changed = JSON.stringify(nextPageByHeading) !== JSON.stringify(pageByHeading);
    pageByHeading = nextPageByHeading;

    console.log(`Pasada ${pass}: ${outlineInfo.pages} páginas, ${outlineInfo.outline.length} entradas de índice, ${unmapped.length} sin mapear, cambio=${changed}`);
    if (unmapped.length) console.log('Sin mapear:', unmapped.join(' | '));
    if (!changed) break;
}

await browser.close();

fs.copyFileSync(workingPdfPath, finalPdfPath);
fs.rmSync(workingPdfPath, { force: true });
fs.writeFileSync(
    path.join(buildDir, 'indice-paginas.json'),
    JSON.stringify({ pages: lastOutlineInfo?.pages ?? null, headings, pageByHeading }, null, 2),
    'utf8',
);

console.log(`PDF final: ${finalPdfPath}`);
console.log(`HTML: ${htmlPath}`);
