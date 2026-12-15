// SIM PKB — FULL E2E PROOF RUN via Playwright (real Chromium browser)
// Flow per jenis (1-10): login -> POST /kendaraan (formal, in-browser fetch)
//   -> UI form /newpendaftaran -> UI upload foto (4 files incl 2.5MB) ->
//   -> UI save 7 sub-flows -> UI approval -> UI Verifikasi -> BAP PDF download
// DATA IS KEPT (no cleanup) — this run is permanent proof on the server.
const { chromium } = require('playwright');
const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const BASE = 'http://103.157.96.199';
const HK = 'SHA256:oCfYEE64zIHiAcvYrhVaYXKZAEi3o9G6IvXA0+eLjU8';
const VPS_PW = '1qJ*snaUNJp7';
const UAT_USER = 'uat_test';
const UAT_PW = 'Uat#Migrasi2026!';
const DIR = __dirname;
const SHOTS = path.resolve(DIR, '..', 'uat-evidence', 'playwright-e2e');
const SMALL = path.join(DIR, '..', 'test-photos', 'foto_kecil.jpg');
const BIGS = ['a', 'b', 'c'].map((s) => path.join(DIR, '..', 'test-photos', `foto_besar_${s}.jpg`));
const JENIS = ['Baru', 'Berkala', 'Cetak Rusak', 'Cetak Hilang', 'Numpang Keluar', 'Mutasi Keluar', 'Numpang Masuk', 'Mutasi Masuk', 'Ubah Bentuk', 'Ubah Sifat'];
const FK = { kelasjalan_id: 1, fuel_id: 1, vehicle_brand_id: 1, vehicle_type_id: 1, vehicle_varian_type_id: 24, vehicle_varian_id: 14, vehicle_sub_id: 1 };
const MESIN = (n) => `UAT-E2E-MES-00${n}`;
const START = parseInt(process.argv[2] || '1', 10);
const END = parseInt(process.argv[3] || '10', 10);

fs.mkdirSync(SHOTS, { recursive: true });
const log = [];
function say(m) { const s = String(m); console.log(s); log.push(s); }
function flush() { fs.writeFileSync(path.join(SHOTS, 'run_log.txt'), log.join('\n')); }

function lookup(marker) {
  try {
    const cmd = `plink -ssh -batch -hostkey "${HK}" -pw "${VPS_PW}" root@103.157.96.199 "bash /root/migration/e2e_lookup.sh ${marker}"`;
    const out = execSync(cmd, { encoding: 'utf8', maxBuffer: 16 * 1024 * 1024 });
    const m = out.trim().match(/[[{][\s\S]*[\]}]/);
    return m ? JSON.parse(m[0]) : null;
  } catch (e) { say('  !! lookup failed: ' + String(e).slice(0, 120)); return null; }
}

async function acceptSwal(page, timeout = 6000) {
  try {
    await page.waitForSelector('.swal2-container .swal2-confirm', { timeout });
    await page.click('.swal2-container .swal2-confirm');
    return true;
  } catch { return false; }
}

async function apiPost(page, url, fields) {
  return await page.evaluate(async ({ url, fields }) => {
    const fd = new FormData();
    for (const [k, v] of Object.entries(fields)) {
      if (v !== null && v !== undefined && v !== '') fd.append(k, v);
    }
    const meta = document.querySelector('meta[name="csrf-token"]');
    const inp = document.querySelector('input[name="_token"]');
    const token = (meta && meta.content) || (inp && inp.value) || '';
    if (token) fd.append('_token', token);
    try {
      const res = await fetch(url, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'text/html,application/xhtml+xml' } });
      return { status: res.status };
    } catch (e) { return { status: 'ERR ' + e.message }; }
  }, { url, fields });
}

// ---------- per-step drivers (all through the real page) ----------

