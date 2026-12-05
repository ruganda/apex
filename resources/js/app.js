import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const csrf = () => $('meta[name="csrf-token"]')?.content;
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
const money = (n) => Math.round(n || 0).toLocaleString('en-US');
const debounce = (fn, ms) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };

async function api(url, { method = 'GET', body } = {}) {
    const res = await fetch(url, {
        method,
        headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' },
        body: body ? JSON.stringify(body) : undefined,
        credentials: 'same-origin',
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw Object.assign(new Error(data.message || 'Request failed'), { status: res.status, data });
    return data;
}

/* ---------- theme: light by default, dark on request (remembered per browser) ---------- */
const THEME_KEY = 'apex-theme';
const setTheme = (t) => {
    document.documentElement.setAttribute('data-bs-theme', t);
    try { localStorage.setItem(THEME_KEY, t); } catch (e) { /* private mode */ }
    $$('[data-theme-toggle]').forEach((b) => {
        const next = t === 'dark' ? 'light' : 'dark';
        b.setAttribute('aria-label', `Switch to ${next} theme`);
        b.title = `Switch to ${next} theme`;
    });
};
setTheme(document.documentElement.getAttribute('data-bs-theme') || 'light');
document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-theme-toggle]')) return;
    setTheme(document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
});

/* ---------- accent color: green (default), walnut, brass ---------- */
const ACCENTS = ['green', 'walnut', 'brass'];
const setAccent = (a) => {
    if (!ACCENTS.includes(a)) a = 'green';
    if (a === 'green') document.documentElement.removeAttribute('data-accent');
    else document.documentElement.setAttribute('data-accent', a);
    try { localStorage.setItem('apex-accent', a); } catch (e) { /* private mode */ }
    $$('[data-accent-set]').forEach((b) => b.classList.toggle('on', b.dataset.accentSet === a));
};
const currentAccent = () => document.documentElement.getAttribute('data-accent') || 'green';
setAccent(currentAccent());
document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-accent-set]');
    if (b) setAccent(b.dataset.accentSet);
});
document.addEventListener('apex:accent-next', () => {
    const next = ACCENTS[(ACCENTS.indexOf(currentAccent()) + 1) % ACCENTS.length];
    setAccent(next);
    toast(`Accent: ${next.charAt(0).toUpperCase()}${next.slice(1)}`);
});

/* ---------- avatars: a stable hue per person, from their name or initials ---------- */
const hueFor = (s) => { let h = 0; for (const c of s) h = (h * 31 + c.charCodeAt(0)) >>> 0; return Math.round((h * 137.508) % 360); };
const paintAvatars = (root = document) => {
    const list = root.matches?.('.avatar') ? [root] : $$('.avatar', root);
    list.forEach((a) => {
        const key = (a.dataset.name || a.title || a.textContent).trim();
        if (key && key !== '—' && !a.style.getPropertyValue('--h')) a.style.setProperty('--h', hueFor(key));
    });
};
paintAvatars();
new MutationObserver((muts) => muts.forEach((m) => m.addedNodes.forEach((n) => n.nodeType === 1 && paintAvatars(n))))
    .observe(document.body, { childList: true, subtree: true });

/* ---------- toast ---------- */
function toast(msg, ok = true) {
    let host = $('#toastHost');
    if (!host) {
        host = document.createElement('div');
        host.id = 'toastHost';
        host.className = 'toast-container position-fixed bottom-0 end-0 p-4';
        document.body.appendChild(host);
    }
    const el = document.createElement('div');
    el.className = 'toast';
    el.setAttribute('role', 'status');
    el.innerHTML = `<div class="toast-body"><i class="fa-solid ${ok ? 'fa-check' : 'fa-triangle-exclamation'} me-2"></i>${esc(msg)}</div>`;
    host.appendChild(el);
    new bootstrap.Toast(el, { delay: 3200 }).show();
}

/* ---------- filter forms submit as you type / change ---------- */
$$('form[data-autosubmit]').forEach((f) => {
    const go = debounce(() => f.requestSubmit(), 350);
    $$('input[type=search], input[name=q]', f).forEach((i) => i.addEventListener('input', go));
    $$('select', f).forEach((s) => s.addEventListener('change', () => f.requestSubmit()));
});

