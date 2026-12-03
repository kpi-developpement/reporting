# Journal — notes between AI sessions

## 📌 Permanent notes (decisions, traps, "don't touch X, use Y") — keep it short
-

## Sessions (newest first — keep the last 20, delete older ones)
- 2026-12-03 · Front utilisateur (non-admin) refait dans `resources/views/utilisateur/` (pages / components / ui, CSS pur, un fichier par élément, tokens dans `ui/theme/tokens.css`, voir son README). Données préparées par `app/Services/Utilisateur/*`; `ExportController@index` délègue aux non-admins, `/exports/choix` → `Utilisateur\AccueilController`. Admin inchangé.
  Tailwind retiré (vite.config / package.json). Docker ajouté : `docker-compose.yaml` (app :2863) + `docker-compose.dev.yaml` (Vite HMR :2864). Les pages utilisateur ont besoin de `npm run build` (ou `npm run dev`) sinon @vite échoue.