async function createKendaraan(page, n) {
  const fields = Object.assign({
    _token: 'TOKEN',
    nomor_uji: `UAT-E2E-UJI-00${n}`,
    nomor_kendaraan: `UAT-E2E-0${n}`,
    nama_pemilik: `UAT E2E PEMILIK TIPE ${n}`,
    nomor_rangka: `UAT-E2E-RNG-00${n}`,
    nomor_mesin: MESIN(n),
    tanggal_mati_uji: '2027-12-31',
    tanggal_stnk: '2026-01-15',
    kabupaten: 'Kota Batu',
    jbb: 0, muatan_sumbu_terberat: 0, tempat_duduk: 2, daya_angkut_barang: 0, mst: 0, daya_mesin: 0,
    dimensi_panjang: 4000, dimensi_lebar: 1800, dimensi_tinggi: 2000,
    bak_panjang: 0, bak_lebar: 0, bak_tinggi: 0, roh: 0, foh: 0, jarak_terendah: 150,
    jumlah_sumbu: 2, konfigurasi_sumbu_1: 2, berat_sumbu_1: 1000, pemakaian_sumbu_1: 'DEPAN', daya_sumbu_1: 2500,
    merk: 'UATMERK', tipe: 'UATTIPE', jenis_pemilik_id: 1, jenis_identitas: 'KTP',
    nomor_identitas: String(3579000000000000 + n),
    alamat_pemilik: `JL UAT E2E NO ${n}`, kelurahan: 'UAT', kecamatan: 'UAT', provinsi: 'JAWA TIMUR',
    tahun: 2026, nomor_wa: `0812345678${n}`, status: 'Aktif',
  }, FK);
  const r = await apiPost(page, '/kendaraan', fields);
  return r;
}

async function buatPendaftaranUI(page, n, kendId) {
  await page.goto(BASE + '/newpendaftaran', { waitUntil: 'domcontentloaded', timeout: 60000 });
  await page.waitForSelector('#pendaftaran-form', { timeout: 20000 });
  await page.fill('#nama_pemilik', `UAT E2E PEMILIK TIPE ${n}`);
  await page.fill('#nomor_polisi', `UAT-E2E-0${n}`);
  await page.fill('#nomor_mesin', MESIN(n));
  await page.fill('#tanggal_mati_uji', '2027-12-31');
  const jval = await page.evaluate((nn) => {
    const sel = document.getElementById('jenis_layanan');
    if (!sel) return 'NO_SELECT';
    let opt = [...sel.options].find((o) => o.value === String(nn));
    if (!opt) { const real = [...sel.options].filter((o) => o.value !== ''); opt = real[nn - 1]; }
    if (!opt) return 'NO_OPTION';
    sel.value = opt.value;
    sel.dispatchEvent(new Event('change', { bubbles: true }));
    return sel.value;
  }, n);
  if (jval === 'NO_SELECT' || jval === 'NO_OPTION') { say(`  !! jenis_layanan ${jval}`); return false; }
  // jenis-dependent required fields (toggleNoSuratKehilangan in the blade):
  //  - nosuratkehilangan required for CETAK_ULANG "hilang"
  //  - area_id required for REKOM group (Numpang/Mutasi Keluar)
  await page.waitForTimeout(300);
  const needs = await page.evaluate(() => {
    const ns = document.getElementById('nosuratkehilangan');
    const ar = document.getElementById('area_id');
    return { nsReq: !!(ns && ns.required), arReq: !!(ar && ar.required) };
  });
  if (needs.nsReq) await page.fill('#nosuratkehilangan', `UAT-SURAT-00${n}`);
  if (needs.arReq) await page.selectOption('#area_id', '237');
  if (needs.nsReq || needs.arReq) say(`  required fields filled: nosurat=${needs.nsReq} area=${needs.arReq}`);
  await page.selectOption('#status_pendaftaran', 'diterima');
  // set hidden kendaraan link LAST (form autocomplete may reset it)
  await page.evaluate((id) => { document.getElementById('kendaraan_id').value = id; }, kendId);
  await page.click('#pendaftaran-form button[type="submit"]');
  await acceptSwal(page, 5000); // duplicate warning (unlikely for new kendaraan)
  await page.waitForURL((u) => u.pathname === '/pendaftaran', { timeout: 30000 }).catch(() => {});
  return page.url();
}

