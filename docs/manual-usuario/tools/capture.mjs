import fs from 'node:fs';
import path from 'node:path';
import puppeteer from 'puppeteer';

const base = process.env.MANUAL_CAPTURE_BASE_URL ?? 'https://centinela-public.test';
const password = process.env.MANUAL_CAPTURE_PASSWORD;

if (!password) {
    console.error('Falta MANUAL_CAPTURE_PASSWORD. Defínela en tu entorno local antes de ejecutar la captura.');
    process.exit(1);
}

const accounts = {
    visualizador: 'manual.visualizador@centinela.test',
    referente: 'manual.referente@centinela.test',
    'control-gestion': 'manual.cg@centinela.test',
    parametrizador: 'manual.parametrizador@centinela.test',
    admin: 'manual.admin@centinela.test',
};

const outDir = 'docs/manual-usuario/capturas';
fs.mkdirSync(outDir, { recursive: true });

const shots = [
    { id: 'login', anonymous: true, path: '/admin/login', height: 960 },
    {
        id: 'dashboard-visualizador',
        role: 'visualizador',
        path: '/admin',
        height: 1200,
        hideDashboardHighlights: true,
    },
    { id: 'dashboard-admin', role: 'admin', path: '/admin', height: 1200 },
    { id: 'compromisos-visualizador', role: 'visualizador', path: '/admin/compromisos', height: 1100 },
    {
        id: 'compromisos-resultados',
        role: 'visualizador',
        path: '/admin/compromisos',
        height: 1100,
        actions: [{ clickText: 'Resultados globales' }, { scrollToText: 'Resultados globales por corte para el año 2026' }],
    },
    {
        id: 'comges-detalle',
        role: 'visualizador',
        path: '/admin/indicadores-comges/255',
        height: 1200,
        redactUserLinks: true,
    },
    { id: 'metas-catalogo', role: 'visualizador', path: '/admin/metas-18834', height: 1100 },
    {
        id: 'metas-detalle',
        role: 'visualizador',
        path: '/admin/metas-18834/indicadores/35',
        height: 1200,
        redactUserLinks: true,
    },
    { id: 'establecimientos', role: 'visualizador', path: '/admin/establecimientos', height: 1100 },
    { id: 'soporte-bandeja', role: 'visualizador', path: '/admin/soporte', height: 900 },
    { id: 'soporte-crear', role: 'visualizador', path: '/admin/soporte/crear', height: 1100 },
    {
        id: 'referente-metas-carga',
        role: 'referente',
        path: '/admin/metas-18834/indicador/35/carga',
        height: 1100,
    },
    {
        id: 'referente-metas-carga-mensual',
        role: 'referente',
        path: '/admin/metas-18834/indicador/35/establecimiento/261',
        height: 1200,
    },
    {
        id: 'referente-comges-detalle',
        role: 'referente',
        path: '/admin/indicadores-comges/255',
        height: 1200,
        redactUserLinks: true,
        actions: [{ scrollToText: 'Carga de medios de verificación para 1er Monitoreo' }],
    },
    {
        id: 'referente-comges-evaluacion',
        role: 'referente',
        path: '/admin/evaluaciones-comges/2486/edit',
        height: 1100,
    },
    {
        id: 'referente-comges-medio',
        role: 'referente',
        path: '/admin/medios-verificacion/create?com_action_id=859&verifiable_type=EVALUACION',
        height: 1000,
    },
    {
        id: 'cg-metas-configuracion',
        role: 'control-gestion',
        path: '/admin/metas-18834',
        height: 1200,
        actions: [{ clickText: 'Configuración' }, { scrollToText: 'Etapa vigente' }],
    },
    {
        id: 'cg-metas-establecimientos',
        role: 'control-gestion',
        path: '/admin/metas-18834/configurar-establecimientos',
        height: 1100,
    },
    {
        id: 'cg-comges-acciones',
        role: 'control-gestion',
        path: '/admin/compromisos',
        height: 1000,
        actions: [{ clickText: 'Acciones' }],
    },
    {
        id: 'cg-comges-carga-masiva',
        role: 'control-gestion',
        path: '/admin/comges/carga-masiva-resultados',
        height: 1000,
    },
    {
        id: 'cg-mensajeria',
        role: 'control-gestion',
        path: '/admin/mensajeria',
        height: 1100,
    },
    {
        id: 'param-compromisos',
        role: 'parametrizador',
        path: '/admin/compromisos',
        height: 1200,
    },
    { id: 'param-anios', role: 'parametrizador', path: '/admin/year', height: 1000 },
    { id: 'param-ambitos', role: 'parametrizador', path: '/admin/ambitos-indicadores', height: 1000 },
    {
        id: 'admin-usuarios',
        role: 'admin',
        path: '/admin/users',
        height: 1000,
        actions: [{ tableSearch: 'manual.' }],
    },
    { id: 'admin-roles', role: 'admin', path: '/admin/roles', height: 1000 },
    {
        id: 'admin-instrumentos',
        role: 'admin',
        path: '/admin/instrumentos-evaluacion',
        height: 1100,
    },
    { id: 'admin-servicios', role: 'admin', path: '/admin/servicios-de-salud', height: 1000 },
    { id: 'admin-modulos', role: 'admin', path: '/admin/modulos-por-servicio', height: 1000 },
    { id: 'admin-paneles-publicos', role: 'admin', path: '/admin/paneles-publicos', height: 1000 },
    { id: 'admin-configuracion', role: 'admin', path: '/admin/settings', height: 1100 },
    { id: 'publico-landing', anonymous: true, path: '/', height: 1000 },
];

