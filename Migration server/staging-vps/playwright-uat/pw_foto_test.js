const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const BASE = 'http://103.157.96.199';
const PGID = process.argv[2] || '';
const DIR = __dirname;
const SHOTS = path.resolve(DIR, '..', 'uat-evidence', 'playwright');
const SMALL = path.join(DIR, '..', 'test-photos', 'foto_kecil.jpg');
const LARGE = path.join(DIR, '..', 'test-photos', 'foto_besar.jpg');
const PW = process.env.UAT_PW || 'Uat#Migrasi2026!';

fs.mkdirSync(SHOTS, { recursive: true });
const log = [];
function say(m) { console.log(m); log.push(String(m)); }

(async () => {
  if (!PGID) { console.log('usage: node pw_foto_test.js <PENGUJIAN_ID>'); process.exit(2); }
  const browser = await chromium.launch({ headless: true });
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  const fotoPosts = [];
  page.on('response', async (r) => {
    try {
      if (r.url().includes('/foto') && r.request().method() === 'POST') {
        let b = '';
        try { b = (await r.text()).slice(0, 220); } catch (e) { }
        fotoPosts.push(r.status() + ' ' + b);
        say('>> FOTO POST: HTTP ' + r.status() + ' ' + b);
      }
    } catch (e) { }
  });
  page.on('pageerror', (e) => say('!! pageerror: ' + String(e).slice(0, 150)));
  page.on('console', (m) => { if (m.type() === 'error') say('!! console.error: ' + m.text().slice(0, 150)); });

  say('== 1. LOGIN ==');
  await page.goto(BASE + '/login', { waitUntil: 'networkidle', timeout: 30000 });
  await page.screenshot({ path: path.join(SHOTS, '01_login_page.png') });
  try {
    await page.fill('input[name="username"]', 'uat_test');
    await page.fill('input[name="password"]', PW);
    const btn = page.locator('button[type="submit"]').first();
    if (await btn.count()) { await btn.click(); } else { await page.press('input[name="password"]', 'Enter'); }
  } catch (e) { say('!! login fill/click issue: ' + e.message.split('\n')[0]); }
  await page.waitForURL('**/dashboard**', { timeout: 15000 }).catch(() => say('!! no dashboard redirect'));
  await page.waitForTimeout(1500);
  say('after login URL: ' + page.url());
  await page.screenshot({ path: path.join(SHOTS, '02_after_login.png') });

  say('== 2. OPEN PENGUJIAN EDIT ==');
  await page.goto(BASE + '/pengujian/' + PGID + '/edit', { waitUntil: 'networkidle', timeout: 45000 });
  await page.waitForTimeout(1000);
  say('edit URL: ' + page.url());
  const hasForm = await page.locator('#foto-form').count();
  const hasBtn = await page.locator('#foto-submit').count();
  say('foto-form present: ' + hasForm + ' | submit button: ' + hasBtn);
  await page.screenshot({ path: path.join(SHOTS, '03_edit_page.png') });
  if (!hasBtn) { say('!! NO SUBMIT BUTTON - is_editable false? aborting submits'); await browser.close(); return; }

  async function submitAndConfirm(tag) {
    const before = fotoPosts.length;
    await page.click('#foto-submit');
    try {
      await page.waitForSelector('.swal2-confirm', { timeout: 6000 });
      await page.click('.swal2-confirm');
      say(tag + ': confirm dialog OK');
    } catch (e) { say(tag + ': no confirm dialog seen'); }
    // wait for the POST to complete
    await page.waitForTimeout(1500);
    const deadline = Date.now() + 30000;
    while (fotoPosts.length === before && Date.now() < deadline) {
      await page.waitForTimeout(1000);
    }
    say(tag + ': POST captured: ' + (fotoPosts.length > before ? 'yes' : 'TIMEOUT'));
    // close the success/failure Swal (awaits user OK before reload)
    try {
      await page.waitForSelector('.swal2-container .swal2-confirm', { timeout: 8000 });
      await page.click('.swal2-container .swal2-confirm');
      say(tag + ': result dialog OK');
      await page.waitForLoadState('load', { timeout: 20000 }).catch(() => {});
      await page.waitForTimeout(2500);
    } catch (e) { say(tag + ': no result dialog'); }
    await page.screenshot({ path: path.join(SHOTS, tag + '.png') });
  }

  say('== 3. SMALL PHOTO via UI ==');
  await page.setInputFiles('#foto_depan', SMALL);
  await submitAndConfirm('04_after_small');
  let h = await page.locator('#preview_foto_depan').evaluate((el) => el.classList.contains('hidden')).catch(() => 'n/a');
  say('preview_foto_depan hidden? ' + h);

  say('== 4. MIXED: 1 small + 3 large (2.5MB each; client compresses >500KB) ==');
  await page.setInputFiles('#foto_depan', SMALL);
  await page.setInputFiles('#foto_belakang', LARGE);
  await page.setInputFiles('#foto_kiri', LARGE);
  await page.setInputFiles('#foto_kanan', LARGE);
  await submitAndConfirm('05_after_mixed');
  for (const id of ['foto_depan', 'foto_belakang', 'foto_kiri', 'foto_kanan']) {
    h = await page.locator('#preview_' + id).evaluate((el) => el.classList.contains('hidden')).catch(() => 'n/a');
    say('preview ' + id + ' hidden? ' + h);
  }

  say('== captured foto POSTs ==');
  fotoPosts.forEach((p) => say('  ' + p));
  await browser.close();
  fs.writeFileSync(path.join(SHOTS, 'run_log.txt'), log.join('\n'));
  say('PLAYWRIGHT_DONE');
})().catch((e) => { console.error('FATAL', e); process.exit(1); });