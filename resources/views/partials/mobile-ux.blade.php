<button type="button" id="sinadasBackToTop" class="sinadas-btt" aria-label="Kembali ke atas" title="Kembali ke atas">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>
</button>

@if (request()->routeIs('borrowings.index', 'maintenances.index', 'requests.index', 'users.index', 'activity-logs.index'))
    <div id="sinadasGlobalEtBtn" class="sinadas-et-btn snap-right" role="button" tabindex="0" aria-label="EasyTouch Menu Cepat" title="Menu Cepat (Bisa Digeser)">
        <img src="{{ asset('assets/logo-stti.png') }}" alt="">
    </div>
    <div id="sinadasGlobalEtMenu" class="sinadas-et-menu" role="menu"></div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Contextual Back-to-Top (hanya aktif jika halaman belum memiliki tombol 'Ke Atas' / 'Kembali ke Atas' bawaan)
    const nativeTopBtns = [...document.querySelectorAll('button, a')].filter(
        el => el.id !== 'sinadasBackToTop' && /^(kembali\s+ke\s+atas|ke\s+atas)$/i.test((el.textContent || '').trim())
    );
    const hasNativeTopBtn = nativeTopBtns.length > 0;
    // Jika halaman punya lebih dari 1 tombol bawaan (misal 'Kembali ke Atas' + 'Ke Atas' di /activity-logs), sisakan 1 saja
    if (nativeTopBtns.length > 1) {
        nativeTopBtns.slice(1).forEach(el => { el.style.display = 'none'; });
    }

    const btt = document.getElementById('sinadasBackToTop');
    if (btt) {
        if (hasNativeTopBtn) {
            btt.style.display = 'none';
        } else {
            const toggleBtt = () => btt.classList.toggle('is-visible', window.scrollY > 320);
            toggleBtt();
            window.addEventListener('scroll', toggleBtt, { passive: true });
            btt.addEventListener('click', () => {
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
            });
        }
    }

    // 2. EasyTouch Global (Draggable + Snap Left/Right + Auto-Fade 3 detik seperti di assets-inv)
    const etBtn = document.getElementById('sinadasGlobalEtBtn');
    const etMenu = document.getElementById('sinadasGlobalEtMenu');
    if (etBtn && etMenu) {
        const addEtItem = (icon, label, fn) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sinadas-et-item';
            btn.innerHTML = `<span class="et-label">${label}</span><span class="et-ico" aria-hidden="true">${icon}</span>`;
            btn.addEventListener('click', () => {
                etMenu.classList.remove('active');
                fn();
            });
            etMenu.appendChild(btn);
        };

                // Aksi Global: Buka Diagram & Panduan Alur Sistem
        if (!window.location.pathname.startsWith('/flowchart')) {
            const flowSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="6" height="6" rx="1"></rect><rect x="15" y="3" width="6" height="6" rx="1"></rect><rect x="9" y="15" width="6" height="6" rx="1"></rect><path d="M6 9v3a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V9"></path><path d="M12 13v2"></path></svg>';
            addEtItem(flowSvg, 'Diagram Alur', () => {
                window.location.href = '/flowchart';
            });
        }

        // Aksi Cepat: Cari & Filter Data (otomatis mendeteksi bilah pencarian atau drawer filter mobile)
        const searchTarget = document.querySelector('input[name="q"], input[type="search"], .req-trace-input, .brw-search-input, input[placeholder*="Cari" i], input[placeholder*="Lacak" i]');
        const mobileFilterTrigger = document.querySelector('.sinadas-mob-filter-toggle, [data-filter-drawer-toggle]');
        if (searchTarget || mobileFilterTrigger) {
            const searchSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>';
            addEtItem(searchSvg, 'Cari & Filter', () => {
                if (window.innerWidth <= 768 && mobileFilterTrigger && (!searchTarget || searchTarget.offsetParent === null)) {
                    mobileFilterTrigger.click();
                    setTimeout(() => {
                        const drawerInput = document.querySelector('.sinadas-mob-filter-body input[type="text"], .sinadas-mob-filter-body input[type="search"]');
                        if (drawerInput) drawerInput.focus();
                    }, 120);
                    return;
                }
                if (searchTarget) {
                    searchTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    setTimeout(() => {
                        searchTarget.focus();
                        if (typeof searchTarget.select === 'function' && searchTarget.value) {
                            searchTarget.select();
                        }
                    }, 260);
                }
            });
        }

        // Deteksi tombol aksi yang benar-benar ada di halaman (kecuali tombol Cari/Reset)
        const createEl = [...document.querySelectorAll('.data-table-container .table-header a.btn-primary, .data-table-container .table-header button.btn-primary')]
            .find(el => /tambah|buat|ajukan|\+/i.test(el.textContent || '') && !/cari|filter|reset/i.test(el.textContent || ''));
        if (createEl) {
            addEtItem('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>', createEl.textContent.trim().replace(/^\+\s*/, ''), () => {
                if (createEl.tagName === 'A' && createEl.href) window.location.assign(createEl.href);
                else createEl.click();
            });
        }

        const exportEl = [...document.querySelectorAll('.data-table-container .table-header a[href]')]
            .find(el => /export|pdf|excel|cetak/i.test(`${el.textContent} ${el.href}`));
        if (exportEl) {
            addEtItem('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>', exportEl.textContent.trim() || 'Ekspor / Cetak', () => window.location.assign(exportEl.href));
        }


        let isDragging = false, hasDragged = false, startX = 0, startY = 0, initLeft = 0, initTop = 0;
        let fadeTimer = setTimeout(() => etBtn.classList.add('faded'), 3000);
        const resetFade = () => {
            etBtn.classList.remove('faded');
            clearTimeout(fadeTimer);
            fadeTimer = setTimeout(() => {
                if (!etMenu.classList.contains('active')) etBtn.classList.add('faded');
            }, 3000);
        };

        etBtn.addEventListener('pointerdown', (e) => {
            isDragging = true;
            hasDragged = false;
            resetFade();
            etBtn.style.cursor = 'grabbing';
            const rect = etBtn.getBoundingClientRect();
            startX = e.clientX;
            startY = e.clientY;
            initLeft = rect.left;
            initTop = rect.top;
            etBtn.classList.remove('snap-left', 'snap-right');
            etBtn.style.right = 'auto';
            etBtn.style.bottom = 'auto';
            etBtn.style.left = `${initLeft}px`;
            etBtn.style.top = `${initTop}px`;
            etBtn.setPointerCapture(e.pointerId);
        });

        etBtn.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            if (Math.abs(dx) > 5 || Math.abs(dy) > 5) hasDragged = true;
            if (!hasDragged) return;
            const newLeft = Math.max(0, Math.min(initLeft + dx, window.innerWidth - etBtn.offsetWidth));
            const newTop = Math.max(0, Math.min(initTop + dy, window.innerHeight - etBtn.offsetHeight));
            etBtn.style.left = `${newLeft}px`;
            etBtn.style.top = `${newTop}px`;
        });

        etBtn.addEventListener('pointerup', (e) => {
            if (!isDragging) return;
            isDragging = false;
            etBtn.style.cursor = 'grab';
            try { etBtn.releasePointerCapture(e.pointerId); } catch (_) {}
            if (!hasDragged) {
                etMenu.classList.toggle('active');
                resetFade();
                return;
            }
            const center = etBtn.getBoundingClientRect().left + (etBtn.offsetWidth / 2);
            if (center < window.innerWidth / 2) {
                etBtn.style.left = '20px';
                etBtn.style.right = 'auto';
                etBtn.classList.add('snap-left');
                etMenu.classList.add('snap-left');
            } else {
                etBtn.style.left = 'auto';
                etBtn.style.right = '20px';
                etBtn.classList.add('snap-right');
                etMenu.classList.remove('snap-left');
            }
            resetFade();
        });

        document.addEventListener('click', (e) => {
            if (etMenu.classList.contains('active') && !etMenu.contains(e.target) && !etBtn.contains(e.target)) {
                etMenu.classList.remove('active');
                resetFade();
            }
        });
    }

    // 3. Mobile-Only (< 769px): Compact Sticky Search + Bottom Sheet Filter Drawer (tanpa menyentuh DOM Desktop)
    const isListPage = ['/assets-inv', '/qrcodes', '/borrowings', '/maintenances', '/requests', '/users', '/activity-logs'].includes(window.location.pathname);
    if (window.innerWidth <= 768 && isListPage) {
        const container = document.querySelector('.data-table-container');
        if (container) {
            const searchInput = [...container.querySelectorAll('input[name="q"], input[type="search"], input[type="text"]:not(.sinadas-select-search-input)')]
                .find(el => /cari|search/i.test(`${el.placeholder} ${el.name} ${el.id}`));
            const filterControls = [...container.querySelectorAll('select, input[type="date"]')]
                .filter(el => !el.closest('table, .modal, nav'));

            if (searchInput || filterControls.length > 0) {
                const bar = document.createElement('div');
                bar.className = 'sinadas-m-bar';

                const searchWrap = document.createElement('div');
                searchWrap.className = 'sinadas-m-search-wrap';
                const origParent = searchInput ? searchInput.parentElement : null;
                if (searchInput) {
                    searchWrap.appendChild(searchInput);
                    if (origParent && origParent.classList.contains('search-box')) origParent.style.setProperty('display', 'none', 'important');
                    else if (origParent && origParent.children.length === 0) origParent.style.display = 'none';
                } else {
                    searchWrap.innerHTML = '<span style="font-size:0.875rem;font-weight:600;color:var(--text-primary,#0f172a);padding-left:4px;">Filter &amp; Saring Data</span>';
                }
                bar.appendChild(searchWrap);

                if (filterControls.length > 0) {
                    const activeCount = filterControls.filter(c => c.value && !['per_page', 'view', 'module'].includes(c.name)).length;
                    const filterBtn = document.createElement('button');
                    filterBtn.type = 'button';
                    filterBtn.className = 'sinadas-m-filter-btn';
                    filterBtn.innerHTML = `<span>Filter</span>${activeCount > 0 ? `<span class="sinadas-m-badge">${activeCount}</span>` : ''}`;
                    bar.appendChild(filterBtn);

                    const backdrop = document.createElement('div');
                    backdrop.className = 'sinadas-m-backdrop';
                    const sheet = document.createElement('div');
                    sheet.className = 'sinadas-m-sheet';
                    sheet.innerHTML = `<div class="sinadas-m-sheet-head"><strong>Filter Data</strong><button type="button" class="btn btn-secondary sinadas-m-close" style="min-height:36px;padding:0 12px;">Tutup</button></div>`;

                    const body = document.createElement('div');
                    body.className = 'sinadas-m-sheet-body';
                    const form = filterControls[0].closest('form[method="GET"]');
                    if (form) {
                        form.style.display = 'none';
                    }
                    filterControls.forEach(ctrl => {
                        if (ctrl.getAttribute('onchange')) ctrl.dataset.origOnchange = ctrl.getAttribute('onchange');
                        ctrl.removeAttribute('onchange');
                        if (ctrl.tagName === 'SELECT') {
                            const customWrap = ctrl.closest('.sinadas-select-wrap');
                            if (customWrap) customWrap.style.setProperty('display', 'none', 'important');
                            ctrl.hidden = true;
                            ctrl.style.setProperty('display', 'none', 'important');
                            body.appendChild(ctrl);

                            const wrapper = document.createElement('div');
                            const firstOpt = ctrl.options[0]?.text || 'Pilih Filter';
                            wrapper.innerHTML = `<span class="sinadas-m-custom-label">${firstOpt}</span>`;
                            const box = document.createElement('div');
                            box.className = 'sinadas-m-custom-select';
                            const list = document.createElement('div');
                            list.className = 'sinadas-m-custom-options';

                            [...ctrl.options].forEach(opt => {
                                const item = document.createElement('button');
                                item.type = 'button';
                                item.className = 'sinadas-m-opt' + (opt.value === ctrl.value ? ' is-selected' : '');
                                item.innerHTML = `<span>${opt.text}</span>${opt.value === ctrl.value ? '<span>✓</span>' : ''}`;
                                item.addEventListener('click', () => {
                                    ctrl.value = opt.value;
                                    list.querySelectorAll('.sinadas-m-opt').forEach(b => {
                                        b.classList.remove('is-selected');
                                        if (b.children.length > 1) b.lastElementChild.remove();
                                    });
                                    item.classList.add('is-selected');
                                    item.insertAdjacentHTML('beforeend', '<span>✓</span>');
                                });
                                list.appendChild(item);
                            });

                            box.appendChild(list);
                            wrapper.appendChild(box);
                            body.appendChild(wrapper);
                        } else {
                            body.appendChild(ctrl);
                        }
                    });

                    const foot = document.createElement('div');
                    foot.className = 'sinadas-m-sheet-foot';
                    foot.innerHTML = `<button type="button" class="btn btn-secondary sinadas-m-reset">Reset</button><button type="button" class="btn btn-primary sinadas-m-apply">Terapkan</button>`;

                    sheet.append(body, foot);
                    document.body.append(backdrop, sheet);

                    const openSheet = () => { backdrop.classList.add('open'); sheet.classList.add('open'); };
                    const closeSheet = () => { backdrop.classList.remove('open'); sheet.classList.remove('open'); };

                    filterBtn.addEventListener('click', openSheet);
                    backdrop.addEventListener('click', closeSheet);
                    sheet.querySelector('.sinadas-m-close').addEventListener('click', closeSheet);

                    sheet.querySelector('.sinadas-m-apply').addEventListener('click', () => {
                        closeSheet();
                        const url = new URL(window.location.href);
                        url.searchParams.delete('page');

                        // Pertahankan parameter tersembunyi di dalam form (seperti module, view, dll.)
                        if (form) {
                            form.querySelectorAll('input[type="hidden"]').forEach(h => {
                                if (h.name && h.name !== '_token') {
                                    if (h.value) url.searchParams.set(h.name, h.value);
                                    else url.searchParams.delete(h.name);
                                }
                            });
                        }

                        // Baca seluruh nilai filter terpilih dari Bottom Sheet
                        filterControls.forEach(c => {
                            let key = c.name;
                            if (!key) {
                                if (c.id === 'filterUnit') key = 'unit_id';
                                else if (c.id === 'filterStatus') key = 'status';
                                else if (c.id === 'filterType') key = 'type';
                                else {
                                    const oc = c.dataset.origOnchange || c.getAttribute('onchange') || '';
                                    if (oc.includes('unit_id')) key = 'unit_id';
                                    else if (oc.includes('per_page')) key = 'per_page';
                                    else if (oc.includes('status')) key = 'status';
                                }
                            }
                            if (key) {
                                if (c.value !== '') url.searchParams.set(key, c.value);
                                else url.searchParams.delete(key);
                            }
                        });

                        // Baca kotak pencarian jika ada
                        if (searchInput) {
                            const sKey = searchInput.name || 'search';
                            if (searchInput.value.trim() !== '') url.searchParams.set(sKey, searchInput.value.trim());
                            else url.searchParams.delete(sKey);
                        }

                        window.location.assign(url.toString());
                    });

                    sheet.querySelector('.sinadas-m-reset').addEventListener('click', () => {
                        filterControls.forEach(c => { if (!['view', 'module'].includes(c.name)) c.value = ''; });
                        if (searchInput) searchInput.value = '';
                        sheet.querySelector('.sinadas-m-apply').click();
                    });
                }

                if (searchInput) {
                    searchInput.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            const applyBtn = document.querySelector('.sinadas-m-apply');
                            if (applyBtn) {
                                applyBtn.click();
                            } else {
                                const url = new URL(window.location.href);
                                if (searchInput.value) url.searchParams.set(searchInput.name || 'search', searchInput.value);
                                else url.searchParams.delete(searchInput.name || 'search');
                                window.location.assign(url.toString());
                            }
                        }
                    });
                }
                container.prepend(bar);
            }
        }
    }
    

    

    

    // Sisipkan teks judul penuh & tombol tutup (X tipis) ke .sidebar-header
    const sbHeader = document.querySelector('#sidebar .sidebar-header');
    const sbLogo = sbHeader?.querySelector('.logo');
    if (sbHeader && !document.getElementById('sinadasInjectedCloseBtn')) {
        const closeBtn = document.createElement('button');
        closeBtn.id = 'sinadasInjectedCloseBtn';
        closeBtn.type = 'button';
        closeBtn.className = 'sinadas-sidebar-close-btn';
        closeBtn.setAttribute('aria-label', 'Tutup menu navigasi');
        closeBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

        const doCloseMobileSidebar = () => {
            const sb = document.getElementById('sidebar');
            const ov = document.getElementById('overlay');
            if (typeof window.closeMobileSidebar === 'function') {
                window.closeMobileSidebar();
            }
            if (sb) {
                sb.classList.remove('active', 'open', 'show', 'mobile-open');
                sb.classList.add('collapsed');
            }
            if (ov) {
                ov.classList.remove('active');
                ov.style.removeProperty('display');
            }
        };

        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            doCloseMobileSidebar();
        });

        document.getElementById('overlay')?.addEventListener('click', doCloseMobileSidebar);
        sbHeader.appendChild(closeBtn);
    }

    // Engine Sticky Table Header: terkunci tepat di bawah navbar + bilah filter & tersinkron horizontal
    const initStickyTableHeaders = () => {
        const wrappers = [...document.querySelectorAll('.data-table-container .table-wrapper')]
            .filter(w => w.querySelector('table.data-table thead th') && !w.closest('.req-action-panel'));

        wrappers.forEach((wrapper) => {
            const table = wrapper.querySelector('table.data-table');
            const origThead = table?.querySelector('thead');
            if (!origThead) return;

            const cloneBar = document.createElement('div');
            cloneBar.className = 'sinadas-sticky-thead-clone';
            const cloneTable = document.createElement('table');
            cloneTable.className = 'data-table';
            const cloneThead = origThead.cloneNode(true);
            cloneTable.appendChild(cloneThead);
            cloneBar.appendChild(cloneTable);
            document.body.appendChild(cloneBar);

            const syncStickyBar = () => {
                if (window.matchMedia('print').matches) {
                    cloneBar.classList.remove('is-visible');
                    return;
                }
                const navbar = document.querySelector('.navbar');
                const container = wrapper.closest('.data-table-container');
                const stickyHeader = container?.querySelector('.table-header');

                let topOffset = navbar ? navbar.getBoundingClientRect().bottom : 64;
                if (stickyHeader) {
                    const shStyle = window.getComputedStyle(stickyHeader);
                    const shRect = stickyHeader.getBoundingClientRect();
                    if ((shStyle.position === 'sticky' || shStyle.position === 'fixed') && shRect.bottom > topOffset) {
                        topOffset = shRect.bottom;
                    }
                }
                const stickyFilterForm = container?.querySelector('.sinadas-sticky-filter-bar');
                if (stickyFilterForm) {
                    const sfStyle = window.getComputedStyle(stickyFilterForm);
                    const sfRect = stickyFilterForm.getBoundingClientRect();
                    if ((sfStyle.position === 'sticky' || sfStyle.position === 'fixed') && sfRect.bottom > topOffset) {
                        topOffset = sfRect.bottom;
                    }
                }

                const theadRect = origThead.getBoundingClientRect();
                const tableRect = table.getBoundingClientRect();
                const wrapRect = wrapper.getBoundingClientRect();

                const shouldShow = theadRect.top < topOffset && tableRect.bottom > (topOffset + theadRect.height + 24) && wrapRect.width > 0;
                if (!shouldShow) {
                    cloneBar.classList.remove('is-visible');
                    return;
                }

                cloneBar.style.top = `${Math.round(topOffset)}px`;
                cloneBar.style.left = `${Math.round(wrapRect.left)}px`;
                cloneBar.style.width = `${Math.round(wrapRect.width)}px`;

                const origThs = origThead.querySelectorAll('th');
                const cloneThs = cloneThead.querySelectorAll('th');
                cloneTable.style.width = `${table.offsetWidth}px`;
                origThs.forEach((th, idx) => {
                    if (cloneThs[idx]) {
                        const w = th.getBoundingClientRect().width;
                        cloneThs[idx].style.width = `${w}px`;
                        cloneThs[idx].style.minWidth = `${w}px`;
                        cloneThs[idx].style.maxWidth = `${w}px`;
                    }
                });

                cloneBar.scrollLeft = wrapper.scrollLeft;
                cloneBar.classList.add('is-visible');
            };

            window.addEventListener('scroll', syncStickyBar, { passive: true });
            window.addEventListener('resize', syncStickyBar);
            wrapper.addEventListener('scroll', () => {
                cloneBar.scrollLeft = wrapper.scrollLeft;
            }, { passive: true });
        });
    };
    initStickyTableHeaders();

    document.documentElement.classList.add('sinadas-m-filter-ready');
    let lastIsMobile = window.innerWidth <= 768;
    window.addEventListener('resize', () => {
        const nowMobile = window.innerWidth <= 768;
        if (nowMobile !== lastIsMobile) {
            lastIsMobile = nowMobile;
            window.location.reload();
        }
    });
});
</script>
<script>
(function () {
    function syncEtMenuToButton(btn, menu) {
        if (!btn || !menu) return;
        const rect = btn.getBoundingClientRect();
        const midX = rect.left + rect.width / 2;
        const midY = rect.top + rect.height / 2;
        const isLeft = midX < window.innerWidth / 2;
        const isTopHalf = midY < window.innerHeight / 2;

        menu.style.setProperty('position', 'fixed', 'important');
        menu.style.setProperty('margin', '0', 'important');

        if (isLeft) {
            menu.style.setProperty('left', Math.max(12, Math.round(rect.left)) + 'px', 'important');
            menu.style.setProperty('right', 'auto', 'important');
            menu.style.setProperty('align-items', 'flex-start', 'important');
            menu.classList.add('snap-left');
        } else {
            menu.style.setProperty('right', Math.max(12, Math.round(window.innerWidth - rect.right)) + 'px', 'important');
            menu.style.setProperty('left', 'auto', 'important');
            menu.style.setProperty('align-items', 'flex-end', 'important');
            menu.classList.remove('snap-left');
        }

        if (isTopHalf) {
            menu.style.setProperty('top', Math.min(window.innerHeight - 140, Math.round(rect.bottom + 10)) + 'px', 'important');
            menu.style.setProperty('bottom', 'auto', 'important');
        } else {
            menu.style.setProperty('bottom', Math.min(window.innerHeight - 140, Math.round(window.innerHeight - rect.top + 10)) + 'px', 'important');
            menu.style.setProperty('top', 'auto', 'important');
        }
    }

    function bindDynamicEt(btnId, menuId) {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);
        if (!btn || !menu) return;

        let isSyncing = false;
        const reposition = () => {
            if (isSyncing) return;
            isSyncing = true;
            try {
                syncEtMenuToButton(btn, menu);
            } finally {
                requestAnimationFrame(() => { isSyncing = false; });
            }
        };

        const obs = new MutationObserver(() => {
            if (menu.classList.contains('active')) reposition();
        });
        obs.observe(menu, { attributes: true, attributeFilter: ['class'] });

        btn.addEventListener('click', () => requestAnimationFrame(reposition));
        btn.addEventListener('pointerup', () => requestAnimationFrame(reposition));
        window.addEventListener('resize', () => {
            if (menu.classList.contains('active')) reposition();
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindDynamicEt('sinadasGlobalEtBtn', 'sinadasGlobalEtMenu');
        bindDynamicEt('et-btn', 'et-menu');
        bindDynamicEt('easyTouchBtn', 'easyTouchMenu');
    });
})();
</script>
<style>
    /* ==================== GLOBAL MODERN ADAPTIVE SELECT (DESKTOP POPOVER + MOBILE BOTTOM SHEET) ==================== */
    .sinadas-select-wrap {
        position: relative;
        width: 100%;
    }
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
    .sinadas-select-trigger.is-placeholder {
        color: var(--text-secondary, #64748b);
    }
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
    .sinadas-select-backdrop {
        display: none;
    }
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
    .sinadas-select-wrap.is-open .sinadas-select-menu {
        display: block;
    }
    .sinadas-select-wrap.is-open.open-upward .sinadas-select-menu {
        top: auto;
        bottom: calc(100% + 5px);
    }
    .sinadas-select-sheet-head {
        display: none;
    }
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
    .sinadas-select-list {
        max-height: 255px;
        overflow-y: auto;
        padding: 0.3rem;
    }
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
    .sinadas-select-opt:hover {
        background: rgba(37, 99, 235, 0.08);
    }
    .sinadas-select-opt.is-selected {
        background: rgba(37, 99, 235, 0.13);
        color: var(--primary-color, #2563eb);
        font-weight: 700;
    }
    .sinadas-select-opt.is-disabled {
        opacity: 0.45;
        cursor: not-allowed;
        pointer-events: none;
    }
    .sinadas-select-check {
        flex-shrink: 0;
        font-weight: 800;
        color: var(--primary-color, #2563eb);
    }
    body.dark-mode .sinadas-select-trigger,
    body.dark-mode .sinadas-select-menu,
    body.dark-mode .sinadas-select-search-input {
        background: #1e293b;
        color: #f1f5f9;
        border-color: #334155;
    }
    body.dark-mode .sinadas-select-search-box {
        background: #0f172a;
        border-bottom-color: #334155;
    }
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
        .sinadas-select-list {
            max-height: 56vh !important;
            padding: 0.45rem 0.6rem 1.25rem !important;
        }
        .sinadas-select-opt {
            padding: 0.72rem 0.8rem !important;
            font-size: 0.88rem !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }
    }
</style>
<script>
(function () {
    function shouldEnhanceSelect(sel) {
        if (!sel || sel.tagName !== 'SELECT') return false;
        if (sel.multiple || sel.size > 1) return false;
        if (sel.dataset.sinadasEnhanced === '1' || sel.dataset.noCustomSelect === '1') return false;
        if (sel.hasAttribute('data-asset-select') || sel.id === 'asset_id') return false;
        if (sel.closest('.sinadas-select-wrap') || sel.closest('template')) return false;
        return true;
    }

    function enhanceSelect(sel) {
        if (!shouldEnhanceSelect(sel)) return;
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

        sel.parentNode.insertBefore(wrap, sel);
        wrap.appendChild(trigger);
        wrap.appendChild(backdrop);
        wrap.appendChild(menu);
        wrap.appendChild(sel);

        sel.style.setProperty('display', 'none', 'important');

        function syncTriggerText() {
            const opt = sel.options[sel.selectedIndex];
            const txt = opt ? opt.textContent.trim() : 'Pilih';
            labelSpan.textContent = txt;
            trigger.classList.toggle('is-placeholder', !opt || opt.value === '');
            trigger.disabled = sel.disabled;
            trigger.style.opacity = sel.disabled ? '0.6' : '1';
        }

        function renderOptions(filter) {
            const q = String(filter || '').trim().toLowerCase();
            listEl.innerHTML = '';
            Array.from(sel.options).forEach(function (opt) {
                const txt = opt.textContent.trim();
                if (q && opt.value !== '' && !txt.toLowerCase().includes(q)) return;
                const item = document.createElement('div');
                item.className = 'sinadas-select-opt'
                    + (opt.value === sel.value && opt.value !== '' ? ' is-selected' : '')
                    + (opt.disabled ? ' is-disabled' : '');
                const lbl = document.createElement('span');
                lbl.textContent = txt;
                item.appendChild(lbl);
                if (opt.value === sel.value && opt.value !== '') {
                    const chk = document.createElement('span');
                    chk.className = 'sinadas-select-check';
                    chk.textContent = '✓';
                    item.appendChild(chk);
                }
                item.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (opt.disabled) return;
                    sel.value = opt.value;
                    sel.dispatchEvent(new Event('change', { bubbles: true }));
                    syncTriggerText();
                    closeMenu();
                });
                listEl.appendChild(item);
            });
        }

        function openMenu() {
            if (sel.disabled) return;
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(function (w) {
                if (w !== wrap) w.classList.remove('is-open', 'open-upward');
            });
            const rect = trigger.getBoundingClientRect();
            wrap.classList.toggle('open-upward', window.innerWidth > 768 && (window.innerHeight - rect.bottom) < 310);
            if (searchInput) searchInput.value = '';
            renderOptions('');
            wrap.classList.add('is-open');
            if (searchInput && window.innerWidth > 768) {
                setTimeout(function () { searchInput.focus(); }, 25);
            }
        }

        function closeMenu() {
            wrap.classList.remove('is-open', 'open-upward');
        }

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            wrap.classList.contains('is-open') ? closeMenu() : openMenu();
        });
        backdrop.addEventListener('click', closeMenu);
        sheetHead.querySelector('.sinadas-select-sheet-close').addEventListener('click', closeMenu);

        if (searchInput) {
            searchInput.addEventListener('input', function () { renderOptions(searchInput.value); });
            searchInput.addEventListener('click', function (e) { e.stopPropagation(); });
        }

        const valDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
        Object.defineProperty(sel, 'value', {
            get: function () { return valDesc.get.call(this); },
            set: function (v) { valDesc.set.call(this, v); syncTriggerText(); }
        });

        sel.addEventListener('change', syncTriggerText);
        syncTriggerText();
    }

    function scanSelects(root) {
        (root || document).querySelectorAll('select').forEach(enhanceSelect);
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.sinadas-select-wrap')) {
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(function (w) {
                w.classList.remove('is-open', 'open-upward');
            });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.sinadas-select-wrap.is-open').forEach(function (w) {
                w.classList.remove('is-open', 'open-upward');
            });
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { scanSelects(document); });
    } else {
        scanSelects(document);
    }

    const obs = new MutationObserver(function (muts) {
        muts.forEach(function (m) {
            m.addedNodes.forEach(function (n) {
                if (n.nodeType === 1) scanSelects(n);
            });
        });
    });
    obs.observe(document.documentElement, { childList: true, subtree: true });
})();
</script>