const browser = await puppeteer.launch({
    headless: true,
    executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    args: ['--no-sandbox', '--ignore-certificate-errors'],
    defaultViewport: { width: 1440, height: 960 },
});

const contexts = new Map();
const report = [];

async function login(page, email) {
    await page.goto(`${base}/admin/login`, { waitUntil: 'networkidle2', timeout: 90000 });
    await page.type('#email', email);
    await page.type('input[name="password"]', password);
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 90000 }).catch(() => null),
        page.click('button[type="submit"], input[type="submit"]'),
    ]);
    await page.waitForFunction(() => !location.pathname.includes('/admin/login'), { timeout: 60000 }).catch(() => null);
    await new Promise((resolve) => setTimeout(resolve, 600));
}

async function getPage(key, anonymous) {
    if (contexts.has(key)) {
        return contexts.get(key);
    }

    const context = await browser.createBrowserContext();
    const page = await context.newPage();
    page.setDefaultNavigationTimeout(90000);
    if (!anonymous) {
        await login(page, accounts[key]);
    }
    contexts.set(key, page);
    return page;
}

async function normalizePage(page, shot) {
    await page.evaluate(({ redactUserLinks, hideDashboardHighlights }) => {
        document.querySelectorAll('.phpdebugbar, #phpdebugbar, .phpdebugbar-restore-btn').forEach((el) => el.remove());
        if (redactUserLinks) {
            document.querySelectorAll('a[href*="/admin/users/"]').forEach((el) => el.remove());
        }
        if (hideDashboardHighlights) {
            document.querySelectorAll('.cen-dashboard-block').forEach((el) => {
                const title = el.querySelector('.cen-dashboard-block__title')?.innerText.trim();
                if (title === 'Destacados') el.remove();
            });
        }
    }, {
        redactUserLinks: Boolean(shot.redactUserLinks),
        hideDashboardHighlights: Boolean(shot.hideDashboardHighlights),
    });
}

