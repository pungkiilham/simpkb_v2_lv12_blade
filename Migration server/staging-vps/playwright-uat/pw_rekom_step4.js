// SIM PKB — REKOM STEP 4 (real browser, as VERIFIKATOR): listrekom -> Lookup -> (Proses if allowed) -> preview
// Safety: if Kemenhub lookup unexpectedly SUCCEEDS with synthetic data, HOLD before Proses (no insert into ministry system) and report.
const { chromium } = require('playwright');
const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const BASE = 'http://103.157.96.199';
const HK = 'SHA256:oCfYEE64zIHiAcvYrhVaYXKZAEi3o9G6IvXA0+eLjU8';
const VPS_PW = '1qJ*snaUNJp7';
const UAT_PW = 'Uat#Migrasi2026!';
const PGID2 = '39937bfb-2bd3-4635-ab8e-444404ef3689';
const DIR = __dirname;
const SHOTS = path.resolve(DIR, '..', 'uat-evidence', 'playwright-rekom');
fs.mkdirSync(SHOTS, { recursive: true });
const log = [];
function say(m) { const s = String(m); console.log(s); log.push(s); fs.writeFileSync(path.join(SHOTS, 'run_log_step4.txt'), log.join('\n')); }
function dumpDb() {
  try {
    const cmd = `plink -ssh -batch -hostkey "${HK}" -pw "${VPS_PW}" root@103.157.96.199 "bash /root/migration/rek_dump.sh"`;
    say(execSync(cmd, { encoding: 'utf8' }).trim());
  } catch (e) { say('  !! db dump failed'); }
}
async function acceptSwal(page, timeout = 6000) {
  try { await page.waitForSelector('.swal2-container .swal2-confirm', { timeout }); await page.click('.swal2-container .swal2-confirm'); return true; } catch { return false; }
}

(async () => {
  const browser = await chromium.launch({ headless: true });
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  page.on('pageerror', (e) => say('!! pageerror: ' + String(e).slice(0, 140)));
  try {
    say('== LOGIN as uat_ver (verifikator) ==');
    await page.goto(BASE + '/login', { waitUntil: 'networkidle', timeout: 30000 });
    await page.fill('input[name="username"]', 'uat_ver');
    await page.fill('input[name="password"]', UAT_PW);
    const btn = page.locator('button[type="submit"]').first();
    if (await btn.count()) await btn.click(); else await page.press('input[name="password"]', 'Enter');
    await page.waitForURL('**/dashboard**', { timeout: 20000 });
    await page.waitForTimeout(1000);
    say('logged in');

    say('\n== /listrekom?search=UAT-REKOM ==');
    await page.goto(BASE + '/listrekom?search=UAT-REKOM', { waitUntil: 'domcontentloaded', timeout: 60000 });
    await page.waitForTimeout(2000);
    await page.screenshot({ path: path.join(SHOTS, '05b_listrekom_verifikator.png') });
    const rowBtn = page.locator(`button[data-id="${PGID2}"]`).first();
    const cnt = await rowBtn.count();
    say('action button for rekom pengujian: ' + cnt);
    if (!cnt) {
      const anyBtn = await page.locator('button[data-state="confirm"]').count();
      say('confirm-state buttons on page: ' + anyBtn);
      say('!! still no button - abort');
      dumpDb();
      return;
    }
    await rowBtn.click();
    await page.waitForTimeout(1200);
    await page.screenshot({ path: path.join(SHOTS, '06b_rekom_modal_verifikator.png') });

    say('\n== LOOKUP (real Kemenhub API call, read-only) ==');
    const lkPosted = [];
    const lkOn = async (r) => {
      if (r.request().method() === 'PATCH' && r.url().includes('/lookup')) { let b = ''; try { b = (await r.text()).slice(0, 350); } catch (e) { } lkPosted.push(r.status() + ' ' + b); }
    };
    page.on('response', lkOn);
    await page.click('#lookupBtn');
    const t0 = Date.now(); while (lkPosted.length === 0 && Date.now() - t0 < 50000) await page.waitForTimeout(500);
    page.off('response', lkOn);
    say('lookup PATCH: ' + (lkPosted[0] || 'NO RESPONSE (timeout)'));
    await page.waitForTimeout(1500);
    const lookupStatus = await page.evaluate(() => { const el = document.getElementById('lookupStatus'); return el ? (el.innerText || '').slice(0, 300) : 'NO_EL'; });
    const views = await page.evaluate(() => ['viewConfirm', 'viewSuccess', 'viewError'].map((id) => { const el = document.getElementById(id); return id + '=' + (el && !el.classList.contains('hidden') ? 'VISIBLE' : 'hidden'); }).join(' '));
    const procDisabled = await page.evaluate(() => { const b = document.getElementById('processBtn'); return b ? b.disabled : 'NO_EL'; });
    say('lookupStatus: ' + lookupStatus);
    say('views: ' + views + ' | processBtn disabled=' + procDisabled);
    await page.screenshot({ path: path.join(SHOTS, '07b_after_lookup.png') });

    if (procDisabled === false) {
      say('== LOOKUP SUCCEEDED with synthetic data -> HOLD: not clicking Proses (ministry insert guard decision for user) ==');
      say('HOLD_FOR_USER');
    } else {
      say('== Proses stays DISABLED => guard proven: no insertexam sent to Kemenhub with synthetic test data ==');
      // show the error view if present
      const errTxt = await page.evaluate(() => { const el = document.getElementById('errorMessage'); return el ? (el.innerText || '').slice(0, 200) : ''; });
      if (errTxt) say('errorMessage: ' + errTxt);
    }
    say('\n== DB FINAL (data kept) ==');
    dumpDb();
    say('REKOM_STEP4_DONE');
  } catch (e) {
    say('FATAL: ' + (e && e.stack ? e.stack.slice(0, 400) : e));
    await page.screenshot({ path: path.join(SHOTS, '99_step4_FAIL.png') }).catch(() => { });
  } finally {
    fs.writeFileSync(path.join(SHOTS, 'run_log_step4.txt'), log.join('\n'));
    await browser.close();
  }
})().catch((e) => { console.error('FATAL', e); process.exit(1); });
