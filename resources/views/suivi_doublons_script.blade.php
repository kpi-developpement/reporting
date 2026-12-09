@if(\Illuminate\Support\Facades\Route::has('suivi.doublons'))
@php
    $doublonsUrl    = route('suivi.doublons');
    $doublonsAccept = \Illuminate\Support\Facades\Route::has('suivi.doublons.accept') ? route('suivi.doublons.accept') : null;
    $doublonsRevoke = \Illuminate\Support\Facades\Route::has('suivi.doublons.revoke') ? route('suivi.doublons.revoke') : null;
    $anneeInt = (int) $annee;
@endphp
<script>
(function () {
    var URL_DUP = @json($doublonsUrl);
    var URL_ACC = @json($doublonsAccept);
    var URL_REV = @json($doublonsRevoke);
    var CAN_EDIT = @json((bool) $canEdit);
    var SOC = @json($societe), TYPE = @json($activeType), ANNEE = @json($anneeInt);
    var TYPE_UP = String(TYPE).toUpperCase();
    var MOIS = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    var form = document.getElementById('suiviForm');
    var B2B = form && form.dataset.b2b === '1';
    var inputs = [].slice.call(document.querySelectorAll('input.f[name*="[ref_facture_"]'));
    var banner = document.getElementById('dupBanner');
    var okBox = document.getElementById('dupOk');
    var tokenEl = document.querySelector('#suiviForm input[name=_token]');
    var token = tokenEl ? tokenEl.value : '';
    var IDX = {};
    var ACC = {};    // code => liste des emplacements acceptés (null = ancienne acceptation : tout accepté)
    var LAST = {};   // dernier regroupement calculé : code => groupe
    var canAct = !!(CAN_EDIT && URL_ACC && URL_REV);

    var FIELD_LABELS = {
        ref_facture_90: 'Réf. facture 90 %',
        ref_facture_delta: B2B ? 'Réf. facture DELTA LIE' : 'Réf. facture delta',
        ref_facture_delta_wsf: 'Réf. facture DELTA WSF'
    };

    var last4 = function (v) {
        var s = String(v ? v : '').trim();
        if (!s) return '';
        var d = s.replace(/\D+/g, '');
        if (d.length >= 4) return d.slice(-4);
        var a = s.replace(/[^A-Za-z0-9]+/g, '').toUpperCase();
        return a.length >= 2 ? a : '';
    };

    var el = function (t, c, x) {
        var n = document.createElement(t);
        if (c) n.className = c;
        if (x !== undefined) n.textContent = x;
        return n;
    };

    function monthOf(inp) { var m = /^rows\[(\d+)\]/.exec(inp.name); return m ? parseInt(m[1], 10) : 0; }
    function colOf(inp) { var m = /\[([^\]]+)\]$/.exec(inp.name); return m ? m[1] : ''; }
    function fieldLabelOf(inp) { var k = colOf(inp); return FIELD_LABELS[k] ? FIELD_LABELS[k] : ''; }
    function hasAcc(code) { return Object.prototype.hasOwnProperty.call(ACC, code); }

    function setAccepted(obj) {
        ACC = {};
        Object.keys(obj ? obj : {}).forEach(function (c) {
            ACC[String(c).toUpperCase()] = obj[c];
        });
    }

    /* Un code est accepté seulement si TOUS ses emplacements actuels étaient déjà acceptés.
       Un nouvel emplacement (3e fois, etc.) => l'alerte revient. */
    function covered(code, keys) {
        if (!hasAcc(code)) return false;
        var ok = ACC[code];
        if (ok === null || ok === undefined) return true;
        return keys.every(function (k) { return ok.indexOf(k) > -1; });
    }

    /* ---------- Appels serveur : accepter / annuler ---------- */
    function call(method, url, payload) {
        return fetch(url, {
            method: method,
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        }).then(function (r) {
            if (!r.ok) throw new Error('Erreur ' + r.status);
            return r.json();
        }).then(function (d) {
            if (d && d.ok) { setAccepted(d.accepted); check(); }
        }).catch(function (err) { window.alert(err.message ? err.message : 'Erreur réseau.'); });
    }

    function accept(code) {
        var g = LAST[code];
        if (!g) return;
        if (!window.confirm('Accepter le doublon *' + code + ' ?\n\nIl ne sera plus signalé tant qu’il reste tel quel. Si une nouvelle référence avec les mêmes 4 derniers chiffres apparaît, l’alerte reviendra.')) return;
        call('POST', URL_ACC, { societe: SOC, code: code, keys: g.keys });
    }

    function revoke(code) {
        if (!window.confirm('Annuler l’acceptation du doublon *' + code + ' ? L’alerte réapparaîtra.')) return;
        call('DELETE', URL_REV, { societe: SOC, code: code });
    }

    /* ---------- Regroupement des doublons par code ---------- */
    function collectGroups(liveCodes) {
        var allCodes = {};
        Object.keys(IDX).forEach(function (c) { allCodes[c.toUpperCase()] = true; });
        Object.keys(liveCodes).forEach(function (c) { allCodes[c] = true; });

        var groups = [];

        Object.keys(allCodes).forEach(function (code) {
            var locs = [];
            var idxList = IDX[code] ? IDX[code] : (IDX[code.toLowerCase()] ? IDX[code.toLowerCase()] : []);

            idxList.forEach(function (l) {
                if (!(String(l.type).toUpperCase() === TYPE_UP && parseInt(l.annee, 10) === ANNEE)) {
                    locs.push({
                        key: String(l.type).toUpperCase() + '|' + l.annee + '|' + l.mois + '|' + l.col,
                        label: l.type + ' · ' + l.moisNom + ' ' + l.annee + ' (' + l.label + ')',
                        url: l.url,
                        el: null,
                        isCurrentPage: false
                    });
                }
            });

            inputs.forEach(function (inp) {
                if (last4(inp.value) === code) {
                    var m = monthOf(inp);
                    locs.push({
                        key: TYPE_UP + '|' + ANNEE + '|' + m + '|' + colOf(inp),
                        label: TYPE + ' · ' + MOIS[m] + ' ' + ANNEE + ' (' + fieldLabelOf(inp) + ')',
                        url: '#',
                        el: inp,
                        isCurrentPage: true
                    });
                }
            });

            if (locs.length < 2) return;

            var otherPageLocs = locs.filter(function (l) { return !l.isCurrentPage; });
            var samePageLocs  = locs.filter(function (l) { return l.isCurrentPage; });
            var targets = (samePageLocs.length === 1 && otherPageLocs.length >= 1) ? otherPageLocs : locs;

            groups.push({
                code: code,
                targets: targets,
                keys: locs.map(function (l) { return l.key; })
            });
        });

        return groups;
    }

    /* ---------- Bandeau rouge : doublons NON acceptés ---------- */
    function renderBanner(groups) {
        if (!banner) return;
        banner.innerHTML = '';

        if (!groups.length) {
            banner.classList.remove('show');
            return;
        }

        banner.appendChild(el('span', '', '⚠ Doublon :'));

        groups.forEach(function (g) {
            var box = el('span', 'dup-grp');

            g.targets.forEach(function (t) {
                var a = el('a', 'dup-chip');
                a.href = t.url ? t.url : '#';
                a.appendChild(el('b', '', '*' + g.code));
                a.appendChild(document.createTextNode(' → ' + t.label + ' ↗'));
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (t.el) {
                        t.el.scrollIntoView({ block: 'center', behavior: 'smooth' });
                        t.el.focus();
                        t.el.select();
                    } else if (t.url) {
                        window.location.href = t.url;
                    }
                });
                box.appendChild(a);
            });

            // Déjà accepté avant, mais une nouvelle occurrence est apparue
            if (hasAcc(g.code)) {
                box.appendChild(el('span', '', '(nouvelle occurrence)'));
            }

            if (canAct) {
                var ok = el('button', 'dup-accept', '✓ Accepter *' + g.code);
                ok.type = 'button';
                ok.title = 'Ce doublon est voulu : ne plus le signaler';
                ok.addEventListener('click', function () { accept(g.code); });
                box.appendChild(ok);
            }

            banner.appendChild(box);
        });

        banner.classList.add('show');
    }

    /* ---------- Ligne verte : doublons acceptés (avec annulation) ---------- */
    function renderOk(groups) {
        if (!okBox) return;
        okBox.innerHTML = '';

        if (!groups.length) {
            okBox.classList.remove('show');
            return;
        }

        okBox.appendChild(el('span', '', '✓ Doublons acceptés :'));

        groups.forEach(function (g) {
            var chip = el('span', 'dup-ok-chip');
            chip.title = g.targets.map(function (t) { return t.label; }).join(' | ');
            chip.appendChild(el('b', '', '*' + g.code));

            if (canAct) {
                var x = el('button', '', '✕');
                x.type = 'button';
                x.title = 'Annuler l’acceptation (l’alerte reviendra)';
                x.addEventListener('click', function () { revoke(g.code); });
                chip.appendChild(x);
            }

            okBox.appendChild(chip);
        });

        okBox.classList.add('show');
    }

    function check() {
        var live = {};
        var liveCodes = {};
        inputs.forEach(function (i) {
            var n = last4(i.value);
            if (n) {
                if (!live[n]) live[n] = [];
                live[n].push(i);
                liveCodes[n] = true;
            }
        });

        var groups = collectGroups(liveCodes);
        var accOk = {};
        LAST = {};
        groups.forEach(function (g) {
            LAST[g.code] = g;
            if (covered(g.code, g.keys)) accOk[g.code] = true;
        });

        var count = 0;
        inputs.forEach(function (i) {
            var n = last4(i.value), msgs = [];
            // un doublon accepté (sans nouvelle occurrence) n'est plus un doublon
            if (n && !accOk[n]) {
                var list = IDX[n] ? IDX[n] : [];
                list.forEach(function (l) {
                    if (!(String(l.type).toUpperCase() === TYPE_UP && parseInt(l.annee, 10) === ANNEE)) {
                        msgs.push(l.type + ' · ' + l.moisNom + ' ' + l.annee + ' (' + l.label + ')');
                    }
                });
                (live[n] ? live[n] : []).forEach(function (o) {
                    if (o !== i) {
                        msgs.push(MOIS[monthOf(o)] + ' (' + fieldLabelOf(o) + ')');
                    }
                });
            }
            var d = msgs.length > 0;
            i.classList.toggle('dup', d);
            i.title = d ? '⚠ Doublon (*' + n + ') : ' + msgs.join(' | ') : '';
            if (d) count++;
        });

        renderBanner(groups.filter(function (g) { return !accOk[g.code]; }));
        renderOk(groups.filter(function (g) { return accOk[g.code]; }));

        return count;
    }

    inputs.forEach(function (i) { i.addEventListener('input', check); });

    if (form) {
        form.addEventListener('submit', function (e) {
            var n = check();
            if (n > 0 && !window.confirm('⚠ ' + n + ' référence(s) de facture ont les mêmes 4 derniers chiffres (cases en rouge).\n\nEnregistrer quand même ?')) {
                e.preventDefault(); e.stopImmediatePropagation();
            }
        }, true);
    }

    fetch(URL_DUP + '?societe=' + encodeURIComponent(SOC), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d && d.ok) {
                IDX = d.index ? d.index : {};
                setAccepted(d.accepted);
                check();
            }
        })
        .catch(function () {});
})();
</script>
@endif