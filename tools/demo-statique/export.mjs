// Exporte une copie figée (HTML + CSS) de l'intranet pour la démo GitHub Pages.
// Usage : BASE_URL=http://127.0.0.1:8000 PUBLIC_BASE=/Passerelle/ OUT=../../site node export.mjs
// La connexion, la recherche et les formulaires sont désactivés dans la copie (pas de serveur sur GitHub Pages).
import { chromium } from 'playwright';
import { mkdir, writeFile, copyFile } from 'node:fs/promises';
import { dirname, join } from 'node:path';

const BASE = process.env.BASE_URL ?? 'http://127.0.0.1:8000';
const PUBLIC_BASE = process.env.PUBLIC_BASE ?? '/Passerelle/';
const OUT = process.env.OUT ?? '../../site';
const REPO = 'https://github.com/beezzy-coach/Passerelle';

const browser = await chromium.launch();

async function session(login) {
  const context = await browser.newContext();
  const page = await context.newPage();
  await page.goto(`${BASE}/connexion`);
  await page.fill('#username', `${login}@passerelle.test`);
  await page.fill('#password', 'demo');
  await Promise.all([page.waitForLoadState('load'), page.click('button[type=submit]')]);
  await page.waitForTimeout(300);
  if (page.url().includes('/connexion')) throw new Error(`Connexion impossible pour ${login}`);
  return page;
}

async function links(page, url, selector, max) {
  await page.goto(BASE + url);
  return (await page.$$eval(selector, (as) => as.map((a) => new URL(a.href).pathname))).slice(0, max);
}

// 1. Les pages à exporter, par persona
const nadia = await session('nadia.benali');
const nadiaPages = ['/', '/annuaire', '/actualites', '/salles', '/amenagements', '/amenagements/nouvelle', '/preferences', '/accessibilite'];
nadiaPages.push(...await links(nadia, '/annuaire', 'tbody th a', 8));
nadiaPages.push(...await links(nadia, '/actualites', '.liste-actus h2 a', 8));
nadiaPages.push(...await links(nadia, '/salles', 'tbody th a', 20));
nadiaPages.push(...await links(nadia, '/amenagements', 'tbody th a', 10));

const sophie = await session('sophie.leroy');
const sophiePages = ['/amenagements/a-traiter', ...await links(sophie, '/amenagements/a-traiter', 'tbody th a', 20)];

const exported = new Set([...nadiaPages, ...sophiePages, '/connexion']);

// 2. Transformation de chaque page : liens réécrits, formulaires désactivés, bandeau de démo
async function exportPage(page, path, persona) {
  await page.goto(BASE + path);
  const html = await page.evaluate(({ exportedList, PUBLIC_BASE, REPO, persona }) => {
    const exportedSet = new Set(exportedList);
    const map = (p) => {
      if (p === '/css/app.css') return `${PUBLIC_BASE}css/app.css`;
      const clean = p.replace(/\/$/, '') || '/';
      return exportedSet.has(clean) ? PUBLIC_BASE + clean.replace(/^\//, '') + (clean === '/' ? '' : '/') : `${PUBLIC_BASE}indisponible/`;
    };
    document.querySelectorAll('a[href^="/"], link[href^="/"]').forEach((el) => {
      const url = new URL(el.getAttribute('href'), location.origin);
      el.setAttribute('href', map(url.pathname));
    });
    document.querySelectorAll('form').forEach((f) => {
      f.removeAttribute('action');
      f.setAttribute('onsubmit', 'return false');
      f.querySelectorAll('input, textarea, select, button').forEach((el) => { el.disabled = true; });
      const note = document.createElement('p');
      note.className = 'aide';
      note.textContent = 'Formulaire désactivé dans la version de démonstration.';
      f.append(note);
    });
    const other = persona === 'nadia'
      ? `<a href="${PUBLIC_BASE}amenagements/a-traiter/">Voir la vue de la référente handicap</a>`
      : `<a href="${PUBLIC_BASE}">Revenir à la vue de Nadia, salariée</a>`;
    const banner = document.createElement('div');
    banner.setAttribute('role', 'note');
    banner.setAttribute('aria-label', 'Version de démonstration');
    banner.style.cssText = 'background:#1b1f24;color:#fff;padding:.6rem 1.5rem;font-size:.95rem;display:flex;flex-wrap:wrap;gap:.5rem 1.5rem';
    banner.innerHTML = `<strong>Version de démonstration</strong><span>Données fictives · connexion et formulaires désactivés · vous êtes connecté en tant que ${persona === 'nadia' ? 'Nadia (salariée)' : 'Sophie (référente handicap)'}</span>${other}<a href="${REPO}">Code source</a>`;
    banner.querySelectorAll('a').forEach((a) => { a.style.color = '#fff'; });
    document.body.prepend(banner);
    return '<!DOCTYPE html>\n' + document.documentElement.outerHTML;
  }, { exportedList: [...exported], PUBLIC_BASE, REPO, persona });

  const file = path === '/' ? join(OUT, 'index.html') : join(OUT, path, 'index.html');
  await mkdir(dirname(file), { recursive: true });
  await writeFile(file, html);
}

for (const p of [...new Set(nadiaPages)]) await exportPage(nadia, p, 'nadia');
for (const p of [...new Set(sophiePages)]) await exportPage(sophie, p, 'sophie');

// Page de connexion (sans session) et page « non disponible »
const anon = await (await browser.newContext()).newPage();
await exportPage(anon, '/connexion', 'nadia');
await mkdir(join(OUT, 'indisponible'), { recursive: true });
const unavailable = `<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Page non disponible dans la démo – Passerelle</title><link rel="stylesheet" href="${PUBLIC_BASE}css/app.css"></head><body><main id="contenu"><h1>Page non disponible dans la démo</h1><p>Cette page a besoin du serveur de Passerelle. Pour l'essayer, lancez l'intranet sur votre ordinateur (voir le <a href="${REPO}#-démarrage-rapide">démarrage rapide</a>).</p><p><a href="${PUBLIC_BASE}">Retour à l'accueil de la démo</a></p></main></body></html>`;
await writeFile(join(OUT, 'indisponible', 'index.html'), unavailable);
await writeFile(join(OUT, '404.html'), unavailable);
await mkdir(join(OUT, 'css'), { recursive: true });
await copyFile('../../public/css/app.css', join(OUT, 'css', 'app.css'));

await browser.close();
console.log(`${exported.size} pages exportées dans ${OUT}`);
