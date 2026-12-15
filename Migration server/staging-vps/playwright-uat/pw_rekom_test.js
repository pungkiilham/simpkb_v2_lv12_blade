// SIM PKB — REKOM E2E TEST (real browser). DATA IS KEPT (proof run).
// Steps: 1) new kendaraan (master data) 2) daftar BARU s.d. selesai (verifikasi LULUS)
//        3) daftar REKOM (Mutasi Keluar, area DISHUB KOTA BATU) 4) listrekom -> Lookup -> Proses/preview
// NOTE: Lookup/Proses call the REAL Kemenhub API (ujiberkala-middle.kemenhub.go.id).
// Lookup = read-only probe (safe). Proses (insertexam) only fires if lookup SUCCEEDS;
// with synthetic test data the ministry should reject it and the UI guard keeps Proses disabled.
const { chromium } = require('playwright');
const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const BASE = 'http://103.157.96.199';
const HK = 'SHA256:oCfYEE64zIHiAcvYrhVaYXKZAEi3o9G6IvXA0+eLjU8';
const VPS_PW = '1qJ*snaUNJp7';
const UAT_PW = 'Uat#Migrasi2026!';
const DIR = __dirname;
const SHOTS = path.resolve(DIR, '..', 'uat-evidence', 'playwright-rekom');
const SMALL = path.join(DIR, '..', 'test-photos', 'foto_kecil.jpg');
const BIG = path.join(DIR, '..', 'test-photos', 'foto_besar_a.jpg');
const MESIN = 'UAT-REKOM-MES-001';
const AREA_ID = 237; // KBATU - DISHUB KOTA BATU

fs.mkdirSync(SHOTS, { recursive: true });
const log = [];
function say(m) { const s = String(m); console.log(s); log.push(s); fs.writeFileSync(path.join(SHOTS, 'run_log.txt'), log.join('\n')); }
function lookup(marker) {
  try {
    const cmd = `plink -ssh -batch -hostkey "${HK}" -pw "${VPS_PW}" root@103.157.96.199 "bash /root/migration/e2e_lookup.sh ${marker}"`;
    const out = execSync(cmd, { encoding: 'utf8', maxBuffer: 16 * 1024 * 1024 });
    const m = out.trim().match(/[[{][\s\S]*[\]}]/);
    return m ? JSON.parse(m[0]) : null;
  } catch (e) { say('  !! lookup failed: ' + String(e).slice(0, 120)); return null; }
}
async function acceptSwal(page, timeout = 6000) {
  try { await page.waitForSelector('.swal2-container .swal2-confirm', { timeout }); await page.click('.swal2-container .swal2-confirm'); return true; } catch { return false; }
}
async function apiPost(page, url, fields) {
  return await page.evaluate(async ({ url, fields }) => {
    const fd = new FormData();
    for (const [k, v] of Object.entries(fields)) if (v !== null && v !== undefined && v !== '') fd.append(k, v);
    const meta = document.querySelector('meta[name="csrf-token"]');
    const inp = document.querySelector('input[name="_token"]');
    const token = (meta && meta.content) || (inp && inp.value) || '';
    if (token) fd.append('_token', token);
    try { const res = await fetch(url, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token } }); return { status: res.status }; }
    catch (e) { return { status: 'ERR ' + e.message }; }
  }, { url, fields });
}

const CARDS = [['prauji', 'hasil_pra_uji'], ['emisi', 'hasil_uji_emisi'], ['pitlift', 'hasil_uji_pit_lift'], ['lampu', 'hasil_uji_lampu'], ['rem', 'hasil_uji_rem'], ['kincup', 'hasil_uji_kuncup'], ['speedo', 'hasil_uji_speedo']];