/* ---------- global instant search (GET /ajax/search) ---------- */
const gs = $('#globalSearch');
if (gs) {
    const box = $('#globalSuggest');
    const url = gs.closest('[data-search-url]').dataset.searchUrl;
    let idx = -1;
    let ctrl;
    const render = (results, q) => {
        if (!results.length) { box.innerHTML = `<div class="p-3 text-muted small">No matches for “${esc(q)}”.</div>`; return; }
        const re = new RegExp(q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'ig');
        let grp = '';
        box.innerHTML = results.map((r, i) => {
            const head = r.group !== grp ? `<div class="grp eyebrow">${esc((grp = r.group))}</div>` : '';
            return `${head}<a href="${esc(r.url)}" role="option" data-i="${i}"><i class="${esc(r.icon)} text-muted" style="width:16px"></i><span>${esc(r.label).replace(re, (m) => `<mark>${m}</mark>`)}</span><span class="r">${esc(r.meta)}</span></a>`;
        }).join('');
        idx = -1;
    };
    gs.addEventListener('input', debounce(async () => {
        const q = gs.value.trim();
        if (q.length < 2) { box.classList.remove('show'); return; }
        ctrl?.abort();
        ctrl = new AbortController();
        try {
            const res = await fetch(`${url}?q=${encodeURIComponent(q)}`, { headers: { Accept: 'application/json' }, signal: ctrl.signal });
            render((await res.json()).results, q);
            box.classList.add('show');
        } catch (e) { /* aborted */ }
    }, 180));
    gs.addEventListener('keydown', (e) => {
        const items = $$('a', box);
        if (!items.length) return;
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            idx = (idx + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
            items.forEach((a, i) => a.classList.toggle('hl', i === idx));
        }
        if (e.key === 'Enter' && items[Math.max(idx, 0)]) { e.preventDefault(); location.href = items[Math.max(idx, 0)].href; }
    });
    gs.addEventListener('blur', () => setTimeout(() => box.classList.remove('show'), 150));
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) { e.preventDefault(); gs.focus(); }
        if (e.key === 'Escape') box.classList.remove('show');
    });
}

