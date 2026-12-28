<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cdefs%3E%3ClinearGradient id='bg' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%232a1648'/%3E%3Cstop offset='55%25' stop-color='%231d0e36'/%3E%3Cstop offset='100%25' stop-color='%23120824'/%3E%3C/linearGradient%3E%3ClinearGradient id='wing' x1='256' y1='102' x2='256' y2='434' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23f792cb'/%3E%3Cstop offset='38%25' stop-color='%23cf5cd1'/%3E%3Cstop offset='74%25' stop-color='%238a3bd6'/%3E%3Cstop offset='100%25' stop-color='%235b21b6'/%3E%3C/linearGradient%3E%3ClinearGradient id='flame' x1='258' y1='72' x2='198' y2='222' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23ffffff'/%3E%3Cstop offset='58%25' stop-color='%23e2e4f4'/%3E%3Cstop offset='100%25' stop-color='%239089b8'/%3E%3C/linearGradient%3E%3ClinearGradient id='body' x1='256' y1='186' x2='256' y2='396' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23ff8ec9'/%3E%3Cstop offset='48%25' stop-color='%23f472b6'/%3E%3Cstop offset='82%25' stop-color='%23b84fd8'/%3E%3Cstop offset='100%25' stop-color='%236d28d9'/%3E%3C/linearGradient%3E%3ClinearGradient id='shine' x1='268' y1='226' x2='262' y2='384' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23ffe2f4' stop-opacity='0.52'/%3E%3Cstop offset='100%25' stop-color='%23ff8ec9' stop-opacity='0'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='512' height='512' rx='116' fill='url(%23bg)'/%3E%3Crect x='4' y='4' width='504' height='504' rx='112' fill='none' stroke='%239d4edd' stroke-opacity='0.28' stroke-width='6'/%3E%3Cpath d='M256 434 C242 406 204 388 158 378 C140 374 128 366 124 356 C142 362 158 360 166 356 C134 348 102 328 84 294 C96 294 114 302 126 302 C92 276 76 244 76 210 C76 196 80 186 84 180 C92 208 106 238 130 262 C110 218 100 156 149 102 C134 156 138 228 190 278 C218 304 238 334 256 364 L256 434 Z' fill='url(%23wing)'/%3E%3Cpath d='M256 434 C270 406 308 388 354 378 C372 374 384 366 388 356 C370 362 354 360 346 356 C378 348 410 328 428 294 C416 294 398 302 386 302 C420 276 436 244 436 210 C436 196 432 186 428 180 C420 208 406 238 382 262 C402 218 412 156 363 102 C378 156 374 228 322 278 C294 304 274 334 256 364 L256 434 Z' fill='url(%23wing)'/%3E%3Cpath d='M258 72 C278 96 286 122 270 144 C254 166 220 176 202 222 C188 196 188 168 208 148 C228 128 258 112 258 72 Z' fill='url(%23flame)'/%3E%3Cpath d='M256 396 C232 362 218 322 224 288 C230 258 238 238 233 222 L220 225 C226 216 232 212 229 208 L220 206 C234 202 245 194 258 190 C276 184 294 185 314 190 C302 197 294 201 290 205 C280 218 276 232 280 252 C286 278 294 300 288 326 C282 352 268 374 256 396 Z' fill='url(%23body)'/%3E%3Cpath d='M256 384 C268 352 276 322 270 290 C264 264 256 244 262 226 C272 246 286 278 282 316 C278 346 266 368 256 384 Z' fill='url(%23shine)'/%3E%3C/svg%3E">
<meta name="theme-color" content="#1d0e36">
<style id="phxShellStyle">
    .phx-shell-bar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 2.5px;
        z-index: 2147483647;
        pointer-events: none;
        opacity: 0;
        background: linear-gradient(90deg, transparent, #a855f7, #f472b6, transparent);
        background-size: 42% 100%;
        background-repeat: no-repeat;
        transition: opacity 0.15s ease;
    }
    .phx-shell-bar.is-loading {
        opacity: 1;
        animation: phxShellLoad 0.9s ease-in-out infinite;
    }
    @keyframes phxShellLoad {
        0%   { background-position: -45% 0; }
        100% { background-position: 145% 0; }
    }
</style>

