# Journal — notes between AI sessions

## 📌 Permanent notes (decisions, traps, "don't touch X, use Y") — keep it short
-

## Sessions (newest first — keep the last 20, delete older ones)
- 2026-12-03 · Import gros fichiers : limites PHP 2 Go dans `docker/php/uploads.ini` (copié dans l'image ; hors Docker : `composer serve`), validation `max` 2 Go, import dans UNE transaction + paquets de 1000 lignes (2× plus rapide, résultats identiques vérifiés sur 300k lignes). Ne pas toucher aux calculs de `store()`.
  Design utilisateur v2 : fond vivant, curseur, barre de progression, view transitions, hovers (`data-u-fill`, `data-u-border-glow`, `data-u-shine`, `data-u-magnetic`), bande résumé + répartition, orbe sur l'accueil.
- 2026-12-03 · Comptes démo via `database/seeders/DemoUserSeeder.php` (admin@reporting.local / Admin@2026, utilisateur@reporting.local / User@2026), appelé par DatabaseSeeder et par `docker/entrypoint.sh` (désactivable : SEED_DEMO_USERS=false).
  firstOrCreate : ne réécrit jamais un mot de passe changé. Mots de passe en clair dans le code → à changer avant une vraie prod.
- 2026-12-03 · Front utilisateur (non-admin) refait dans `resources/views/utilisateur/` (pages / components / ui, CSS pur, un fichier par élément, tokens dans `ui/theme/tokens.css`, voir son README). Données préparées par `app/Services/Utilisateur/*`; `ExportController@index` délègue aux non-admins, `/exports/choix` → `Utilisateur\AccueilController`. Admin inchangé.
  Tailwind retiré (vite.config / package.json). Docker ajouté : `docker-compose.yaml` (app :2863) + `docker-compose.dev.yaml` (Vite HMR :2864). Les pages utilisateur ont besoin de `npm run build` (ou `npm run dev`) sinon @vite échoue.
