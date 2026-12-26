#!/usr/bin/env bash
# Prépare une COPIE de l'application pour le tournage : noms fictifs, base SQLite locale, synchro coupée.
set -euo pipefail
SRC="$1"; export DEMO_APP="$2"; export DEMO_DATA="$3"; HERE="$(cd "$(dirname "$0")" && pwd)"
mkdir -p "$DEMO_APP" "$DEMO_DATA"
(cd "$SRC" && tar --exclude=./.git --exclude=./app/vendor --exclude=./node_modules --exclude=./demo-video -cf - .) | tar -xf - -C "$DEMO_APP"
cd "$DEMO_APP"
# 1) Aucun nom réel à l'écran
grep -rlE "Kyntus|KYNTUS|Tisseo|Tesseo|TISSEO|Bytel|Gringotts|gringotts|Tecnow|TECNOW" app routes resources database config | xargs sed -i -E \
 's/PARTNER_PRICES_TISSEO/PARTNER_PRICES_B/g; s/canKyntus/canK__/g; s/canTesseo/canT__/g; s/isKyntus/isK__/g; s/isTesseo/isT__/g; s/tbKyntus/tbK__/g; s/tbTesseo/tbT__/g; s/KYNTUS/ALPHA/g; s/Kyntus/Alpha/g; s/TISSEO/BÊTA/g; s/(Tisseo|Tesseo)/Bêta/g; s/chez Bytel/chez le client/g; s/Chez Bytel/Chez le client/g; s/Bytel/le client/g; s/(Tecnow|TECNOW)/Source A/g; s/(Gringotts|gringotts)/Source B/g'
sed -i "s/strtoupper(\$societe)/(\$societe === 'tesseo' ? 'BÊTA' : 'ALPHA')/" app/Http/Controllers/ExportController.php
# Grille de prix interne : remplacée par des valeurs inventées
sed -i -E 's/AUDIT_PRICE_CRITIQUE = [0-9]+/AUDIT_PRICE_CRITIQUE = 90/; s/(AUDIT_PRICE_MAJEURES = )\[[^]]*\]/\1[3 => 60, 2 => 40, 1 => 20]/; s/(EXPERTISE_UNIT[[:space:]]*= )[0-9]+/\1110/' app/Http/Controllers/PenaliteController.php
python3 - <<'PY'
import re
p='app/Http/Controllers/PenaliteController.php'; s=open(p,encoding='utf8').read()
s=re.sub(r"(PARTNER_PRICES(?:_B)? = )\[.*?\n    \];",r"\1[];",s,flags=re.S); open(p,'w',encoding='utf8').write(s)
PY
# Date du jour figée sur celle du tournage, exemples de montants neutres
sed -i 's/now()/now()->setDate(2026, 12, 23)/g' app/Http/Controllers/SuiviEtapeController.php
sed -i 's/162 302,57/1 234,50/; s/3272156,63/12345,60/; s/TRAITEMENT KYN/EN TRAITEMENT/' resources/views/suivi/index.blade.php
# 2) Courbes dessinées à la densité de la caméra (l'app plafonne à 2)
sed -i -E 's/Math\.min\(window\.devicePixelRatio \|\| 1, 2\)/(window.devicePixelRatio || 1)/' resources/views/exports/index.blade.php resources/views/utilisateur/components/chart/evolution-chart.js
# 3) Environnement isolé
sed -e 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' -e '/^DB_HOST/d;/^DB_PORT/d;/^DB_DATABASE/d;/^DB_USERNAME/d;/^DB_PASSWORD/d' -e 's/^IONOS_SYNC_URL=.*/IONOS_SYNC_URL=/' -e 's/^IONOS_SYNC_SECRET=.*/IONOS_SYNC_SECRET=/' -e 's/^CACHE_STORE=.*/CACHE_STORE=file/' -e 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' -e 's/^QUEUE_CONNECTION=.*/QUEUE_CONNECTION=sync/' -e 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env.example > .env
mkdir -p storage/framework/{cache,sessions,views} storage/logs storage/app bootstrap/cache; : > database/database.sqlite
composer install --no-dev --no-interaction --no-progress --prefer-dist -q
php artisan key:generate -q; php artisan migrate --force -q
npm ci --no-audit --no-fund --silent; npm run build --silent | tail -2
# 4) Ouverture de session sans formulaire ni mot de passe (copie de tournage seulement)
cat >> routes/web.php <<'P'

Route::get('/__demo/{name}', function (string $name) {
    \Illuminate\Support\Facades\Auth::login(\App\Models\User::where('name', $name)->firstOrFail());
    return response('ok');
});
P
# 5) Données inventées, passées par les vrais contrôleurs de l'app
PIP_BREAK_SYSTEM_PACKAGES=1 pip install -q openpyxl
python3 "$HERE/gen_exports.py" >/dev/null & python3 "$HERE/gen_ptt_pen.py" >/dev/null & wait
for s in users exports calc suivi ptt pen; do php "$HERE/seed.php" $s >/dev/null; done
echo "app prête"