<script>
(function () {
    if (window.__phxShellInit) return;
    window.__phxShellInit = true;

    /* Ne s'active pas dans le panneau interne ni sur les pages d'auth */
    var inFrame = false;
    try {
        inFrame = (window.self !== window.top && window.name === 'phoenixShellFrame');
    } catch (e) {}
    if (inFrame) return;
    if (/\/(login|register|forgot-password|reset-password)(\/|$)/i.test(window.location.pathname || '')) return;

    var frame = null;
    var bar = null;
    var shellReady = false;
    var fromPopState = false;
    var loadTimer = null;

    function ensureBar() {
        if (bar) return bar;
        bar = document.createElement('div');
        bar.id = 'phxShellBar';
        bar.className = 'phx-shell-bar';
        document.body.appendChild(bar);
        return bar;
    }

    function setLoading(on) {
        if (loadTimer) { clearTimeout(loadTimer); loadTimer = null; }
        ensureBar().classList.toggle('is-loading', !!on);
        if (on) {
            loadTimer = setTimeout(function () {
                if (bar) bar.classList.remove('is-loading');
                fromPopState = false;
            }, 15000);
        }
    }

    function shouldInterceptLink(a, evt, baseUrl) {
        if (!a || evt.defaultPrevented) return false;
        if (evt.button !== 0 || evt.metaKey || evt.ctrlKey || evt.shiftKey || evt.altKey) return false;
        if (a.hasAttribute('download') || a.hasAttribute('data-no-shell')) return false;
        if (a.closest && a.closest('[data-no-shell]')) return false;
        if (a.hasAttribute('data-bs-toggle') || a.hasAttribute('data-toggle')) return false;
        if (a.target && a.target !== '_self') return false;

        var rawHref = a.getAttribute('href');
        if (!rawHref || rawHref.charAt(0) === '#') return false;
        if (/^(mailto:|tel:|javascript:)/i.test(rawHref)) return false;

        var u, cur;
        try {
            cur = new URL(baseUrl, window.location.href);
            u = new URL(a.href, baseUrl);
        } catch (e) {
            return false;
        }
        if (u.protocol !== 'http:' && u.protocol !== 'https:') return false;
        if (u.origin !== window.location.origin) return false;
        if (u.pathname === cur.pathname && u.search === cur.search && u.hash) return false;
        if (/\.(xlsx|xls|xlsm|csv|zip|rar|7z|pdf|png|jpe?g|gif|webp|svg|ico|docx?|pptx?|txt)(\?|$)/i.test(u.pathname)) return false;
        if (/\/(logout|download|telecharg)(\/|\?|$)/i.test(u.pathname)) return false;

        return true;
    }

    function onFrameLoad() {
        if (!frame) return;

        var frameUrl = '';
        var frameDoc = null;
        var fPath = '';
        try {
            frameUrl = frame.contentWindow.location.href;
            frameDoc = frame.contentDocument;
            fPath = frame.contentWindow.location.pathname || '';
        } catch (e) {
            setLoading(false);
            return;
        }
        if (!frameUrl || frameUrl === 'about:blank' || !frameDoc || !frameDoc.body) return;

        setLoading(false);

        /* Sort proprement du shell si la session expire (redirection /login) */
        if (/\/(login|register|forgot-password|reset-password)(\/|$)/i.test(fPath)) {
            window.location.href = frameUrl;
            return;
        }

        frame.style.opacity = '1';
        frame.style.pointerEvents = 'auto';

        if (!shellReady) {
            shellReady = true;
            var children = Array.prototype.slice.call(document.body.children);
            for (var i = 0; i < children.length; i++) {
                var ch = children[i];
                if (ch === frame || ch === bar) continue;
                if (ch.tagName === 'SCRIPT' || ch.tagName === 'STYLE' || ch.tagName === 'LINK') continue;
                ch.parentNode.removeChild(ch);
            }
            ['overflow', 'margin', 'padding', 'height', 'width'].forEach(function (prop) {
                var val = (prop === 'overflow') ? 'hidden' : ((prop === 'margin' || prop === 'padding') ? '0' : '100%');
                document.documentElement.style.setProperty(prop, val, 'important');
                document.body.style.setProperty(prop, val, 'important');
            });
            document.body.style.setProperty('background', 'transparent', 'important');
        }

        if (frameDoc.title) document.title = frameDoc.title;

        if (frameDoc.documentElement && frameDoc.documentElement.dataset.phxBound !== '1') {
            frameDoc.documentElement.dataset.phxBound = '1';

            frameDoc.addEventListener('click', function (e) {
                var t = e.target;
                if (!t || !t.closest) return;
                var a = t.closest('a');
                if (!shouldInterceptLink(a, e, frameUrl)) return;
                e.preventDefault();
                navigate(a.href, false);
            });

            /* Sort du shell lors d'une déconnexion via formulaire */
            frameDoc.addEventListener('submit', function (e) {
                var form = e.target;
                if (form && form.action && /\/logout(\/|\?|$)/i.test(form.action)) {
                    form.target = '_top';
                }
            });
        }

        try {
            if (!fromPopState && frameUrl !== window.location.href) {
                history.pushState({ phxShellUrl: frameUrl }, '', frameUrl);
            }
        } catch (e) {}

        fromPopState = false;

        try { frame.contentWindow.focus(); } catch (e) {}
    }

    function ensureFrame() {
        if (frame) return;
        try {
            history.replaceState({ phxShellUrl: window.location.href }, '', window.location.href);
        } catch (e) {}

        ensureBar();

        frame = document.createElement('iframe');
        frame.id = 'phoenixShellFrame';
        frame.name = 'phoenixShellFrame';
        frame.title = document.title || 'Application';
        frame.style.position = 'fixed';
        frame.style.inset = '0';
        frame.style.width = '100%';
        frame.style.height = '100%';
        frame.style.border = '0';
        frame.style.margin = '0';
        frame.style.padding = '0';
        frame.style.background = 'transparent';
        frame.style.opacity = '0';
        frame.style.pointerEvents = 'none';
        frame.style.zIndex = '2147483000';
        frame.style.transition = 'opacity 0.14s ease';

        frame.addEventListener('load', onFrameLoad);
        document.body.appendChild(frame);
    }

    function navigate(url, isPopState) {
        ensureFrame();
        setLoading(true);
        fromPopState = !!isPopState;

        try {
            frame.contentWindow.location.replace(url);
        } catch (e) {
            frame.src = url;
        }
    }

    /* Intercepte les liens internes sur la page initiale */
    document.addEventListener('click', function (e) {
        var t = e.target;
        if (!t || !t.closest) return;
        var a = t.closest('a');
        if (!shouldInterceptLink(a, e, window.location.href)) return;
        e.preventDefault();
        navigate(a.href, false);
    });

    /* Boutons Précédent / Suivant du navigateur */
    window.addEventListener('popstate', function (e) {
        if (!frame) return;
        var target = (e.state && e.state.phxShellUrl) ? e.state.phxShellUrl : window.location.href;
        navigate(target, true);
    });
})();
</script>