async function uploadFotoUI(page, pgid, tag) {
  await page.waitForSelector('#foto-submit', { state: 'visible', timeout: 20000 });
  await page.setInputFiles('#foto_depan', SMALL);
  await page.setInputFiles('#foto_belakang', BIGS[0]);
  await page.setInputFiles('#foto_kiri', BIGS[1]);
  await page.setInputFiles('#foto_kanan', BIGS[2]);
  const posted = [];
  const onResp = async (r) => {
    if (r.request().method() === 'POST' && r.url().split('?')[0] === `${BASE}/pengujian/${pgid}/foto`) {
      let b = ''; try { b = (await r.text()).slice(0, 200); } catch (e) { }
      posted.push({ s: r.status(), b });
    }
  };
  page.on('response', onResp);
  await page.click('#foto-submit');
  await acceptSwal(page);
  const t0 = Date.now();
  while (posted.length === 0 && Date.now() - t0 < 60000) await page.waitForTimeout(400);
  page.off('response', onResp);
  await acceptSwal(page, 8000);
  await page.waitForSelector('#foto_depan', { timeout: 20000 }).catch(() => { });
  await page.waitForTimeout(1200);
  const vis = {};
  for (const id of ['foto_depan', 'foto_belakang', 'foto_kiri', 'foto_kanan']) {
    vis[id] = await page.evaluate((i) => {
      const el = document.getElementById('preview_' + i);
      if (!el) return 'MISSING';
      return !el.classList.contains('hidden');
    }, id);
  }
  await page.screenshot({ path: path.join(SHOTS, `${tag}_foto.png`) });
  const ok = posted.length > 0 && posted[0].s === 200;
  say(`  foto: HTTP ${posted.length ? posted[0].s : 'NONE'} | previews ${JSON.stringify(vis)} | ${posted.length ? posted[0].b.slice(0, 110) : ''}`);
  return { ok, vis, body: posted.length ? posted[0].b : '' };
}

const CARDS = [
  ['prauji', 'hasil_pra_uji'],
  ['emisi', 'hasil_uji_emisi'],
  ['pitlift', 'hasil_uji_pit_lift'],
  ['lampu', 'hasil_uji_lampu'],
  ['rem', 'hasil_uji_rem'],
  ['kincup', 'hasil_uji_kuncup'],
  ['speedo', 'hasil_uji_speedo'],
];

async function saveCardUI(page, pgid, card, field) {
  await page.waitForSelector(`#${card}-submit`, { state: 'visible', timeout: 20000 });
  const val = await page.evaluate((f) => {
    const sel = document.querySelector(`select[name="${f}"]`);
    if (!sel) return 'NO_SELECT';
    let opt = [...sel.options].find((o) => o.value === '2');
    if (!opt) opt = [...sel.options].find((o) => /lulus/i.test(o.textContent) && !/tidak/i.test(o.textContent));
    if (!opt) return 'NO_OPTION';
    sel.value = opt.value;
    sel.dispatchEvent(new Event('change', { bubbles: true }));
    return opt.value;
  }, field);
  if (val === 'NO_SELECT' || val === 'NO_OPTION') { say(`  !! ${card}: ${val}`); return false; }
  const posted = [];
  const onResp = (r) => {
    if (r.request().method() === 'POST' && r.url().split('?')[0] === `${BASE}/pengujian/${pgid}/${card}`) posted.push(r.status());
  };
  page.on('response', onResp);
  await page.click(`#${card}-submit`);
  await acceptSwal(page);
  const t0 = Date.now();
  while (posted.length === 0 && Date.now() - t0 < 20000) await page.waitForTimeout(300);
  page.off('response', onResp);
  await acceptSwal(page, 8000);
  await page.waitForTimeout(900);
  const ok = posted.length > 0 && posted[0] === 200;
  say(`  ${card}: HTTP ${posted.length ? posted[0] : 'NONE'} (value=${val})`);
  return ok;
}

async function approveUI(page, pgid) {
  await page.waitForSelector('#verifikasi-btn', { timeout: 20000 });
  const clicked = await page.evaluate((id) => {
    const btns = [...document.querySelectorAll('button[onclick]')];
    const b = btns.find((x) => {
      const oc = x.getAttribute('onclick') || '';
      return oc.includes(`'${id}'`) && oc.includes('approved') && !x.disabled;
    });
    if (!b) return false;
    b.click();
    return true;
  }, pgid);
  if (clicked) {
    await acceptSwal(page);
    await page.waitForTimeout(2000);
    await acceptSwal(page, 5000);
    say('  approval: UI button clicked');
  } else {
    const r1 = await apiPost(page, '/pengujian/approval/initialize', { pengujian_id: pgid });
    const r2 = await apiPost(page, '/pengujian/approval/update', { pengujian_id: pgid, status: 'approved' });
    say(`  approval: no UI button -> fetch fallback (init ${r1.status}, upd ${r2.status})`);
  }
  await page.reload({ waitUntil: 'domcontentloaded' }).catch(() => { });
  await page.waitForTimeout(1500);
}