async function saveCardUI(page, pgid, card, field) {
  await page.waitForSelector(`#${card}-submit`, { state: 'visible', timeout: 20000 });
  const val = await page.evaluate((f) => {
    const sel = document.querySelector(`select[name="${f}"]`);
    if (!sel) return 'NO_SELECT';
    let opt = [...sel.options].find((o) => o.value === '2') || [...sel.options].find((o) => /lulus/i.test(o.textContent) && !/tidak/i.test(o.textContent));
    if (!opt) return 'NO_OPTION';
    sel.value = opt.value; sel.dispatchEvent(new Event('change', { bubbles: true })); return opt.value;
  }, field);
  if (val === 'NO_SELECT' || val === 'NO_OPTION') { say(`  !! ${card}: ${val}`); return false; }
  const posted = [];
  const onResp = (r) => { if (r.request().method() === 'POST' && r.url().split('?')[0] === `${BASE}/pengujian/${pgid}/${card}`) posted.push(r.status()); };
  page.on('response', onResp);
  await page.click(`#${card}-submit`);
  await acceptSwal(page);
  const t0 = Date.now(); while (posted.length === 0 && Date.now() - t0 < 20000) await page.waitForTimeout(300);
  page.off('response', onResp);
  await acceptSwal(page, 8000);
  await page.waitForTimeout(900);
  say(`  ${card}: HTTP ${posted.length ? posted[0] : 'NONE'}`);
  return posted.length > 0 && posted[0] === 200;
}

async function buatPendaftaranUI(page, opts) {
  await page.goto(BASE + '/newpendaftaran', { waitUntil: 'domcontentloaded', timeout: 60000 });
  await page.waitForSelector('#pendaftaran-form', { timeout: 20000 });
  await page.fill('#nama_pemilik', opts.nama_pemilik);
  await page.fill('#nomor_polisi', opts.plate);
  await page.fill('#nomor_mesin', MESIN);
  await page.fill('#tanggal_mati_uji', '2027-12-31');
  const jval = await page.evaluate((nn) => {
    const sel = document.getElementById('jenis_layanan');
    if (!sel) return 'NO_SELECT';
    let opt = [...sel.options].find((o) => o.value === String(nn));
    if (!opt) { const real = [...sel.options].filter((o) => o.value !== ''); opt = real[nn - 1]; }
    if (!opt) return 'NO_OPTION';
    sel.value = opt.value; sel.dispatchEvent(new Event('change', { bubbles: true })); return sel.value;
  }, opts.jenis);
  if (jval === 'NO_SELECT' || jval === 'NO_OPTION') { say('  !! jenis ' + jval); return false; }
  // jenis-dependent required fields (blade toggleNoSuratKehilangan)
  await page.waitForTimeout(300);
  const needs = await page.evaluate(() => {
    const ns = document.getElementById('nosuratkehilangan');
    const ar = document.getElementById('area_id');
    return { nsReq: !!(ns && ns.required), arReq: !!(ar && ar.required) };
  });
  if (needs.nsReq) await page.fill('#nosuratkehilangan', 'UAT-SURAT-REKOM');
  if (needs.arReq && !opts.area_id) await page.selectOption('#area_id', '237');
  if (needs.nsReq || (needs.arReq && !opts.area_id)) say(`  required fields filled: nosurat=${needs.nsReq} area=${needs.arReq}`);
  await page.selectOption('#status_pendaftaran', 'diterima');
  if (opts.area_id) {
    const aval = await page.evaluate((aid) => {
      const sel = document.getElementById('area_id');
      if (!sel) return 'NO_SELECT';
      const opt = [...sel.options].find((o) => o.value === String(aid));
      if (!opt) return 'NO_OPTION';
      sel.value = opt.value; sel.dispatchEvent(new Event('change', { bubbles: true })); return sel.value;
    }, opts.area_id);
    say('  area_id select: ' + aval);
  }
  await page.evaluate((id) => { document.getElementById('kendaraan_id').value = id; }, opts.kendaraan_id);
  await page.screenshot({ path: path.join(SHOTS, opts.shot) });
  await page.click('#pendaftaran-form button[type="submit"]');
  await acceptSwal(page, 5000); // duplicate warning (same kendaraan, jenis beda)
  await acceptSwal(page, 2500); // second stage if any
  await page.waitForURL((u) => u.pathname === '/pendaftaran', { timeout: 30000 }).catch(() => { });
  return page.url();
}

