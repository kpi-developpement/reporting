import fs from 'node:fs';
const A = 'societe=kyntus', B = 'societe=tesseo', DATA = process.env.DEMO_DATA;
const PAGES = [['accueil', 'Nora', '/exports/choix'], ['dash_a', 'Nora', '/exports?' + A], ['dash_b', 'Nora', '/exports?' + B], ['admin_home', 'Camille', '/exports/choix'], ['admin_exports', 'Camille', '/exports?' + A], ['suivi', 'Camille', `/suivi?${A}&annee=2026&type=RACC`], ['synthese', 'Camille', `/suivi/synthese?${A}&annee=2026&type=RACC`], ['ptt_synthese', 'Camille', '/ptt/synthese?annee=2026'], ['pen', 'Camille', '/penalites?entreprise=kyntus&mois=2026-11&sheet=audits'], ['pen_annual', 'Camille', '/penalites/suivi-annuel?entreprise=kyntus&annee=2026'], ['users', 'Camille', '/admin/utilisateurs'], ['ptt', 'Camille', '/ptt?mois=2026-11']];
const ymid = (s, sel, off = 0) => s.page.evaluate(([q, o]) => { const r = document.querySelector(q).getBoundingClientRect(); return Math.max(0, scrollY + r.top + r.height / 2 - innerHeight / 2 + o); }, [sel, off]);
const ytop = (s, sel, off = 0) => s.page.evaluate(([q, o]) => Math.max(0, scrollY + document.querySelector(q).getBoundingClientRect().top - o), [sel, off]);
const at = async (s, y) => { await s.page.evaluate(v => scrollTo(0, v), y); };