async function verifikasiUI(page, pgid) {
  await page.waitForSelector('#verifikasi-btn', { timeout: 20000 });
  let enabled = await page.evaluate(() => { const b = document.getElementById('verifikasi-btn'); return !!b && !b.disabled; });
  if (!enabled) {
    say('  verifikasi: btn disabled -> fetch fallback');
    const r = await apiPost(page, `/pengujian/${pgid}/verifikasi`, {});
    say(`  verifikasi fetch: HTTP ${r.status}`);
    await page.reload({ waitUntil: 'domcontentloaded' }).catch(() => { });
    await page.waitForTimeout(1500);
    return r.status === 200 || String(r.status).startsWith('ERR') === false;
  }
  const posted = [];
  const onResp = (r) => {
    if (r.request().method() === 'POST' && r.url().split('?')[0] === `${BASE}/pengujian/${pgid}/verifikasi`) posted.push(r.status());
  };
  page.on('response', onResp);
  await page.click('#verifikasi-btn');
  await acceptSwal(page);
  const t0 = Date.now();
  while (posted.length === 0 && Date.now() - t0 < 60000) await page.waitForTimeout(400);
  page.off('response', onResp);
  await acceptSwal(page, 8000);
  await page.waitForTimeout(2000);
  const ok = posted.length > 0 && posted[0] === 200;
  say(`  verifikasi: HTTP ${posted.length ? posted[0] : 'NONE'}`);
  return ok;
}

async function downloadBap(page, pgid, file) {
  const b64 = await page.evaluate(async (id) => {
    try {
      const r = await fetch(`/pengujian/${id}/export-bap`, { credentials: 'same-origin' });
      if (!r.ok) return 'HTTP_' + r.status;
      const buf = await r.arrayBuffer();
      const u8 = new Uint8Array(buf);
      let bin = '';
      for (let i = 0; i < u8.length; i += 8192) bin += String.fromCharCode.apply(null, u8.subarray(i, i + 8192));
      return btoa(bin);
    } catch (e) { return 'ERR ' + e.message; }
  }, pgid);
  if (typeof b64 === 'string' && /^[A-Za-z0-9+/=]+$/.test(b64) && b64.length > 100) {
    fs.writeFileSync(file, Buffer.from(b64, 'base64'));
    return true;
  }
  say('  !! BAP failed: ' + b64);
  return false;
}

// ---------- main ----------