async function clickText(page, text) {
    const clicked = await page.evaluate((text) => {
        const normalize = (value) => (value ?? '').replace(/\s+/g, ' ').trim();
        const candidates = [...document.querySelectorAll('a, button, [role="tab"], [data-toggle="tab"]')];
        const el = candidates.find((candidate) => {
            if (candidate.offsetParent === null) return false;
            return normalize(candidate.innerText) === normalize(text);
        });
        if (!el) return false;
        el.scrollIntoView({ block: 'center' });
        el.click();
        return true;
    }, text);

    if (!clicked) {
        throw new Error(`No se encontró el control visible: ${text}`);
    }
    await new Promise((resolve) => setTimeout(resolve, 900));
}

async function scrollToText(page, text) {
    const found = await page.evaluate((text) => {
        const normalize = (value) => (value ?? '').replace(/\s+/g, ' ').trim();
        const nodes = [...document.querySelectorAll('h1, h2, h3, h4, h5, p, div, span, th, td, label, strong')];
        const needle = normalize(text).toLowerCase();
        let best = null;
        let bestLength = Number.POSITIVE_INFINITY;
        for (const node of nodes) {
            if (node.offsetParent === null) continue;
            const value = normalize(node.innerText).toLowerCase();
            if (!value.includes(needle)) continue;
            if (value.length < bestLength) {
                best = node;
                bestLength = value.length;
            }
        }
        if (!best) return false;
        best.scrollIntoView({ block: 'start' });
        window.scrollBy(0, -90);
        return true;
    }, text);

    if (!found) {
        throw new Error(`No se encontró el texto para desplazar: ${text}`);
    }
    await new Promise((resolve) => setTimeout(resolve, 350));
}

for (const shot of shots) {
    const entry = {
        id: shot.id,
        role: shot.role ?? (shot.anonymous ? 'anonimo' : 'desconocido'),
        path: shot.path,
        file: path.join(outDir, `${shot.id}.png`),
    };

    try {
        const key = shot.anonymous ? `anon-${shot.id}` : shot.role;
        const page = await getPage(key, Boolean(shot.anonymous));
        await page.setViewport({ width: 1440, height: shot.height ?? 960, deviceScaleFactor: 1.5 });

        const response = await page.goto(base + shot.path, { waitUntil: 'networkidle2', timeout: 90000 });
        entry.status = response?.status() ?? null;
        await new Promise((resolve) => setTimeout(resolve, 600));
        await page.evaluate(() => document.fonts.ready);
        await normalizePage(page, shot);

        for (const action of shot.actions ?? []) {
            if (action.clickText) await clickText(page, action.clickText);
            if (action.scrollToText) await scrollToText(page, action.scrollToText);
            if (action.tableSearch) {
                await page.evaluate((text) => {
                    const input = document.querySelector('.dataTables_filter input');
                    if (!input) return false;
                    input.value = text;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new KeyboardEvent('keyup', { bubbles: true, key: 'Enter' }));
                    return true;
                }, action.tableSearch);
                await new Promise((resolve) => setTimeout(resolve, 500));
            }
        }

        await normalizePage(page, shot);
        await new Promise((resolve) => setTimeout(resolve, 250));

        await page.screenshot({ path: entry.file, fullPage: false });
        entry.title = await page.title();
        entry.finalUrl = page.url();
        entry.scrollY = await page.evaluate(() => window.scrollY);
        entry.visibleText = await page.evaluate(() => document.body.innerText.replace(/\s+/g, ' ').slice(0, 500));
        entry.bytes = fs.statSync(entry.file).size;
        console.log(`OK ${shot.id} | ${entry.status} | ${entry.title} | ${entry.bytes} bytes`);
    } catch (error) {
        entry.error = error.message;
        console.log(`ERROR ${shot.id} | ${error.message}`);
    }
    report.push(entry);
}

const buildDir = 'docs/manual-usuario/build';
fs.mkdirSync(buildDir, { recursive: true });
fs.writeFileSync(path.join(buildDir, 'capturas.json'), JSON.stringify(report, null, 2));
await browser.close();