const SANS_BARRE = '.u-topbar-wrap, .u-topbar-wrap *{visibility:hidden!important}';
export default {
  // Repérage : une image pleine page de chaque écran
  probe: { dpr: 1.5, async play(s) {
    for (const [n, u, url] of PAGES) for (const w of n === 'suivi' || n === 'pen' ? [1280, 1680] : [1280]) {
      await s.page.setViewportSize({ width: w, height: 800 });
      await s.page.goto('http://127.0.0.1:8000/__demo/' + u); await s.open(url); await s.skip(1.5);
      const h = await s.page.evaluate(() => document.documentElement.scrollHeight);
      for (let y = 0; y < Math.min(h, 6000); y += 500) { await at(s, y); await s.skip(.15); }
      await at(s, 0); await s.skip(1.2); await s.shot(`${n}_${w}`, h <= 7000); console.log(n, w, h);
    }
  } },

  // Un fichier Excel entre dans l'app
  import: { as: 'Camille', before: ['avant-import'], async play(s) {
    await s.open('/exports?' + A); await s.skip(1.2);
    const y = await ymid(s, '#import-form', 40); await at(s, y); await s.skip(1.6);
    s.mx = 980; s.my = 640; await s.page.mouse.move(s.mx, s.my); s.start(); await s.rect('card', '.import-card'); await s.rect('picker', '#file-picker'); await s.rect('btn', '.btn-import');
    await s.hold(.35); await s.go(.8, { to: await s.center('.file-btn-part'), arc: 30 }); s.down = 1; s.mark('click'); await s.hold(.08); s.down = 0;
    await s.page.setInputFiles('#export-file', DATA + '/RACC_ALPHA_2026.xlsx'); s.mark('file'); await s.hold(.75);
    await s.go(.7, { to: await s.center('.btn-import'), arc: -24 });
    // l'écran de chargement est celui de l'app ; l'envoi réel part juste après
    await s.page.evaluate(() => document.getElementById('import-form').addEventListener('submit', e => e.preventDefault()));
    await s.click(); s.mark('load'); console.log('clic'); await s.hold(1.6); console.log('envoi');
    const nav = s.page.waitForNavigation({ waitUntil: 'load', timeout: 240000 }); await s.page.evaluate(() => { document.getElementById('import-form').submit(); }); await nav; console.log('importé'); await s.page.evaluate(() => document.fonts.ready); await s.prep(); s.mark('done'); await s.rect('alert', '.alert-bar.success'); await s.rect('sum0', '.summary-card', 0); await s.hold(3.2);
  } },

  // Le tableau de bord s'allume
  dash: { vh: 940, async play(s) {
    await s.open('/exports?' + A); s.start(); await s.hold(1.2);
    for (const [k, q] of [['topbar', '.u-topbar-wrap'], ['band', '.u-band'], ['kpi', '.u-kpi'], ['insight', '.u-bento > :nth-child(2)'], ['pulse', '.u-band__panel'], ['amount', '.u-kpi__amount'], ['donut', '.u-kpi .u-donut']]) await s.rect(k, q);
    await s.hold(2.6); s.mx = 1100; s.my = 620; await s.go(.8, { to: await s.center('.u-pulse__hit', 9), arc: 30 }); s.mark('month'); await s.click(); await s.hold(1.7);
    await s.go(.55, { to: await s.center('.u-pulse__hit', 2), arc: -20 }); s.mark('month'); await s.click(); await s.hold(1.4);
  } },
  // Gros plan ralenti : le compteur du total (120 images/s)
  odo: { dpr: 5, vh: 940, fps: 120, clip: [24, 430, 808, 495], async play(s) { await s.open('/exports?' + A); s.start(); await s.hold(3); } },
  cards: { css: SANS_BARRE, async play(s) {
    await s.open('/exports?' + A); await s.skip(1.5); await at(s, await ymid(s, '.u-total', 0)); s.start(); await s.hold(.2); for (const i of [0, 1, 2]) await s.rect('c' + i, '.u-total', i);
    await s.hold(1.5); s.mx = 200; s.my = 700; await s.go(.6, { to: await s.center('.u-total__face--front .u-total__flip', 0), arc: 20 }); await s.click(); await s.hold(.35);
    await s.go(.45, { to: await s.center('.u-total__face--front .u-total__flip', 1) }); await s.click(); await s.hold(.2); await s.go(.45, { to: await s.center('.u-total__face--front .u-total__flip', 2) }); await s.click(); await s.hold(1.6);
  } },
  chart: { css: SANS_BARRE, async play(s) {
    await s.open('/exports?' + A); await s.skip(1.2); await at(s, await ymid(s, '.u-evolution', 0)); s.start(); await s.hold(.3); await s.rect('card', '.u-evolution'); await s.rect('stage', '.u-evolution__stage'); await s.hold(2.4);
    const b = s.rects.stage; s.mx = b.x + 60; s.my = b.y + b.height + 60; await s.go(.5, { to: [b.x + 110, b.y + b.height * .55] }); s.mark('hover'); await s.go(2.6, { to: [b.x + b.width - 90, b.y + b.height * .42], e: 'soft' });
    await s.go(.6, { to: await s.center('.u-evolution [data-value="bars"]'), arc: 30 }); await s.click(); await s.hold(1.5);
    await s.go(.35, { to: await s.center('.u-evolution [data-value="cumul"]') }); await s.click(); await s.hold(2);
  } },
  quality: { css: SANS_BARRE, async play(s) {
    await s.open('/exports?' + A); await s.skip(1); await at(s, await ymid(s, '[data-u-heatmap]', 0)); s.start(); await s.hold(2); await s.rect('heat', '[data-u-heatmap]');
    for (const [k, i, j] of [['c00', 0, 0], ['c01', 0, 1], ['c10', 1, 0], ['c0z', 0, 11], ['c30', 3, 0]]) await s.rect(k, `[data-u-heat-row]:nth-of-type(${i + 1}) [data-u-heat-cell="${j}"] > *`);
    s.mark('scroll'); await s.go(.8, { scroll: await ymid(s, '.u-quality', 0) }); for (const i of [0, 1, 2]) await s.rect('q' + i, '.u-quality', i); await s.hold(2.2);
  } },
  beta: { vh: 940, async play(s) { await s.open('/exports?' + B); s.start(); await s.hold(4.4); } },
  accueil: { async play(s) {
    await s.open('/exports/choix'); s.start(); s.mx = 900; s.my = 640; await s.hold(2.2); await s.go(.8, { scroll: await ymid(s, '.u-societe-card', 0) }); await s.rect('s0', '.u-societe-card', 0); await s.rect('s1', '.u-societe-card', 1); await s.hold(.5);
    await s.go(.6, { to: await s.center('.u-societe-card__cta', 0), arc: 30 }); s.mark('hover'); await s.hold(.35); s.down = 1; s.mark('click'); await s.hold(.08); s.down = 0; await s.hold(.7);
  } },

  // Chaque facture, étape par étape
  suivi: { as: 'Camille', vw: 1600, vh: 1000, dpr: 3, css: '.note{display:none!important}', async play(s) {
    await s.open(`/suivi?${A}&annee=2026&type=RACC`); await s.page.evaluate(() => { window.confirm = () => true; }); await s.settle(400); await s.skip(1.2); s.start(); await s.rect('dup', '#dupBanner'); await s.rect('etb', '#etBanner'); await s.rect('table', '.card table');
    s.mx = 1300; s.my = 900; await s.hold(1); const row = '[data-row="10"] td.mois'; await s.go(1.2, { scroll: await ymid(s, '[data-row="9"]', 0) }); await s.rect('row10', '[data-row="10"]');
    await s.go(.7, { to: await s.center(row), arc: 40 }); await s.click(); await s.hold(1.3); await s.rect('modal', '.et-box'); s.mark('modal');
    await s.go(.6, { to: await s.center('#etChoix [data-step="2"]'), arc: -20 }); await s.click(); await s.settle(700); s.mark('clos'); await s.hold(1.3);
    await s.go(.4, { to: await s.center('#etClose') }); await s.click(); await s.hold(1.2);
  } },
  search: { as: 'Camille', vw: 1600, vh: 1000, dpr: 3, css: '.note{display:none!important}', async play(s) {
    await s.open(`/suivi?${A}&annee=2026&type=RACC`); await s.settle(400); await s.skip(1); s.start(); s.mx = 1200; s.my = 500; await s.hold(.2); await s.go(.5, { to: await s.center('#openSearch') }); await s.click(); await s.hold(.35); await s.rect('box', '.sx');
    await s.page.focus('#sxInput'); await s.type('4821', 7); await s.hold(.3); await s.settle(900); s.mark('results'); await s.hold(2);
  } },
  // Une recherche dans toute l'année
  ptt: { as: 'Camille', async play(s) {
    await s.open('/ptt/synthese?annee=2026'); await s.skip(1); s.start(); await s.rect('kpis', '.kpis'); await s.rect('search', '#yearSearchCard'); await s.hold(.8); await s.go(.8, { scroll: await ytop(s, '#yearSearchCard', 90) });
    s.mx = 900; s.my = 600; await s.go(.5, { to: await s.center('#yrQ', 0, .3) }); await s.click(); await s.type('TECH-042', 11); await s.go(.35, { to: await s.center('#yrSearchForm button[type=submit]') }); await s.click(); await s.settle(1500); s.mark('results'); await s.rect('res', '#yrResBox'); await s.hold(1.2);
    await s.go(1.6, { scroll: await ytop(s, '#yrResBox', 90) }); await s.hold(1.4);
  } },
  // Les pénalités, traitées par lot
  pen: { as: 'Camille', vw: 1600, vh: 1000, dpr: 2.4, async play(s) {
    await s.open('/penalites?entreprise=kyntus&mois=2026-11&sheet=audits'); await s.page.evaluate(() => { window.confirm = () => true; document.querySelectorAll('[data-col="KYN"] .th-t').forEach(e => { e.textContent = 'TECH'; }); }); await s.skip(1.2); s.start(); await s.rect('kpis', '#kpiTotalCard'); await s.hold(.9);
    await s.go(1, { scroll: await ytop(s, '#bulkBar', 120) }); await s.rect('bulk', '#bulkBar'); s.mx = 1100; s.my = 700;
    for (const i of [2, 3, 4, 5, 6]) { await s.go(i === 2 ? .6 : .2, { to: await s.center('.row-chk', i) }); await s.click(.05); }
    await s.go(.5, { to: await s.center('#bulkStatut') }); s.mark('click'); await s.page.selectOption('#bulkStatut', 'contestable'); await s.hold(.35);
    await s.go(.35, { to: await s.center('#bulkNote', 0, .3) }); await s.click(.05); await s.type('Photo jointe : conforme', 22); await s.go(.4, { to: await s.center('#bulkApplySaveBtn') }); await s.click(); await s.settle(1200); s.mark('saved'); await s.hold(2);
  } },
  annual: { as: 'Camille', vw: 1600, vh: 1000, dpr: 2.4, async play(s) { await s.open('/penalites/suivi-annuel?entreprise=kyntus&annee=2026'); await s.skip(1.5); await s.shot('annual', false); await s.open(`/suivi/synthese?${A}&annee=2026&type=RACC`); await s.skip(2.5); await s.shot('synthese', false); await at(s, 700); await s.skip(1.5); await s.shot('synthese2', false); } },
  // Chacun voit ce qui le concerne
  users: { as: 'Camille', css: 'td .text-muted{display:none!important} table th:last-child, table td:last-child{visibility:hidden}', async play(s) {
    await s.open('/admin/utilisateurs'); await s.skip(1.2); s.start(); await s.rect('table', 'table'); await s.rect('row', 'tbody tr', 1); s.mx = 1000; s.my = 760; await s.page.mouse.move(s.mx, s.my); await s.hold(.3);
    const row = s.page.locator('tbody tr').nth(1), pos = async l => { const b = await l.boundingBox(); return [b.x + b.width / 2, b.y + b.height / 2]; };
    await s.go(.6, { to: await pos(row.locator('input[type=checkbox]').nth(1)), arc: 30 }); await s.click(); await s.hold(.35);
    await s.go(.35, { to: await pos(row.locator('button', { hasText: 'Enregistrer' }).first()) }); s.down = 1; s.mark('click'); await s.page.mouse.down(); await s.hold(.08); s.down = 0;
    const nav = s.page.waitForNavigation({ waitUntil: 'load', timeout: 60000 }); await s.page.mouse.up(); await nav; await s.page.evaluate(() => document.fonts.ready); await s.prep(); s.mark('done'); await s.rect('row2', 'tbody tr', 1); await s.hold(2);
  } },
};