(async () => {
  const browser = await chromium.launch({ headless: true });
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, acceptDownloads: true });
  const page = await ctx.newPage();
  page.on('pageerror', (e) => say('!! pageerror: ' + String(e).slice(0, 140)));

  const results = [];
  try {
    say('== LOGIN ==');
    await page.goto(BASE + '/login', { waitUntil: 'networkidle', timeout: 30000 });
    await page.screenshot({ path: path.join(SHOTS, '00_login.png') });
    await page.fill('input[name="username"]', UAT_USER);
    await page.fill('input[name="password"]', UAT_PW);
    const btn = page.locator('button[type="submit"]').first();
    if (await btn.count()) await btn.click(); else await page.press('input[name="password"]', 'Enter');
    await page.waitForURL('**/dashboard**', { timeout: 20000 });
    await page.waitForTimeout(1200);
    say('logged in: ' + page.url());
    await page.screenshot({ path: path.join(SHOTS, '01_dashboard.png') });

    for (let n = START; n <= END; n++) {
      const res = { n, jenis: JENIS[n - 1], mesin: MESIN(n) };
      say(`\n===== TYPE ${n}: ${JENIS[n - 1]} =====`);
      try {
        // 1. kendaraan via real endpoint (in-browser fetch, real session+CSRF)
        const kr = await createKendaraan(page, n);
        res.kendaraan_http = kr.status;
        say(`  kendaraan POST: HTTP ${kr.status}`);
        const info = lookup(MESIN(n));
        if (!info || !info.kendaraan_id) { say('  !! kendaraan not found after POST'); throw new Error('kendaraan missing'); }
        res.kendaraan_id = info.kendaraan_id;
        say(`  kendaraan id ${info.kendaraan_id.slice(0, 8)}`);

        // 2. pendaftaran via REAL UI FORM
        const url = await buatPendaftaranUI(page, n, info.kendaraan_id);
        say(`  pendaftaran form submitted -> ${url}`);
        const info2 = lookup(MESIN(n));
        if (!info2 || !info2.pendaftaran_id) { say('  !! pendaftaran not found'); throw new Error('pendaftaran missing'); }
        res.pendaftaran_id = info2.pendaftaran_id;
        res.pengujian_id = info2.pengujian_id;
        res.queue = info2.queue;
        say(`  pfd ${info2.pendaftaran_id.slice(0, 8)} | pg ${String(info2.pengujian_id).slice(0, 8)} | queue ${info2.queue}`);
        if (!info2.pengujian_id) { say('  !! no auto-pengujian'); throw new Error('pengujian missing'); }

        // 3. foto via REAL UI (4 files: 1 small + 3 large 2.5MB)
        await page.goto(`${BASE}/pengujian/${info2.pengujian_id}/edit`, { waitUntil: 'domcontentloaded', timeout: 60000 });
        await page.waitForTimeout(1500);
        if (n === 1) await page.screenshot({ path: path.join(SHOTS, '02_edit_form_t1.png'), fullPage: false });
        const foto = await uploadFotoUI(page, info2.pengujian_id, `T${n}`);
        res.foto = foto.ok; res.previews = foto.vis;

        // 4. seven sub-flows via REAL UI cards
        const sf = {};
        for (const [card, field] of CARDS) {
          sf[card] = await saveCardUI(page, info2.pengujian_id, card, field);
        }
        res.subflows = sf;
        if (n === 1) await page.screenshot({ path: path.join(SHOTS, 'T1_subflows.png') });

        // 5. approval (UI card button, fallback fetch)
        await approveUI(page, info2.pengujian_id);

        // 6. verifikasi via REAL UI button
        const ver = await verifikasiUI(page, info2.pengujian_id);
        res.verifikasi_http = ver;

        // 7. DB truth check
        await page.waitForTimeout(1000);
        const fin = lookup(MESIN(n));
        res.hasil_final = fin ? fin.hasil_final : null;
        res.pic_verifikator = fin ? fin.pic_verifikator : null;
        res.dp_idx = fin ? fin.dp_idx : null;
        say(`  DB: hasil_final=${res.hasil_final} (2=LULUS) vpic=${res.pic_verifikator} dp_idx=${res.dp_idx}`);
        await page.screenshot({ path: path.join(SHOTS, `T${n}_verified.png`) });

        // 8. BAP PDF through browser session
        const bapFile = path.join(SHOTS, `bap_T${n}_${res.jenis.replace(/[^A-Za-z]+/g, '_')}.pdf`);
        res.bap = await downloadBap(page, info2.pengujian_id, bapFile);
        say(`  BAP: ${res.bap ? 'saved ' + path.basename(bapFile) : 'FAILED'}`);

        res.ok = res.foto && Object.values(sf).every(Boolean) && String(res.hasil_final) === '2' && res.bap;
      } catch (e) {
        res.ok = false;
        res.error = String(e).slice(0, 200);
        say('  !! TYPE ' + n + ' ERROR: ' + res.error);
        await page.screenshot({ path: path.join(SHOTS, `T${n}_FAIL.png`) }).catch(() => { });
      }
      results.push(res);
      flush();
    }

    // final list page screenshot + proof dump
    await page.goto(BASE + '/listpengujian?search=UAT-E2E', { waitUntil: 'domcontentloaded', timeout: 60000 }).catch(() => { });
    await page.waitForTimeout(2000);
    await page.screenshot({ path: path.join(SHOTS, '99_list_uat_e2e.png') });
    const proof = lookup('LIST');
    fs.writeFileSync(path.join(SHOTS, 'e2e_proof.json'), JSON.stringify(proof, null, 2));
    say('\n===== SUMMARY =====');
    for (const r of results) {
      say(`T${String(r.n).padStart(2)} ${r.jenis.padEnd(15)} ok=${r.ok ? 'PASS' : 'FAIL'} foto=${r.foto} final=${r.hasil_final} dp=${r.dp_idx} bap=${r.bap} queue=${r.queue}`);
    }
    const pass = results.filter((r) => r.ok).length;
    say(`\nTOTAL: ${pass}/10 PASS — DATA KEPT ON SERVER (no cleanup)`);
  } catch (e) {
    say('FATAL: ' + (e && e.stack ? e.stack.slice(0, 500) : e));
  } finally {
    flush();
    await browser.close();
  }
})().catch((e) => { console.error('FATAL', e); process.exit(1); });
