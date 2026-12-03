# Journal — notes between AI sessions

## 📌 Permanent notes (decisions, traps, "don't touch X, use Y") — keep it short
- Front utilisateur = 60 fps : n'animer que transform/opacity ; pas de `backdrop-filter` ni de `background-clip:text` sur des éléments animés ou au-dessus du fond animé ; pas d'animation infinie sur box-shadow / background-position / stroke ; boucles rAF qui s'arrêtent au repos.
- Couleurs : tout passe par `resources/views/utilisateur/ui/theme/tokens.css` (palette indigo/violet/cyan, `--u-grad-*` par type). Ne pas coder de couleur en dur ailleurs.

## Sessions (newest first — keep the last 20, delete older ones)
- 2026-12-03 · Design utilisateur v3 : nouvelle palette (tokens), barre de navigation refaite (`components/navigation/` brand, clock, user-menu, onglet glissant, dock mobile), bloc montants `.u-kpi` (compteur à rouleaux `ui/text/odometer` + `ui/animation/odometer.js`, anneau `components/chart/donut`, tendance vs période précédente `ui/text/trend`), cartes totaux colorées recto/verso (brut, écart, taux), cartes qualité claires avec jauge CQ, courbe en calques mis en cache.
  Perf : fond réduit à 3 halos + 1 faisceau (décors fixes peints une fois), plus de flou derrière la navbar. Services : `ExportTypes` (libellé + icône par type), `initialPeriod` dans clientData.
- 2026-12-03 · Import gros fichiers : limites PHP 2 Go dans `docker/php/uploads.ini` (copié dans l'image ; hors Docker : `composer serve`), validation `max` 2 Go, import dans UNE transaction + paquets de 1000 lignes (2× plus rapide, résultats identiques vérifiés sur 300k lignes). Ne pas toucher aux calculs de `store()`.
  Design utilisateur v2 : fond vivant, curseur, barre de progression, view transitions, hovers (`data-u-fill`, `data-u-border-glow`, `data-u-shine`, `data-u-magnetic`), bande résumé + répartition, orbe sur l'accueil.
- 2026-12-03 · Comptes démo via `database/seeders/DemoUserSeeder.php` (admin@reporting.local / Admin@2026, utilisateur@reporting.local / User@2026), appelé par DatabaseSeeder et par `docker/entrypoint.sh` (désactivable : SEED_DEMO_USERS=false).
  firstOrCreate : ne réécrit jamais un mot de passe changé. Mots de passe en clair dans le code → à changer avant une vraie prod.
- 2026-12-03 · Front utilisateur (non-admin) refait dans `resources/views/utilisateur/` (pages / components / ui, CSS pur, un fichier par élément, tokens dans `ui/theme/tokens.css`, voir son README). Données préparées par `app/Services/Utilisateur/*`; `ExportController@index` délègue aux non-admins, `/exports/choix` → `Utilisateur\AccueilController`. Admin inchangé.
  Tailwind retiré (vite.config / package.json). Docker ajouté : `docker-compose.yaml` (app :2863) + `docker-compose.dev.yaml` (Vite HMR :2864). Les pages utilisateur ont besoin de `npm run build` (ou `npm run dev`) sinon @vite échoue.
