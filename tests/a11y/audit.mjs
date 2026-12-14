// Audit automatique d'accessibilité (axe-core) des pages principales de Passerelle.
// Usage : BASE_URL=http://localhost:8000 npm test   (depuis tests/a11y, après npm install && npx playwright install chromium)
// Sort en erreur s'il reste des violations « serious » ou « critical ».
// ⚠️ axe-core ne détecte qu'une partie des problèmes : il ne remplace pas un audit RGAA manuel (PAS-026).
import { chromium } from 'playwright';
import AxeBuilder from '@axe-core/playwright';

const BASE = process.env.BASE_URL ?? 'http://localhost:8000';
const PAGES = ['/', '/annuaire', '/actualites', '/salles', '/amenagements', '/amenagements/nouvelle', '/preferences', '/accessibilite'];

const browser = await chromium.launch();
const context = await browser.newContext();
const page = await context.newPage();

await page.goto(`${BASE}/connexion`);
const loginViolations = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21aa']).analyze();
await page.fill('#username', 'nadia.benali@passerelle.test');
await page.fill('#password', 'demo');
await Promise.all([page.waitForLoadState('load'), page.click('button[type=submit]')]);
await page.waitForTimeout(500);
if (page.url().includes('/connexion')) {
  console.error('Connexion impossible :', page.url());
  console.error((await page.locator('main').innerText()).slice(0, 500));
  process.exit(2);
}

let blocking = 0;
const report = (url, violations) => {
  for (const v of violations) {
    const flag = ['serious', 'critical'].includes(v.impact);
    if (flag) blocking++;
    console.log(`${flag ? '❌' : '⚠️ '} ${url} — [${v.impact}] ${v.id} : ${v.help} (${v.nodes.length} élément(s))`);
  }
  if (violations.length === 0) console.log(`✅ ${url}`);
};

report('/connexion', loginViolations.violations);
for (const url of PAGES) {
  await page.goto(BASE + url);
  const { violations } = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21aa']).analyze();
  report(url, violations);
}
await browser.close();

console.log(`\n${blocking} violation(s) bloquante(s).`);
process.exit(blocking > 0 ? 1 : 0);
