(function () {
    if (window.__sinadasModernSelectLoaded) return;
    window.__sinadasModernSelectLoaded = true;

    const styleEl = document.createElement('style');
    styleEl.textContent = `
        .sinadas-select-wrap { position: relative; width: 100%; }
        html body .sinadas-select-wrap > select,
        html body .sinadas-select-wrap > select.form-control {
            display: none !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        .sinadas-select-trigger {
            width: 100%;
            min-height: 42px;
            padding: 0.52rem 2.25rem 0.52rem 0.8rem;
            background: var(--card-bg, #ffffff);
            color: var(--text-primary, #0f172a);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.86rem;
            line-height: 1.4;
            text-align: left;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            word-break: break-word;
        }
        .sinadas-select-trigger:focus,
        .sinadas-select-wrap.is-open .sinadas-select-trigger {
            outline: none;
            border-color: var(--primary-color, #2563eb);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }
        .sinadas-select-trigger.is-placeholder { color: var(--text-secondary, #64748b); }
        .sinadas-select-chevron {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: var(--text-secondary, #64748b);
            transition: transform 0.18s ease;
        }
        .sinadas-select-wrap.is-open .sinadas-select-chevron {
            transform: translateY(-50%) rotate(180deg);
        }
        .sinadas-select-backdrop { display: none; }
        .sinadas-select-menu {
            position: absolute;
            left: 0;
            right: 0;
            top: calc(100% + 5px);
            background: var(--card-bg, #ffffff);
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 11px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
            z-index: 10050;
            display: none;
            overflow: hidden;
        }
        .sinadas-select-wrap.is-open .sinadas-select-menu { display: block; }
        .sinadas-select-wrap.is-open.open-upward .sinadas-select-menu {
            top: auto;
            bottom: calc(100% + 5px);
        }
        .sinadas-select-sheet-head { display: none; }
        .sinadas-select-search-box {
            padding: 0.55rem 0.65rem;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            background: var(--light-bg, #f8fafc);
        }
        .sinadas-select-search-input {
            width: 100%;
            padding: 0.42rem 0.65rem;
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 7px;
            font-size: 0.84rem;
            background: var(--card-bg, #ffffff);
            color: var(--text-primary, #0f172a);
        }
        .sinadas-select-list { max-height: 255px; overflow-y: auto; padding: 0.3rem; }
        .sinadas-select-opt {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.65rem !important;
            padding: 0.56rem 0.72rem;
            border-radius: 7px;
            font-size: 0.85rem;
            line-height: 1.38;
            color: var(--text-primary, #0f172a);
            cursor: pointer;
        }
        .sinadas-select-opt:hover { background: rgba(37, 99, 235, 0.08); }
        .sinadas-select-opt.is-selected {
            background: rgba(37, 99, 235, 0.13);
            color: var(--primary-color, #2563eb);
            font-weight: 700;
        }
        .sinadas-select-opt.is-disabled { opacity: 0.45; cursor: not-allowed; pointer-events: none; }
        .sinadas-select-check { flex-shrink: 0; font-weight: 800; color: var(--primary-color, #2563eb); }
        body.dark-mode .sinadas-select-trigger,
        body.dark-mode .sinadas-select-menu,
        body.dark-mode .sinadas-select-search-input {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }
        body.dark-mode .sinadas-select-search-box { background: #0f172a; border-bottom-color: #334155; }
        @media (max-width: 768px) {
            .sinadas-select-wrap.is-open .sinadas-select-backdrop {
                display: block !important;
                position: fixed !important;
                inset: 0 !important;
                background: rgba(15, 23, 42, 0.55) !important;
                backdrop-filter: blur(2px);
                z-index: 10048 !important;
            }
            .sinadas-select-wrap.is-open .sinadas-select-menu,
            .sinadas-select-wrap.is-open.open-upward .sinadas-select-menu {
                display: block !important;
                position: fixed !important;
                left: 0 !important;
                right: 0 !important;
                top: auto !important;
                bottom: 0 !important;
                border-radius: 18px 18px 0 0 !important;
                border: none !important;
                box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.3) !important;
                z-index: 10050 !important;
            }
            .sinadas-select-sheet-head {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 0.85rem 1rem 0.65rem !important;
                border-bottom: 1px solid var(--border-color, #e2e8f0);
                font-weight: 700;
                font-size: 0.92rem;
            }
            .sinadas-select-sheet-close {
                background: var(--light-bg, #f1f5f9);
                border: none;
                width: 30px;
                height: 30px;
                border-radius: 50%;
                font-size: 1.1rem;
                color: var(--text-secondary);
                cursor: pointer;
            }
            .sinadas-select-list { max-height: 56vh !important; padding: 0.45rem 0.6rem 1.25rem !important; }
            .sinadas-select-opt {
                padding: 0.72rem 0.8rem !important;
                font-size: 0.88rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.15);
            }
        }
    `;
    document.head.appendChild(styleEl);

    function shouldEnhance(sel) {
        if (!sel || sel.tagName !== 'SELECT') return false;
        if (sel.multiple || sel.size > 1) return false;
        if (sel.dataset.sinadasEnhanced === '1' || sel.dataset.noCustomSelect === '1') return false;
        if (sel.hasAttribute('data-asset-select') || sel.id === 'asset_id') return false;
        if (sel.closest('.sinadas-select-wrap') || sel.closest('template')) return false;
        return true;
    }

    function enhance(sel) {
        if (!shouldEnhance(sel)) return;
        sel.dataset.sinadasEnhanced = '1';

        const wrap = document.createElement('div');
        wrap.className = 'sinadas-select-wrap';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'sinadas-select-trigger';

        const labelSpan = document.createElement('span');
        trigger.appendChild(labelSpan);
        trigger.insertAdjacentHTML('beforeend', '<svg class="sinadas-select-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');

        const backdrop = document.createElement('div');
        backdrop.className = 'sinadas-select-backdrop';

        const menu = document.createElement('div');
        menu.className = 'sinadas-select-menu';

        const fieldLabel = sel.getAttribute('aria-label') || sel.closest('.form-group')?.querySelector('label')?.textContent?.replace('*', '').trim() || 'Pilih Opsi';
        const sheetHead = document.createElement('div');
        sheetHead.className = 'sinadas-select-sheet-head';
        sheetHead.innerHTML = '<span>' + fieldLabel + '</span><button type="button" class="sinadas-select-sheet-close">&times;</button>';
        menu.appendChild(sheetHead);

        let searchInput = null;
        if (sel.options.length > 7) {
            const searchBox = document.createElement('div');
            searchBox.className = 'sinadas-select-search-box';
            searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.className = 'sinadas-select-search-input';
            searchInput.placeholder = 'Cari pilihan...';
            searchBox.appendChild(searchInput);
            menu.appendChild(searchBox);
        }

        const listEl = document.createElement('div');
        listEl.className = 'sinadas-select-list';
        menu.appendChild(listEl);

        const optionsData = Array.from(sel.options).map(function (opt) {
            return { value: opt.value, text: opt.textContent.trim(), disabled: opt.disabled, selected: opt.selected };
        });

        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        if (sel.id) hidden.id = sel.id;
        if (sel.name) hidden.name = sel.name;
        if (sel.required) hidden.required = true;
        if (sel.disabled) hidden.disabled = true;
        hidden.value = sel.value;
        hidden.dataset.sinadasEnhanced = '1';

        sel.parentNode.replaceChild(wrap, sel);
        wrap.appendChild(trigger);
        wrap.appendChild(backdrop);
        wrap.appendChild(menu);
        wrap.appendChild(hidden);

        function syncText() {
            const found = optionsData.find(function (o) { return o.value === hidden.value; }) || optionsData[0];
            labelSpan.textContent = found ? found.text : 'Pilih';
            trigger.classList.toggle('is-placeholder', !found || found.value === '');
            trigger.disabled = hidden.disabled;
            trigger.style.opacity = hidden.disabled ? '0.6' : '1';
        }

        function render(qRaw) {
            const q = String(qRaw || '').trim().toLowerCase();
            listEl.innerHTML = '';
            optionsData.forEach(function (opt) {
                if (q && opt.value !== '' && !opt.text.toLowerCase().includes(q)) return;
                const item = document.createElement('div');
                item.className = 'sinadas-select-opt'
                    + (opt.value === hidden.value && opt.value !== '' ? ' is-selected' : '')
                    + (opt.disabled ? ' is-disabled' : '');
                const lbl = document.createElement('span');
                lbl.textContent = opt.text;
                item.appendChild(lbl);
                if (opt.value === hidden.value && opt.value !== '') {
                    const chk = document.createElement('span');
                    chk.className = 'sinadas-select-check';
                    chk.textContent = '✓';
                    item.appendChild(chk);
                }
                item.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (opt.disabled) return;
                    hidden.value = opt.value;
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));
                    syncText();
                    close();
                });
                listEl.appendChild(item);
            });
        }

        function open() {
            if (hidden.disabled) return;
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(function (w) {
                if (w !== wrap) w.classList.remove('is-open', 'open-upward');
            });
            const rect = trigger.getBoundingClientRect();
            wrap.classList.toggle('open-upward', window.innerWidth > 768 && (window.innerHeight - rect.bottom) < 310);
            if (searchInput) searchInput.value = '';
            render('');
            wrap.classList.add('is-open');
            if (searchInput && window.innerWidth > 768) {
                setTimeout(function () { searchInput.focus(); }, 25);
            }
        }

        function close() { wrap.classList.remove('is-open', 'open-upward'); }

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            wrap.classList.contains('is-open') ? close() : open();
        });
        backdrop.addEventListener('click', close);
        sheetHead.querySelector('.sinadas-select-sheet-close').addEventListener('click', close);

        if (searchInput) {
            searchInput.addEventListener('input', function () { render(searchInput.value); });
            searchInput.addEventListener('click', function (e) { e.stopPropagation(); });
        }

        const desc = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');
        Object.defineProperty(hidden, 'value', {
            get: function () { return desc.get.call(this); },
            set: function (v) { desc.set.call(this, v); syncText(); }
        });

        hidden.addEventListener('change', syncText);
        syncText();
    }

    function scan(root) { (root || document).querySelectorAll('select').forEach(enhance); }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.sinadas-select-wrap')) {
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(function (w) { w.classList.remove('is-open', 'open-upward'); });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(function (w) { w.classList.remove('is-open', 'open-upward'); });
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { scan(document); });
    } else {
        scan(document);
    }

    new MutationObserver(function (muts) {
        muts.forEach(function (m) { m.addedNodes.forEach(function (n) { if (n.nodeType === 1) scan(n); }); });
    }).observe(document.documentElement, { childList: true, subtree: true });
})();