(async () => {
  const browser = await chromium.launch({ headless: true });
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await ctx.newPage();
  page.on('pageerror', (e) => say('!! pageerror: ' + String(e).slice(0, 140)));
  try {
    say('== LOGIN ==');
    await page.goto(BASE + '/login', { waitUntil: 'networkidle', timeout: 30000 });
    await page.fill('input[name="username"]', 'uat_test');
    await page.fill('input[name="password"]', UAT_PW);
    const btn = page.locator('button[type="submit"]').first();
    if (await btn.count()) await btn.click(); else await page.press('input[name="password"]', 'Enter');
    await page.waitForURL('**/dashboard**', { timeout: 20000 });
    await page.waitForTimeout(1000);
    say('logged in');

    say('\n== STEP 1: NEW KENDARAAN (master data) ==');
    const kr = await apiPost(page, '/kendaraan', {
      nomor_uji: 'UAT-REKOM-UJI-001', nomor_kendaraan: 'UAT-REKOM-01', nama_pemilik: 'UAT REKOM PEMILIK SATU',
      nomor_rangka: 'UAT-REKOM-RNG-001', nomor_mesin: MESIN, tanggal_mati_uji: '2027-12-31', tanggal_stnk: '2026-01-15',
      kelasjalan_id: 1, fuel_id: 1, vehicle_brand_id: 1, vehicle_type_id: 1, vehicle_varian_type_id: 24, vehicle_varian_id: 14, vehicle_sub_id: 1,
      kabupaten: 'Kota Batu', jbb: 0, muatan_sumbu_terberat: 0, tempat_duduk: 2, daya_angkut_barang: 0, mst: 0, daya_mesin: 0,
      dimensi_panjang: 4000, dimensi_lebar: 1800, dimensi_tinggi: 2000, bak_panjang: 0, bak_lebar: 0, bak_tinggi: 0, roh: 0, foh: 0, jarak_terendah: 150,
      jumlah_sumbu: 2, konfigurasi_sumbu_1: 2, berat_sumbu_1: 1000, pemakaian_sumbu_1: 'DEPAN', daya_sumbu_1: 2500,
      merk: 'UATMERK', tipe: 'UATTIPE', jenis_pemilik_id: 1, jenis_identitas: 'KTP', nomor_identitas: '3579000000000901',
      alamat_pemilik: 'JL UAT REKOM NO 1', kelurahan: 'UAT', kecamatan: 'UAT', provinsi: 'JAWA TIMUR', tahun: 2026, nomor_wa: '081234567890', status: 'Aktif',
    });
    say('POST /kendaraan: HTTP ' + kr.status);
    const info1 = lookup(MESIN);
    if (!info1 || !info1.kendaraan_id) throw new Error('kendaraan missing');
    const KENDID = info1.kendaraan_id;
    say('kendaraan id: ' + KENDID.slice(0, 8));

    say('\n== STEP 2: DAFTAR BARU s.d. SELESAI (jenis 1) ==');
    await buatPendaftaranUI(page, { nama_pemilik: 'UAT REKOM PEMILIK SATU', plate: 'UAT-REKOM-01', jenis: 1, kendaraan_id: KENDID, shot: '01_pendaftaran_baru_form.png' });
    const info2 = lookup(MESIN);
    if (!info2 || !info2.pengujian_id) throw new Error('pendaftaran/baru pengujian missing');
    const PGID1 = info2.pengujian_id;
    say(`baru: pfd ${String(info2.pendaftaran_id).slice(0, 8)} pg ${PGID1.slice(0, 8)} queue ${info2.queue}`);
    await page.goto(`${BASE}/pengujian/${PGID1}/edit`, { waitUntil: 'domcontentloaded', timeout: 60000 });
    await page.waitForTimeout(1500);
    // foto (1 small + 1 large)
    await page.waitForSelector('#foto-submit', { state: 'visible', timeout: 20000 });
    await page.setInputFiles('#foto_depan', SMALL);
    await page.setInputFiles('#foto_belakang', BIG);
    const fPosted = [];
    const fOn = async (r) => { if (r.request().method() === 'POST' && r.url().split('?')[0] === `${BASE}/pengujian/${PGID1}/foto`) { let b = ''; try { b = (await r.text()).slice(0, 150); } catch (e) { } fPosted.push(r.status() + ' ' + b); } };
    page.on('response', fOn);
    await page.click('#foto-submit');
    await acceptSwal(page);
    const ft0 = Date.now(); while (fPosted.length === 0 && Date.now() - ft0 < 60000) await page.waitForTimeout(400);
    page.off('response', fOn);
    await acceptSwal(page, 8000);
    await page.waitForTimeout(1500);
    say('  foto: ' + (fPosted[0] || 'NONE'));
    await page.screenshot({ path: path.join(SHOTS, '02_baru_foto.png') });
    for (const [card, field] of CARDS) await saveCardUI(page, PGID1, card, field);
    await apiPost(page, '/pengujian/approval/initialize', { pengujian_id: PGID1 });
    const au = await apiPost(page, '/pengujian/approval/update', { pengujian_id: PGID1, status: 'approved' });
    say('  approval update: HTTP ' + au.status);
    await page.reload({ waitUntil: 'domcontentloaded' }); await page.waitForTimeout(1500);
    await page.waitForSelector('#verifikasi-btn', { timeout: 20000 });
    const vEnabled = await page.evaluate(() => { const b = document.getElementById('verifikasi-btn'); return !!b && !b.disabled; });
    say('  verifikasi btn enabled: ' + vEnabled);
    if (vEnabled) {
      const vPosted = [];
      const vOn = (r) => { if (r.request().method() === 'POST' && r.url().split('?')[0] === `${BASE}/pengujian/${PGID1}/verifikasi`) vPosted.push(r.status()); };
      page.on('response', vOn);
      await page.click('#verifikasi-btn');
      await acceptSwal(page);
      const vt0 = Date.now(); while (vPosted.length === 0 && Date.now() - vt0 < 60000) await page.waitForTimeout(400);
      page.off('response', vOn);
      await acceptSwal(page, 8000);
      say('  verifikasi: HTTP ' + (vPosted[0] || 'NONE'));
    }
    await page.waitForTimeout(1000);
    const fin1 = lookup(MESIN);
    say('  DB baru: hasil_final=' + (fin1 ? fin1.hasil_final : '?') + ' dp_idx=' + (fin1 ? fin1.dp_idx : '?'));
    await page.screenshot({ path: path.join(SHOTS, '03_baru_selesai.png') });

    say('\n== STEP 3: DAFTAR REKOM (Mutasi Keluar, jenis 6, area DISHUB KOTA BATU) ==');
    await buatPendaftaranUI(page, { nama_pemilik: 'UAT REKOM PEMILIK SATU', plate: 'UAT-REKOM-01', jenis: 6, kendaraan_id: KENDID, area_id: AREA_ID, shot: '04_pendaftaran_rekom_form.png' });
    const info3 = lookup(MESIN); // DESC LIMIT 1 -> latest = rekom
    if (!info3 || !info3.pengujian_id) throw new Error('rekom pengujian missing');
    const PGID2 = info3.pengujian_id;
    say(`rekom: pfd ${String(info3.pendaftaran_id).slice(0, 8)} pg ${PGID2.slice(0, 8)} queue ${info3.queue}`);
    if (String(info3.pendaftaran_id) === String(info2.pendaftaran_id)) say('  !! WARNING: latest == baru (rekom pendaftaran may not have been created)');

    say('\n== STEP 4: LISTREKOM -> LOOKUP -> PROSES ==');
    await page.goto(BASE + '/listrekom?search=UAT-REKOM', { waitUntil: 'domcontentloaded', timeout: 60000 });
    await page.waitForTimeout(2000);
    await page.screenshot({ path: path.join(SHOTS, '05_listrekom.png') });
    const rowBtn = page.locator(`button[data-id="${PGID2}"]`).first();
    const btnCount = await rowBtn.count();
    say('row action button found: ' + btnCount);
    if (!btnCount) { say('!! no row button - is the record on today\'s list? aborting rekom step'); }
    else {
      await rowBtn.click();
      await page.waitForTimeout(1200);
      await page.screenshot({ path: path.join(SHOTS, '06_rekom_modal.png') });
      const lkPosted = [];
      const lkOn = async (r) => {
        if (r.request().method() === 'PATCH' && r.url().includes('/lookup')) { let b = ''; try { b = (await r.text()).slice(0, 300); } catch (e) { } lkPosted.push(r.status() + ' ' + b); }
      };
      page.on('response', lkOn);
      await page.click('#lookupBtn');
      const lt0 = Date.now(); while (lkPosted.length === 0 && Date.now() - lt0 < 45000) await page.waitForTimeout(500);
      page.off('response', lkOn);
      say('lookup PATCH: ' + (lkPosted[0] || 'NO RESPONSE (timeout)'));
      await page.waitForTimeout(1500);
      const lookupStatus = await page.evaluate(() => { const el = document.getElementById('lookupStatus'); return el ? (el.innerText || '').slice(0, 250) : 'NO_EL'; });
      const views = await page.evaluate(() => ['viewConfirm', 'viewSuccess', 'viewError'].map((id) => { const el = document.getElementById(id); return id + '=' + (el && !el.classList.contains('hidden') ? 'VISIBLE' : 'hidden'); }).join(' '));
      const procDisabled = await page.evaluate(() => { const b = document.getElementById('processBtn'); return b ? b.disabled : 'NO_EL'; });
      say('lookupStatus: ' + lookupStatus);
      say('views: ' + views + ' | processBtn disabled=' + procDisabled);
      await page.screenshot({ path: path.join(SHOTS, '07_after_lookup.png') });
      if (procDisabled === false) {
        say('== lookup SUCCEEDED -> clicking Proses (insertexam to Kemenhub) ==');
        const prPosted = [];
        const prOn = async (r) => { if (r.request().method() === 'PATCH' && r.url().includes('/proses')) { let b = ''; try { b = (await r.text()).slice(0, 300); } catch (e) { } prPosted.push(r.status() + ' ' + b); } };
        page.on('response', prOn);
        await page.click('#processBtn');
        await acceptSwal(page, 4000);
        const pt0 = Date.now(); while (prPosted.length === 0 && Date.now() - pt0 < 45000) await page.waitForTimeout(500);
        page.off('response', prOn);
        say('proses PATCH: ' + (prPosted[0] || 'NO RESPONSE'));
        await page.waitForTimeout(1500);
        await page.screenshot({ path: path.join(SHOTS, '08_after_proses.png') });
        // preview letter if success view
        const succ = await page.evaluate(() => { const el = document.getElementById('viewSuccess'); return el && !el.classList.contains('hidden'); });
        if (succ) {
          await page.goto(BASE + '/listrekom/' + PGID2 + '/preview', { waitUntil: 'networkidle', timeout: 45000 }).catch(() => { });
          await page.waitForTimeout(1500);
          await page.screenshot({ path: path.join(SHOTS, '09_surat_rekom_preview.png'), fullPage: true });
          say('preview surat rekom: captured');
        }
      } else {
        say('== Proses remains DISABLED (guard works: no insertexam sent to Kemenhub with synthetic data) ==');
      }
    }

    say('\n== DB FINAL STATE (data kept) ==');
    try {
      const cmd = `plink -ssh -batch -hostkey "${HK}" -pw "${VPS_PW}" root@103.157.96.199 "mysql -N sim_pkb -e \\"SELECT CONCAT(jp.name,' | pfd=',p.id,' | pg=',pg.id,' | hasil=',IFNULL(pg.hasil_pengujian,'NULL'),' | kemenhub=',IFNULL(LEFT(pg.kemenhub_lastexam_result,60),'NULL'),' | tgl_uji=',p.tanggal_uji) FROM pendaftarans p JOIN kendaraans k ON k.id=p.kendaraan_id LEFT JOIN pengujians pg ON pg.pendaftaran_id=p.id LEFT JOIN jenis_pengujians jp ON jp.id=p.jenis_pengujian_id WHERE k.nomor_mesin='${MESIN}' ORDER BY p.created_at;\\""`;
      const out = execSync(cmd, { encoding: 'utf8' });
      say(out.trim());
    } catch (e) { say('  !! final db dump failed'); }
    say('\nREKOM_TEST_DONE — DATA KEPT ON SERVER');
  } catch (e) {
    say('FATAL: ' + (e && e.stack ? e.stack.slice(0, 400) : e));
    await page.screenshot({ path: path.join(SHOTS, '99_FAIL.png') }).catch(() => { });
  } finally {
    fs.writeFileSync(path.join(SHOTS, 'run_log.txt'), log.join('\n'));
    await browser.close();
  }
})().catch((e) => { console.error('FATAL', e); process.exit(1); });
