const A = 'societe=kyntus', B = 'societe=tesseo';
const PAGES = [['accueil', 'Nora', '/exports/choix'], ['dash_a', 'Nora', '/exports?' + A], ['dash_b', 'Nora', '/exports?' + B], ['admin_home', 'Camille', '/exports/choix'], ['admin_exports', 'Camille', '/exports?' + A], ['suivi', 'Camille', `/suivi?${A}&annee=2026&type=RACC`], ['synthese', 'Camille', `/suivi/synthese?${A}&annee=2026&type=RACC`], ['ptt_synthese', 'Camille', '/ptt/synthese?annee=2026'], ['pen', 'Camille', '/penalites?entreprise=kyntus&mois=2026-11&sheet=audits'], ['pen_annual', 'Camille', '/penalites/suivi-annuel?entreprise=kyntus&annee=2026'], ['users', 'Camille', '/admin/utilisateurs'], ['ptt', 'Camille', '/ptt?mois=2026-11']];
export default {
  // Repérage : une image pleine page de chaque écran
  probe: { dpr: 1.5, vw: 1280, vh: 800, async play(s) {
    for (const [n, u, url] of PAGES) for (const w of n === 'suivi' || n === 'pen' ? [1280, 1680] : [1280]) {
      await s.page.setViewportSize({ width: w, height: 800 });
      await s.page.goto('http://127.0.0.1:8000/__demo/' + u); await s.open(url); await s.skip(1.5);
      const h = await s.page.evaluate(() => document.documentElement.scrollHeight);
      for (let y = 0; y < Math.min(h, 6000); y += 500) { await s.page.evaluate(v => scrollTo(0, v), y); await s.skip(.15); }
      await s.page.evaluate(() => scrollTo(0, 0)); await s.skip(1.2);
      if (h > 7000) await s.shot(`${n}_${w}`, false); else await s.shot(`${n}_${w}`);
      console.log(n, w, h);
    }
  } },
};