/* ---------- command palette (Cmd/Ctrl + K) ---------- */
const palette = $('#palette');
if (palette) {
    const input = $('#paletteInput');
    const list = $('#paletteList');
    const commands = JSON.parse($('#paletteCommands').textContent);
    const isMac = /Mac|iPhone|iPad/.test(navigator.userAgent);
    if (!isMac) $$('.mod-key').forEach((k) => { k.textContent = 'Ctrl K'; });
    let items = [], idx = 0, records = [], ctrl, returnFocus;

    const words = (q) => q.toLowerCase().split(/\s+/).filter(Boolean);
    const hit = (c, ws) => { const hay = `${c.label} ${c.keywords || ''} ${c.group}`.toLowerCase(); return ws.every((w) => hay.includes(w)); };
    const mark = (text, ws) => ws.reduce((t, w) => t.replace(new RegExp(`(${w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'ig'), '<mark>$1</mark>'), esc(text));

    const render = () => {
        const ws = words(input.value);
        const cmds = ws.length ? commands.filter((c) => hit(c, ws)) : commands;
        items = [...cmds, ...records];
        idx = Math.min(idx, Math.max(items.length - 1, 0));
        if (!items.length) { list.innerHTML = `<div class="none">Nothing matches “${esc(input.value)}”.</div>`; return; }
        let grp = '';
        list.innerHTML = items.map((it, i) => {
            const head = it.group !== grp ? `<div class="grp eyebrow">${esc((grp = it.group))}</div>` : '';
            return `${head}<div class="it${i === idx ? ' on' : ''}" role="option" id="pal-${i}" data-i="${i}" aria-selected="${i === idx}"><i class="${esc(it.icon)}"></i><span>${mark(it.label, ws)}</span>${it.meta ? `<span class="r">${esc(it.meta)}</span>` : ''}</div>`;
        }).join('');
        input.setAttribute('aria-activedescendant', `pal-${idx}`);
        $('.it.on', list)?.scrollIntoView({ block: 'nearest' });
    };
    const searchRecords = debounce(async () => {
        const q = input.value.trim();
        ctrl?.abort();
        if (q.length < 2) { records = []; render(); return; }
        ctrl = new AbortController();
        try {
            const res = await fetch(`${list.dataset.searchUrl}?q=${encodeURIComponent(q)}`, { headers: { Accept: 'application/json' }, signal: ctrl.signal });
            records = (await res.json()).results.map((r) => ({ ...r, group: r.group }));
            render();
        } catch (e) { /* aborted */ }
    }, 160);

    const open = () => {
        returnFocus = document.activeElement;
        palette.hidden = false;
        input.value = '';
        records = [];
        idx = 0;
        render();
        input.focus();
    };
    const close = () => { palette.hidden = true; returnFocus?.focus?.(); };
    const run = (it) => {
        if (!it) return;
        close();
        if (it.url === '#theme') setTheme(document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
        else if (it.url === '#accent') document.dispatchEvent(new CustomEvent('apex:accent-next'));
        else if (it.url === '#logout') $('#logoutForm')?.requestSubmit();
        else location.href = it.url;
    };

    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); palette.hidden ? open() : close(); }
    });
    $$('[data-palette-open]').forEach((b) => b.addEventListener('click', open));
    $$('[data-palette-close]', palette).forEach((b) => b.addEventListener('click', close));
    input.addEventListener('input', () => { idx = 0; render(); searchRecords(); });
    input.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            if (items.length) idx = (idx + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
            render();
        } else if (e.key === 'Enter') { e.preventDefault(); run(items[idx]); }
        else if (e.key === 'Escape') { e.preventDefault(); close(); }
        else if (e.key === 'Tab') e.preventDefault(); // keep focus inside the dialog
    });
    list.addEventListener('mousemove', (e) => {
        const el = e.target.closest('.it');
        if (el && +el.dataset.i !== idx) { idx = +el.dataset.i; $$('.it', list).forEach((x) => x.classList.toggle('on', x === el)); }
    });
    list.addEventListener('click', (e) => { const el = e.target.closest('.it'); if (el) run(items[+el.dataset.i]); });
}

/* ---------- revenue bar chart (SVG, no library) ---------- */
const chart = $('#revenueChart');
if (chart) {
    const labels = JSON.parse(chart.dataset.labels);
    const values = JSON.parse(chart.dataset.values);
    const partial = +chart.dataset.partial;
    const tip = $('#revenueTip');
    const fmtM = (v) => (v >= 1000 ? `${(v / 1000).toFixed(2)}B` : `${v}M`);
    const draw = () => {
        const W = chart.clientWidth, H = 210, padL = 34, padB = 22, padT = 8;
        const top = Math.max(...values, 1);
        const step = top > 400 ? 200 : top > 150 ? 50 : top > 40 ? 20 : 10;
        const max = Math.ceil(top / step) * step;
        const ih = H - padB - padT, bw = (W - padL) / values.length;
        let s = '<defs><pattern id="hatch" width="5" height="5" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><rect width="5" height="5" style="fill:var(--hatch-bg)"/><line x1="0" y1="0" x2="0" y2="5" style="stroke:var(--heat-2)" stroke-width="2"/></pattern>'
            + '<linearGradient id="barGrad" x1="0" x2="0" y1="0" y2="1"><stop offset="0" style="stop-color:var(--heat-2)"/><stop offset="1" style="stop-color:var(--chart-bar);stop-opacity:.55"/></linearGradient>'
            + '<linearGradient id="barGradCur" x1="0" x2="0" y1="0" y2="1"><stop offset="0" style="stop-color:var(--accent)"/><stop offset="1" style="stop-color:var(--accent);stop-opacity:.35"/></linearGradient>'
            + '</defs><g class="grid">';
        for (let v = 0; v <= max; v += step) {
            const y = padT + ih - (v / max) * ih;
            s += `<line x1="${padL}" x2="${W}" y1="${y}" y2="${y}"/><text x="0" y="${y + 3}">${v}</text>`;
        }
        s += '</g>';
        values.forEach((v, i) => {
            if (i > partial) return;
            const h = (v / max) * ih, x = padL + i * bw + bw * 0.22, w = bw * 0.56, y = padT + ih - h;
            const cls = i === partial - 1 ? 'bar cur' : 'bar';
            const fill = i === partial ? ' style="fill:url(#hatch)"' : '';
            s += `<rect class="${cls}"${fill} data-i="${i}" x="${x}" y="${y}" width="${w}" height="${Math.max(h, 0)}" rx="3"></rect>`;
        });
        values.forEach((v, i) => { s += `<text x="${padL + i * bw + bw / 2}" y="${H - 6}" text-anchor="middle">${labels[i]}</text>`; });
        chart.innerHTML = s;
    };
    draw();
    new ResizeObserver(draw).observe(chart);
    if (tip) {
        chart.addEventListener('mousemove', (e) => {
            const r = e.target.closest('rect.bar');
            if (!r) { tip.classList.remove('show'); return; }
            const i = +r.dataset.i, v = values[i], prev = values[i - 1];
            const delta = i > 0 && prev ? Math.round(((v - prev) / prev) * 100) : null;
            tip.innerHTML = `${labels[i]} · <b>UGX ${fmtM(v)}</b>${i === partial ? ' <span class="s">so far</span>' : ''}`
                + (delta !== null && i !== partial ? ` <span class="s">${delta >= 0 ? '▲' : '▼'} ${Math.abs(delta)}%</span>` : '');
            const host = tip.offsetParent.getBoundingClientRect(), rb = r.getBoundingClientRect();
            tip.style.left = `${rb.left - host.left + rb.width / 2}px`;
            tip.style.top = `${rb.top - host.top - tip.offsetHeight - 8}px`;
            tip.classList.add('show');
        });
        chart.addEventListener('mouseleave', () => tip.classList.remove('show'));
    }
}

/* ---------- KPI numbers count up on load ---------- */
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    $$('.kpi .value').forEach((el) => {
        const node = [...el.childNodes].find((n) => n.nodeType === 3 && /\d/.test(n.textContent));
        const m = node?.textContent.match(/^(\s*)([\d,]*\.?\d+)([\s\S]*)$/);
        if (!m) return;
        const target = parseFloat(m[2].replace(/,/g, ''));
        const decimals = (m[2].split('.')[1] || '').length;
        const t0 = performance.now(), dur = 900;
        const tick = (t) => {
            const k = Math.min(1, (t - t0) / dur), eased = 1 - Math.pow(1 - k, 3);
            node.textContent = m[1] + (target * eased).toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + m[3];
            if (k < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    });
}

/* ---------- real-time craftsman workload (GET /ajax/workload, polled) ---------- */
const workload = $('#workload');
if (workload) {
    const render = async () => {
        try {
            const data = await api(workload.dataset.endpoint);
            workload.innerHTML = data.craftsmen.map((r) => {
                const cls = r.percent > 100 ? 'over' : r.percent > 85 ? 'hi' : '';
                return `<div class="py-2"><div class="d-flex align-items-center gap-2 mb-1"><span class="avatar sm">${esc(r.initials)}</span><span>${esc(r.name)}</span><span class="text-muted small-2 ms-1 text-truncate">${esc(r.team ?? '')}</span><span class="ms-auto mono small-2 text-muted">${r.hours}/${r.capacity}h</span></div>
                    <div class="load"><div class="bar ${cls}"><span style="width:${Math.min(r.percent, 100)}%"></span></div><span class="pct"${r.percent > 100 ? ' style="color:var(--danger)"' : ''}>${r.percent}%</span></div></div>`;
            }).join('') || '<div class="text-muted small py-3">No active craftsmen.</div>';
            $('#workloadStamp').textContent = 'updated ' + new Date(data.updated_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        } catch (e) {
            $('#workloadStamp').textContent = 'offline';
        }
    };
    render();
    setInterval(() => document.visibilityState === 'visible' && render(), 30000);
}

/* ---------- stage modal: carry the chosen stage ---------- */
const stageModal = $('#stageModal');
if (stageModal) {
    stageModal.addEventListener('show.bs.modal', (e) => {
        const b = e.relatedTarget;
        $('#stageInput').value = b.dataset.stage;
        $('#stageTitle').textContent = `Move to ${b.dataset.label}`;
    });
}

/* ---------- record payment drawer ---------- */
const payForm = $('#payForm');
if (payForm) {
    const sel = $('#payInvoice');
    const sync = () => {
        const o = sel.selectedOptions[0];
        if (!o?.value) { $('#payBalance').style.display = 'none'; return; }
        payForm.action = o.value;
        $('#payBalance').style.display = '';
        $('#payBalance').innerHTML = `Balance <span class="num fw-semibold">${money(o.dataset.balance)}</span> of ${money(o.dataset.total)}`;
        $('#payAmount').value = money(o.dataset.balance);
    };
    sel.addEventListener('change', sync);
    $('#pay').addEventListener('show.bs.offcanvas', (e) => {
        const url = e.relatedTarget?.dataset.invoice;
        if (url) { sel.value = url; sync(); }
    });
    $('#payAmount').addEventListener('blur', (e) => { const n = +e.target.value.replace(/\D/g, ''); if (n) e.target.value = money(n); });
    if (new URLSearchParams(location.search).has('pay') || (payForm.querySelector('.is-invalid'))) new bootstrap.Offcanvas('#pay').show();
}

/* ---------- workshop kanban: drag to move stage (PATCH JSON) ---------- */
const board = $('#board');
if (board) {
    const allowed = JSON.parse(board.dataset.transitions || '{}');
    let dragged;
    $$('.job[draggable=true]', board).forEach((j) => {
        j.addEventListener('dragstart', (e) => {
            dragged = j;
            e.dataTransfer.effectAllowed = 'move';
            const ok = allowed[j.dataset.id] || [];
            // after this tick, so the browser's drag image is the untouched card
            requestAnimationFrame(() => {
                j.classList.add('dragging');
                board.classList.add('is-dragging');
                $$('.lane', board).forEach((l) => l.classList.toggle('can-drop', ok.includes(l.dataset.stage) || l === j.parentElement));
            });
        });
        j.addEventListener('dragend', () => {
            j.classList.remove('dragging');
            board.classList.remove('is-dragging');
            $$('.lane', board).forEach((l) => l.classList.remove('drop', 'can-drop'));
        });
    });
    $$('.lane', board).forEach((lane) => {
        lane.addEventListener('dragover', (e) => {
            if (dragged && (allowed[dragged.dataset.id] || []).includes(lane.dataset.stage)) { e.preventDefault(); lane.classList.add('drop'); }
        });
        lane.addEventListener('dragleave', () => lane.classList.remove('drop'));
        lane.addEventListener('drop', async (e) => {
            e.preventDefault();
            lane.classList.remove('drop');
            const job = dragged;
            if (!job || job.parentElement === lane) return;
            const from = job.parentElement;
            lane.appendChild(job);
            job.classList.remove('landed');
            void job.offsetWidth; // restart the animation
            job.classList.add('landed');
            const recount = () => $$('.lane', board).forEach((l) => { l.querySelector('.lane-head .n').textContent = l.querySelectorAll('.job').length; });
            recount();
            try {
                const res = await api(job.dataset.url, { method: 'PATCH', body: { stage: lane.dataset.stage } });
                toast(res.message);
                setTimeout(() => location.reload(), 900); // refresh allowed transitions
            } catch (err) {
                from.appendChild(job);
                recount();
                toast(err.status === 403 ? 'Your role cannot move this job to that stage.' : err.message, false);
            }
        });
    });
}

/* ---------- order form: items, client typeahead, live feasibility ---------- */
const form = $('#orderForm');
if (form) {
    const products = Object.fromEntries(JSON.parse($('#productData').textContent).map((p) => [p.id, p]));
    const tbody = $('#lineItems tbody');
    const vat = 0.18;
    let n = tbody.children.length;

    const rowData = () => $$('[data-row]', tbody).map((tr) => ({
        product_id: $('[data-product]', tr).value || null,
        qty: +$('[data-qty]', tr).value.replace(/\D/g, '') || 0,
        unit_price: $('[data-price]', tr).value.replace(/\D/g, '') || null,
        bench_hours: $('[data-hours]', tr).value || null,
        description: $('[data-desc]', tr).value || null,
    }));

    const syncRow = (tr) => {
        const p = products[$('[data-product]', tr).value];
        $('[data-desc]', tr).classList.toggle('d-none', !!p);
        $('[data-hint]', tr).textContent = p ? `${p.description ?? ''} · ${p.hours} h each` : '';
        $('[data-price]', tr).placeholder = p ? money(p.price) : '0';
        $('[data-hours]', tr).placeholder = p ? p.hours : '0';
        const qty = +$('[data-qty]', tr).value.replace(/\D/g, '') || 0;
        const price = +$('[data-price]', tr).value.replace(/\D/g, '') || (p ? p.price : 0);
        $('[data-total]', tr).textContent = qty && price ? money(qty * price) : '—';
        return qty * price;
    };
    const totals = () => {
        const sub = $$('[data-row]', tbody).reduce((s, tr) => s + syncRow(tr), 0);
        $('#subtotal').textContent = sub ? money(sub) : '—';
        $('#grandTotal').textContent = sub ? money(sub * (1 + vat)) : '—';
    };

    const matIcon = { ok: ['ok', 'fa-check'], warn: ['warn', 'fa-exclamation'], bad: ['bad', 'fa-xmark'] };
    const fmt = (x) => (+x).toLocaleString('en-US', { maximumFractionDigits: 2 });
    let feasCtrl = 0;
    const check = debounce(async () => {
        const ticket = ++feasCtrl;
        $('#feasStamp').textContent = 'checking…';
        $('#matRows').style.opacity = 0.45;
        try {
            const d = await api(form.dataset.feasibility, { method: 'POST', body: { items: rowData(), due_date: $('#dueDate').value, order: form.dataset.order || null } });
            if (ticket !== feasCtrl) return;
            $('#matRows').innerHTML = d.materials.length ? d.materials.map((m) => {
                const [c, i] = matIcon[m.state];
                return `<div class="check-row"><span class="ic ${c}"><i class="fa-solid ${i}"></i></span><div>${esc(m.name)}<div class="text-muted small-2">needs ${fmt(m.needed)} ${esc(m.unit)}</div></div><span class="q">${fmt(m.free)} free</span></div>`;
            }).join('') : '<div class="text-muted small py-2">Custom items only. No stock to check.</div>';
            const c = d.capacity;
            $('#capBox').innerHTML = c
                ? `<div class="d-flex small mb-1"><span>${c.needed} h needed · ${Math.round(c.committed)} h already booked</span><span class="ms-auto mono">${c.utilisation}%</span></div>
                   <div class="load"><div class="bar ${c.utilisation > 100 ? 'over' : c.utilisation > 85 ? 'hi' : ''}"><span style="width:${Math.min(100, c.utilisation)}%"></span></div></div>
                   <div class="small-2 text-muted mt-1">of ${Math.round(c.available)} plannable bench hours before the delivery date</div>`
                : '<span class="small text-muted">Add items and pick a delivery date.</span>';
            const v = $('#verdict');
            v.style.display = '';
            v.className = `callout mt-3 mb-3 ${d.verdict.level === 'danger' ? 'danger' : d.verdict.level === 'ok' ? 'ok' : ''}`;
            v.textContent = d.verdict.text;
            const e = $('#earliest');
            e.textContent = c?.earliest_label ?? '—';
            e.dataset.date = c?.earliest ?? '';
            $('#feasStamp').textContent = 'checked just now';
        } catch (err) {
            $('#feasStamp').textContent = 'check failed';
        } finally {
            $('#matRows').style.opacity = 1;
        }
    }, 350);

    const onChange = () => { totals(); check(); };
    tbody.addEventListener('input', onChange);
    tbody.addEventListener('change', onChange);
    $('#dueDate').addEventListener('change', check);
    tbody.addEventListener('click', (e) => {
        if (e.target.closest('[data-remove]') && tbody.children.length > 1) { e.target.closest('tr').remove(); onChange(); }
    });
    $('#addItem').addEventListener('click', () => {
        tbody.insertAdjacentHTML('beforeend', $('#itemRowTpl').innerHTML.replaceAll('__I__', n++));
        tbody.lastElementChild.querySelector('[data-product]').focus();
        onChange();
    });
    $('#earliest').addEventListener('click', (e) => { e.preventDefault(); if (e.target.dataset.date) { $('#dueDate').value = e.target.dataset.date; check(); } });

    // Client typeahead (GET /ajax/clients)
    const cs = $('#clientSearch'), box = $('#clientSuggest'), hidden = $('#clientId');
    const site = $('#site');
    const search = debounce(async () => {
        const d = await api(`${form.dataset.clients}?q=${encodeURIComponent(cs.value.trim())}`);
        box.innerHTML = `<div class="grp eyebrow">Clients</div>` + (d.results.map((c, i) =>
            `<a href="#" data-id="${c.id}" data-name="${esc(c.name)}" data-address="${esc(c.address ?? '')}" class="${i === 0 ? 'hl' : ''}"><span class="avatar sm">${esc(c.initials)}</span><span>${esc(c.name)}<span class="d-block small-2 text-muted">${esc(c.contact)}</span></span><span class="r">${c.orders} orders</span></a>`
        ).join('') || '<div class="p-2 small text-muted">No client found.</div>');
        box.classList.add('show');
        cs.setAttribute('aria-expanded', 'true');
    }, 150);
    cs.addEventListener('input', () => { hidden.value = ''; search(); });
    cs.addEventListener('focus', search);
    cs.addEventListener('blur', () => setTimeout(() => { box.classList.remove('show'); cs.setAttribute('aria-expanded', 'false'); }, 150));
    cs.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); box.querySelector('a.hl')?.dispatchEvent(new MouseEvent('mousedown', { bubbles: true })); } });
    box.addEventListener('mousedown', (e) => {
        const a = e.target.closest('a[data-id]');
        if (!a) return;
        e.preventDefault();
        hidden.value = a.dataset.id;
        cs.value = a.dataset.name;
        if (site && !site.value) site.value = a.dataset.address;
        box.classList.remove('show');
    });

    totals();
    check();
}
