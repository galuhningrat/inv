import { ROOM_ART, buildScenes } from './guide-scenes.js';

function svgUri(svg) {
    return `url("data:image/svg+xml,${encodeURIComponent(svg)}")`;
}

async function loadManifest() {
    try {
        const res = await fetch('/guide-assets/assets/manifest.json', { cache: 'no-store' });
        if (!res.ok) return { scenes: {} };
        return await res.json();
    } catch {
        return { scenes: {} };
    }
}

export async function initGuidesEngine(config) {
    const manifest = await loadManifest();
    const scenesByMode = buildScenes(config.routes);

    const trackEl = document.getElementById('sgTrack');
    const stageEl = document.getElementById('sgStage');
    const scenesEl = document.getElementById('sgScenes');
    const railEl = document.getElementById('sgRail');
    const cardEl = document.getElementById('sgCard');
    const toggleBtn = document.getElementById('sgToggle');

    if (toggleBtn && cardEl) {
        toggleBtn.addEventListener('click', () => {
            cardEl.classList.toggle('is-expanded');
            toggleBtn.textContent = cardEl.classList.contains('is-expanded') ? 'Tutup' : 'Detail';
        });
    }

    let mode = 'borrowing';
    let targetP = 0;
    let smoothP = 0;
    let px = 0;
    let py = 0;
    let activeIdx = -1;

        function renderScenes() {
        const items = scenesByMode[mode];
        scenesEl.innerHTML = '';
        railEl.innerHTML = '';

        items.forEach((item, i) => {
            const art = ROOM_ART[item.room] || ROOM_ART.desk;
            const asset = manifest.scenes?.[item.id] || {};
            const isMine = item.roles.includes(config.currentRole);

            const el = document.createElement('div');
            el.className = 'sg-scene';
            el.style.setProperty('--sg-bg', art.bg);
            el.style.setProperty('--sg-panel', art.panel);
            el.style.setProperty('--sg-accent', art.accent);

            const backStyle = asset.back
                ? `background-image:url("${asset.back}"),${svgUri(art.svg)};filter:blur(3px) brightness(0.65);`
                : `background-image:${svgUri(art.svg)};filter:blur(3px) brightness(0.65);`;

            const fallbackSvgEl = `<div class="sg-portal-svg">${art.svg}</div>`;
            const midHtml = asset.mid
                ? `${fallbackSvgEl}<img class="sg-portal-img" src="${asset.mid}" alt="${item.title}" loading="lazy" onload="this.classList.add('is-loaded')" onerror="this.classList.add('is-failed')">`
                : fallbackSvgEl;

            const frontStyle = asset.front
                ? `background-image:url("${asset.front}");`
                : `background:radial-gradient(circle at 50% 50%, transparent 55%, ${art.accent}22 100%);`;

            el.innerHTML = `
                <div class="sg-layer sg-layer-back" style="${backStyle}"></div>
                <div class="sg-layer sg-layer-mid"><div class="sg-portal-frame">${midHtml}</div></div>
                <div class="sg-layer sg-layer-front" style="${frontStyle}"></div>
            `;
            scenesEl.appendChild(el);

            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'sg-dot' + (isMine ? ' is-mine' : '');
            dot.style.setProperty('--sg-accent', art.accent);
            dot.textContent = String(i + 1).padStart(2, '0');
            dot.title = item.title;
            dot.addEventListener('click', () => {
                const maxScroll = Math.max(1, trackEl.offsetHeight - window.innerHeight);
                window.scrollTo({ top: trackEl.offsetTop + (i / Math.max(1, items.length - 1)) * maxScroll, behavior: 'smooth' });
            });
            railEl.appendChild(dot);
        });
    }

    function syncCard(idx) {
        if (idx === activeIdx) return;
        activeIdx = idx;
        const item = scenesByMode[mode][idx];
        const art = ROOM_ART[item.room] || ROOM_ART.desk;
        const isMine = item.roles.includes(config.currentRole);

        cardEl.classList.toggle('is-mine', isMine);
        cardEl.style.setProperty('--sg-accent', art.accent);
        document.getElementById('sgBadge').style.display = isMine ? 'inline-block' : 'none';
        document.getElementById('sgStep').textContent = item.step;
        document.getElementById('sgLoc').textContent = 'Lokasi: ' + art.label;
        document.getElementById('sgTitle').textContent = item.title;
        document.getElementById('sgDesc').textContent = item.desc;
        document.getElementById('sgStatus').textContent = item.status;
        document.getElementById('sgOutput').textContent = item.output;
        document.getElementById('sgActor').textContent = 'Aktor: ' + item.actor;

        const cta = document.getElementById('sgCta');
        cta.href = item.url;
        cta.textContent = `${item.cta} \u2192`;

        document.querySelectorAll('.sg-dot').forEach((d, i) => d.classList.toggle('is-active', i === idx));
    }

    function readScroll() {
        const rect = trackEl.getBoundingClientRect();
        const maxScroll = Math.max(1, rect.height - window.innerHeight);
        targetP = Math.min(1, Math.max(0, -rect.top / maxScroll));
    }

    window.addEventListener('scroll', readScroll, { passive: true });
    stageEl.addEventListener('pointermove', e => {
        const r = e.currentTarget.getBoundingClientRect();
        px = ((e.clientX - r.left) / Math.max(1, r.width) - 0.5) * 2;
        py = ((e.clientY - r.top) / Math.max(1, r.height) - 0.5) * 2;
    });

    document.querySelectorAll('[data-sg-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            mode = btn.dataset.sgMode;
            document.querySelectorAll('[data-sg-mode]').forEach(b => b.classList.toggle('is-active', b === btn));
            activeIdx = -1;
            renderScenes();
            readScroll();
            smoothP = targetP;
        });
    });

    function tick() {
        smoothP += (targetP - smoothP) * 0.1;
        const items = scenesByMode[mode];
        const n = items.length;
        const scaled = smoothP * Math.max(1, n - 1);
        const base = Math.min(n - 1, Math.floor(scaled));
        const frac = scaled - base;

        const sceneEls = scenesEl.children;
        for (let i = 0; i < sceneEls.length; i++) {
            const el = sceneEls[i];
            if (i === base) {
                el.style.opacity = String(1 - frac * 0.55);
                el.style.zIndex = '2';
                el.style.setProperty('--zoom', String(frac));
            } else if (i === base + 1) {
                el.style.opacity = String(Math.min(1, frac * 1.35));
                el.style.zIndex = '3';
                el.style.setProperty('--zoom', String((frac - 1) * 0.5));
            } else {
                el.style.opacity = '0';
                el.style.zIndex = '1';
                el.style.setProperty('--zoom', '0');
            }
            el.style.setProperty('--px', px.toFixed(3));
            el.style.setProperty('--py', py.toFixed(3));
        }

        syncCard(Math.min(n - 1, Math.round(scaled)));
        requestAnimationFrame(tick);
    }

    renderScenes();
    readScroll();
    tick();
}