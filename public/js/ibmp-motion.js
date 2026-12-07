/* ==========================================================================
   IBMP motion: loaders, feedback and transitions (vanilla JS, no libraries).
   Loaded at the end of <body> by layouts/app and layouts/guest.
   Pairs with public/css/ibmp-motion.css.

   window.IBMP
     .timing(show, hide)          show after 300ms; once shown keep ≥400ms
     .announce(text)              polite screen-reader message
     .button.loading/success/reset(btn)
     .pageLoader.show(label)/hide()
     .toast(text, options)
     .row.ripple/tint/sweep/morphText/fold/restored(tr …)
     .counts.apply(counts)        update [data-count] / [data-badge] with +1/−1
   ========================================================================== */
(function () {
    'use strict';

    var SHOW_AFTER = 300;
    var MIN_VISIBLE = 400;
    var motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

    function reduced() { return motionQuery.matches; }

    function esc(text) {
        var div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    /* ---------- Loader timing ---------- */
    function timing(show, hide) {
        var shownAt = null;
        var finished = false;
        var timer = setTimeout(function () {
            if (finished) return;
            shownAt = Date.now();
            show();
        }, SHOW_AFTER);

        return {
            // Call when the work is done; `after` runs once the loader is gone.
            done: function (after) {
                if (finished) return;
                finished = true;
                clearTimeout(timer);

                if (shownAt === null) {
                    if (after) after();
                    return;
                }

                setTimeout(function () {
                    if (hide) hide();
                    if (after) after();
                }, Math.max(0, MIN_VISIBLE - (Date.now() - shownAt)));
            },
        };
    }

    /* ---------- Live region ---------- */
    var liveRegion = null;

    function announce(text) {
        if (!liveRegion) {
            liveRegion = document.createElement('div');
            liveRegion.className = 'visually-hidden';
            liveRegion.setAttribute('role', 'status');
            liveRegion.setAttribute('aria-live', 'polite');
            document.body.appendChild(liveRegion);
        }
        liveRegion.textContent = '';
        setTimeout(function () { liveRegion.textContent = text; }, 30);
    }

    /* ---------- 1. Button loader ---------- */
    var CHECK_SVG = '<svg class="ibmp-check" viewBox="0 0 16 16" aria-hidden="true" focusable="false">'
        + '<path d="M3.5 8.5l3 3 6-6.5" pathLength="1"/></svg>';

    var button = {
        loading: function (btn) {
            if (!btn || btn.hasAttribute('aria-busy')) return;

            btn._ibmpHtml = btn.innerHTML;
            btn.style.minWidth = btn.getBoundingClientRect().width + 'px'; // never shrink
            btn.disabled = true;
            btn.setAttribute('aria-busy', 'true');

            var text = btn.getAttribute('data-loading') || 'Loading';

            btn._ibmpTiming = timing(function () {
                btn.classList.add('is-loading');
                btn.innerHTML = '<span class="ibmp-dots" aria-hidden="true"><i></i><i></i><i></i></span>'
                    + '<span>' + esc(text) + '</span>';
                announce(text + '…');
            });
        },

        // Success state (AJAX forms): dark button + check + word for ~0.9s, then `after`.
        success: function (btn, after) {
            if (!btn) { if (after) after(); return; }

            var word = btn.getAttribute('data-success');
            var t = btn._ibmpTiming;
            btn._ibmpTiming = null;

            var show = function () {
                if (!word) { if (after) after(); return; }
                btn.classList.remove('is-loading');
                btn.classList.add('is-success');
                btn.innerHTML = CHECK_SVG + '<span>' + esc(word) + '</span>';
                announce(word);
                setTimeout(function () { if (after) after(); }, 900);
            };

            t ? t.done(show) : show();
        },

        reset: function (btn) {
            if (!btn || !btn.hasAttribute('aria-busy')) return;

            var restore = function () {
                if (btn._ibmpHtml != null) btn.innerHTML = btn._ibmpHtml;
                btn.classList.remove('is-loading', 'is-success');
                btn.removeAttribute('aria-busy');
                btn.style.minWidth = '';
                btn.disabled = false;
            };

            var t = btn._ibmpTiming;
            btn._ibmpTiming = null;
            t ? t.done(restore) : restore();
        },
    };

    /* ---------- 2. Full-page loader ---------- */
    var pageLoaderEl = null;
    var pageLoaderTiming = null;

    var pageLoader = {
        show: function (label) {
            if (!pageLoaderEl) {
                pageLoaderEl = document.createElement('div');
                pageLoaderEl.className = 'ibmp-page-loader';
                pageLoaderEl.setAttribute('role', 'status');
                pageLoaderEl.setAttribute('aria-live', 'polite');
                pageLoaderEl.innerHTML =
                    '<div class="ibmp-tab-loader" aria-hidden="true">'
                    + '<div class="ibmp-tab-loader-side"><span class="ibmp-tab-loader-tab"></span><i></i><i></i><i></i><i></i></div>'
                    + '</div><p class="ibmp-page-loader-label"></p>';
                document.body.appendChild(pageLoaderEl);
            }

            pageLoaderEl.querySelector('.ibmp-page-loader-label').textContent = label;
            pageLoaderTiming = timing(function () { pageLoaderEl.classList.add('is-visible'); });
        },

        hide: function () {
            if (pageLoaderTiming) pageLoaderTiming.done();
            pageLoaderTiming = null;
            if (pageLoaderEl) pageLoaderEl.classList.remove('is-visible');
        },
    };

    /* ---------- 3. Toast ---------- */
    var toastStack = null;

    /**
     * toast('Task added', {
     *   duration: 3000,
     *   progress: false,                          // thin line that shrinks over `duration`
     *   action: { text: 'Undo', onClick: fn }     // or { text: 'View', href: '…' }
     *   focusAction: false,                       // move focus to the action button
     *   onClose: fn
     * })
     */
    function toast(text, options) {
        options = options || {};
        var duration = options.duration || 3000;

        if (!toastStack) {
            toastStack = document.createElement('div');
            toastStack.className = 'ibmp-toasts';
            toastStack.setAttribute('role', 'status');
            toastStack.setAttribute('aria-live', 'polite');
            document.body.appendChild(toastStack);
        }

        var el = document.createElement('div');
        el.className = 'ibmp-toast';
        el.innerHTML = '<span class="ibmp-toast-text">' + esc(text) + '</span>';

        var actionEl = null;
        if (options.action) {
            actionEl = document.createElement(options.action.href ? 'a' : 'button');
            actionEl.className = 'ibmp-toast-action';
            actionEl.textContent = options.action.text;
            if (options.action.href) {
                actionEl.href = options.action.href;
            } else {
                actionEl.type = 'button';
            }
            actionEl.addEventListener('click', function (e) {
                if (options.action.onClick) {
                    e.preventDefault();
                    options.action.onClick();
                }
                close();
            });
            el.appendChild(actionEl);
        }

        if (options.progress) {
            var bar = document.createElement('span');
            bar.className = 'ibmp-toast-progress';
            bar.style.animationDuration = duration + 'ms';
            el.appendChild(bar);
        }

        toastStack.appendChild(el);

        // Auto-close; paused while hovered or focused so it can be used calmly.
        var remaining = duration;
        var startedAt = Date.now();
        var timer = setTimeout(close, remaining);
        var closed = false;

        function pause() {
            if (closed || el.classList.contains('is-paused')) return;
            clearTimeout(timer);
            remaining -= Date.now() - startedAt;
            el.classList.add('is-paused');
        }

        function resume() {
            if (closed || !el.classList.contains('is-paused')) return;
            if (el.matches(':hover') || el.contains(document.activeElement)) return;
            el.classList.remove('is-paused');
            startedAt = Date.now();
            timer = setTimeout(close, Math.max(remaining, 600));
        }

        el.addEventListener('mouseenter', pause);
        el.addEventListener('mouseleave', resume);
        el.addEventListener('focusin', pause);
        el.addEventListener('focusout', function () { setTimeout(resume, 0); });

        function close() {
            if (closed) return;
            closed = true;
            clearTimeout(timer);
            var hadFocus = el.contains(document.activeElement);
            var remove = function () {
                el.remove();
                if (options.onClose) options.onClose({ hadFocus: hadFocus });
            };
            if (reduced()) {
                remove();
            } else {
                el.classList.add('is-leaving');
                setTimeout(remove, 200);
            }
        }

        if (actionEl && options.focusAction) actionEl.focus();

        return { el: el, close: close };
    }

    /* ---------- 4. Row effects ---------- */
    // Absolutely positioned layer over a table row, inside its scroll wrapper.
    function rowLayer(tr) {
        var host = tr.closest('.table-responsive') || tr.closest('table').parentElement;
        host.classList.add('ibmp-fx-host');

        var hostRect = host.getBoundingClientRect();
        var rect = tr.getBoundingClientRect();
        var layer = document.createElement('div');
        layer.className = 'ibmp-row-fx';
        layer.style.left = (rect.left - hostRect.left + host.scrollLeft) + 'px';
        layer.style.top = (rect.top - hostRect.top + host.scrollTop) + 'px';
        layer.style.width = rect.width + 'px';
        layer.style.height = rect.height + 'px';
        host.appendChild(layer);

        return { layer: layer, width: rect.width, height: rect.height };
    }

    function replayClass(el, name, ms) {
        el.classList.remove(name);
        void el.offsetWidth; // restart the animation
        el.classList.add(name);
        setTimeout(function () { el.classList.remove(name); }, ms);
    }

    var row = {
        // Add: ripple across the row + tint fading to white.
        ripple: function (tr) {
            replayClass(tr, 'ibmp-row-new', 1700);
            if (reduced()) return;

            var fx = rowLayer(tr);
            var dot = document.createElement('span');
            dot.className = 'ibmp-ripple';
            dot.style.setProperty('--d', fx.height + 'px');
            dot.style.setProperty('--s', (fx.width * 2.2 / fx.height).toFixed(2));
            fx.layer.appendChild(dot);
            setTimeout(function () { fx.layer.remove(); }, 950);
        },

        // Edit: soft seafoam sweep left → right.
        sweep: function (tr) {
            if (reduced()) return;
            var fx = rowLayer(tr);
            var sweep = document.createElement('span');
            sweep.className = 'ibmp-sweep';
            fx.layer.appendChild(sweep);
            setTimeout(function () { fx.layer.remove(); }, 950);
        },

        // Edit: old text slides up and out, new text slides in from below.
        morphText: function (el, oldText) {
            var newText = el.textContent;
            if (reduced() || oldText === newText) return;

            el.innerHTML = '<span class="ibmp-morph">'
                + '<span class="ibmp-morph-old" aria-hidden="true">' + esc(oldText) + '</span>'
                + '<span class="ibmp-morph-new">' + esc(newText) + '</span></span>';

            setTimeout(function () {
                if (el.querySelector('.ibmp-morph')) el.textContent = newText;
            }, 450);
        },

        // Delete: the row folds away like paper, then `done`.
        fold: function (tr, done) {
            if (reduced()) { done(); return; }

            Array.prototype.forEach.call(tr.cells, function (td) {
                var wrap = document.createElement('div');
                wrap.className = 'ibmp-fold';
                while (td.firstChild) wrap.appendChild(td.firstChild);
                td.appendChild(wrap);
                wrap.style.height = wrap.offsetHeight + 'px';
            });

            void tr.offsetWidth;
            tr.classList.add('is-folding');
            setTimeout(done, 520);
        },

        // Undo: row slides back in with the tint.
        restored: function (tr) {
            replayClass(tr, 'ibmp-row-restored', 1700);
        },
    };

    /* ---------- 5. Counters and badge ---------- */
    function showDelta(el, diff) {
        if (reduced() || !diff) return;
        el.classList.add('ibmp-count-host');
        var delta = document.createElement('span');
        delta.className = 'ibmp-delta';
        delta.setAttribute('aria-hidden', 'true');
        delta.textContent = (diff > 0 ? '+' : '−') + Math.abs(diff);
        el.appendChild(delta);
        setTimeout(function () { delta.remove(); }, 1150);
    }

    var counts = {
        apply: function (values) {
            if (!values) return;

            Object.keys(values).forEach(function (key) {
                var next = Number(values[key]) || 0;

                // Page counters, e.g. <span data-count="pending">9</span>
                document.querySelectorAll('[data-count="' + key + '"]').forEach(function (el) {
                    var textNode = el.querySelector('[data-count-value]') || el;
                    var current = parseInt(textNode.textContent, 10) || 0;
                    if (current === next) return;
                    textNode.textContent = next;
                    showDelta(el, next - current);
                });

                // Sidebar badges, e.g. <span data-badge="open_tasks"><span data-badge-value>5</span>…</span>
                document.querySelectorAll('[data-badge="' + key + '"]').forEach(function (el) {
                    var valueEl = el.querySelector('[data-badge-value]');
                    var current = parseInt(valueEl.textContent, 10) || 0;
                    if (current === next) return;
                    valueEl.textContent = next;
                    el.hidden = next <= 0;
                    if (next > 0 && !reduced()) replayClass(el, 'is-bump', 520);
                });
            });
        },
    };

    /* ---------- Normal (non-AJAX) form posts ---------- */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (e.defaultPrevented || form.hasAttribute('data-ajax-form')) return;

        // The clicked submit button decides; with no submitter (e.g. form.requestSubmit()) use the opted-in one.
        var btn = e.submitter
            ? (e.submitter.hasAttribute('data-loading') ? e.submitter : null)
            : form.querySelector('[data-loading]');
        if (btn) button.loading(btn);

        var label = form.getAttribute('data-page-loader');
        if (label) pageLoader.show(label);
    });

    // Back/forward cache: never leave a busy button or the overlay behind.
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('.btn[aria-busy="true"]').forEach(function (btn) { button.reset(btn); });
        pageLoader.hide();
    });

    /* ---------- 6. Dashboard entrance: count-up ---------- */
    function countUp() {
        if (!document.documentElement.classList.contains('ibmp-enter') || reduced()) return;

        document.querySelectorAll('[data-dash-enter] [data-countup]').forEach(function (el) {
            var target = el.querySelector('[data-count-value]') || el;
            var finalText = target.textContent.trim();
            var match = finalText.match(/^(\d+)(.*)$/);
            if (!match || +match[1] === 0) return;

            var end = +match[1];
            var suffix = match[2];
            var start = performance.now();

            target.textContent = '0' + suffix;
            requestAnimationFrame(function step(now) {
                var p = Math.min(1, (now - start) / 700);
                var eased = 1 - Math.pow(1 - p, 3); // ease-out
                target.textContent = Math.round(end * eased) + suffix;
                if (p < 1) requestAnimationFrame(step);
            });
        });
    }

    /* ---------- 7. Sidebar tab slide between pages (same section only) ---------- */
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        var link = e.target.closest('.sidebar a.sidebar-link');
        var html = document.documentElement;
        var active = document.querySelector('.sidebar .sidebar-link.active');
        var same = !!(link && active && link !== active
            && link.getAttribute('data-nav-section') === active.getAttribute('data-nav-section')
            && (link.getAttribute('data-nav-group') || '') === (active.getAttribute('data-nav-group') || ''));

        if (!link) return;

        try {
            if (same) sessionStorage.setItem('ibmp.navSlide', '1');
            else sessionStorage.removeItem('ibmp.navSlide');
        } catch (err) { /* storage unavailable: just no slide */ }

        // Names the old tab for the transition (CSS: html[data-nav-slide] …).
        if (same) html.setAttribute('data-nav-slide', '');
        else html.removeAttribute('data-nav-slide');
    });

    countUp();

    window.IBMP = {
        timing: timing,
        announce: announce,
        reducedMotion: reduced,
        button: button,
        pageLoader: pageLoader,
        toast: toast,
        row: row,
        counts: counts,
    };
})();
