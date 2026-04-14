/**
 * Apprumo — Agenda Contínua v2.0
 * - Visualização: Dia / Semana / Mês
 * - Lógica de horários automáticos (duração de serviços)
 * - Múltiplos agendamentos, bloqueio de sobreposição
 * - Sem limite semanal — navegação contínua
 */
(function () {
    'use strict';

    // ── Configuração ──────────────────────────────────────────
    const HOUR_H  = 60;  // px por hora na grade
    const START_H = 7;   // hora de início padrão (07:00)
    const END_H   = 22;  // hora de fim padrão   (22:00)
    const HOURS   = Array.from({ length: END_H - START_H }, (_, i) => START_H + i);

    const WEEKDAYS = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
    const MONTHS   = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho',
                       'Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];

    // ── Estado ────────────────────────────────────────────────
    let state = {
        view:    'week',   // 'day' | 'week' | 'month'
        anchor:  new Date(), // data de referência
        events:  [],       // agendamentos vindos do servidor
    };

    // ── Inicialização ─────────────────────────────────────────
    function init() {
        const root = document.getElementById('agenda-root');
        if (!root) return;

        // Lê eventos do atributo data
        try {
            state.events = JSON.parse(root.dataset.events || '[]');
        } catch (e) {
            state.events = [];
        }

        render(root);
        scrollToNow(root);
        startNowLine(root);
    }

    // ── Render principal ──────────────────────────────────────
    function render(root) {
        root.innerHTML = '';
        root.appendChild(buildToolbar());

        if (state.view === 'month') {
            root.appendChild(buildMonthView());
        } else {
            root.appendChild(buildTimeGrid());
        }
    }

    // ── Toolbar ───────────────────────────────────────────────
    function buildToolbar() {
        const bar = el('div', 'agenda-toolbar');

        // Navegação prev/next/hoje
        const nav = el('div', 'agenda-toolbar__nav');
        nav.style.cssText = 'display:flex;gap:6px;align-items:center;';

        const btnPrev  = btn('‹', () => { navigate(-1); });
        const btnToday = btn('Hoje', () => { state.anchor = new Date(); rerender(); });
        const btnNext  = btn('›', () => { navigate(1); });

        [btnPrev, btnToday, btnNext].forEach(b => {
            b.className = 'btn btn-light btn-sm';
        });
        nav.append(btnPrev, btnToday, btnNext);

        // Título
        const title = el('div', 'agenda-toolbar__title');
        title.textContent = getTitle();

        // Tabs de visualização
        const tabs = el('div', 'agenda-view-tabs');
        ['day','week','month'].forEach(v => {
            const t = el('button', 'agenda-view-tab');
            t.textContent = { day:'Dia', week:'Semana', month:'Mês' }[v];
            if (state.view === v) t.classList.add('is-active');
            t.addEventListener('click', () => { state.view = v; rerender(); });
            tabs.appendChild(t);
        });

        bar.append(nav, title, tabs);
        return bar;
    }

    function navigate(dir) {
        const d = new Date(state.anchor);
        if (state.view === 'day')   d.setDate(d.getDate() + dir);
        if (state.view === 'week')  d.setDate(d.getDate() + dir * 7);
        if (state.view === 'month') d.setMonth(d.getMonth() + dir);
        state.anchor = d;
        rerender();
    }

    function getTitle() {
        const d = state.anchor;
        if (state.view === 'day') {
            return `${WEEKDAYS[d.getDay()]}, ${d.getDate()} de ${MONTHS[d.getMonth()]} ${d.getFullYear()}`;
        }
        if (state.view === 'week') {
            const { start, end } = weekRange(d);
            if (start.getMonth() === end.getMonth()) {
                return `${start.getDate()} – ${end.getDate()} de ${MONTHS[start.getMonth()]} ${start.getFullYear()}`;
            }
            return `${start.getDate()}/${start.getMonth()+1} – ${end.getDate()}/${end.getMonth()+1} ${start.getFullYear()}`;
        }
        return `${MONTHS[d.getMonth()]} ${d.getFullYear()}`;
    }

    // ── Grade de tempo (Dia / Semana) ─────────────────────────
    function buildTimeGrid() {
        const days = getDays();
        const wrap = el('div', 'agenda-grid-wrap');
        wrap.style.cssText = 'overflow:hidden;';

        // Cabeçalho de dias
        const hdrRow = el('div', 'agenda-day-headers');
        hdrRow.style.cssText = `display:grid;grid-template-columns:60px repeat(${days.length},1fr);`;

        // espaço para coluna de horas
        hdrRow.appendChild(el('div', ''));

        const today = toDateStr(new Date());
        days.forEach(d => {
            const hdr = el('div', 'agenda-day-header');
            if (toDateStr(d) === today) hdr.classList.add('is-today');
            const name = el('span', 'day-name'); name.textContent = WEEKDAYS[d.getDay()];
            const num  = el('span', 'day-num');  num.textContent  = d.getDate();
            hdr.append(name, num);
            hdrRow.appendChild(hdr);
        });

        // Área de scroll
        const scrollArea = el('div', 'agenda-scroll-area');
        scrollArea.style.cssText = `overflow-y:auto;max-height:600px;`;
        scrollArea.id = 'agenda-scroll';

        const grid = el('div', 'agenda-time-grid');
        grid.style.cssText = `display:grid;grid-template-columns:60px repeat(${days.length},1fr);position:relative;`;

        // Coluna de horas + linhas horizontais
        const timeCol = el('div', 'agenda-time-col');
        HOURS.forEach(h => {
            const lbl = el('div', 'agenda-hour-label');
            lbl.textContent = h === 0 ? '00:00' : `${String(h).padStart(2,'0')}:00`;
            timeCol.appendChild(lbl);
        });
        grid.appendChild(timeCol);

        // Colunas de dias
        days.forEach(d => {
            grid.appendChild(buildDayCol(d));
        });

        // Linha "agora"
        const nowLine = buildNowLine(days);
        if (nowLine) grid.appendChild(nowLine);

        scrollArea.appendChild(grid);
        wrap.append(hdrRow, scrollArea);
        return wrap;
    }

    function buildDayCol(date) {
        const col = el('div', 'agenda-day-col');
        col.dataset.date = toDateStr(date);
        col.style.cssText = 'position:relative;';

        // Linhas de hora
        HOURS.forEach(() => {
            col.appendChild(el('div', 'agenda-hour-row'));
        });

        // Eventos do dia
        const dayEvents = state.events.filter(e => e.date === toDateStr(date));
        const cols = groupOverlapping(dayEvents);

        cols.forEach((column, colIdx) => {
            const nCols = cols.length;
            column.forEach(ev => {
                const evEl = buildEvent(ev, colIdx, nCols);
                col.appendChild(evEl);
            });
        });

        return col;
    }

    function buildEvent(ev, colIdx, nCols) {
        const [sh, sm] = ev.start.split(':').map(Number);
        const [eh, em] = ev.end.split(':').map(Number);

        const topPx    = (sh - START_H + sm / 60) * HOUR_H;
        const heightPx = Math.max(22, ((eh - sh) + (em - sm) / 60) * HOUR_H - 2);

        const w    = (1 / nCols) * 100;
        const left = colIdx * w;

        const evEl = el('div', `agenda-event agenda-event--${ev.status || 'pending'}`);
        evEl.style.cssText = `top:${topPx}px;height:${heightPx}px;width:calc(${w}% - 6px);left:calc(${left}% + 3px);`;
        evEl.dataset.id = ev.id;

        const title = el('div', 'agenda-event__title');
        title.textContent = ev.customer || ev.title || 'Agendamento';

        const time = el('div', 'agenda-event__time');
        time.textContent = `${ev.start} – ${ev.end}`;

        evEl.append(title, time);

        evEl.addEventListener('click', () => {
            if (typeof window.agendaOnEventClick === 'function') {
                window.agendaOnEventClick(ev);
            }
        });

        return evEl;
    }

    function buildNowLine(days) {
        const now = new Date();
        const nowStr = toDateStr(now);
        const dayIdx = days.findIndex(d => toDateStr(d) === nowStr);
        if (dayIdx < 0) return null;

        const h = now.getHours();
        const m = now.getMinutes();
        if (h < START_H || h >= END_H) return null;

        const topPx = (h - START_H + m / 60) * HOUR_H;
        const nCols = days.length;
        // coluna de horas (60px) + posição da coluna do dia
        const leftPct = ((dayIdx / nCols) * 100);
        const widthPct = (1 / nCols * 100);

        const line = el('div', 'agenda-now-line');
        line.id = 'now-line';
        line.style.cssText = `
            top:${topPx}px;
            left:calc(60px + ${leftPct}%);
            width:calc(${widthPct}% - 6px);
            position:absolute;
        `;
        return line;
    }

    // ── Mês ──────────────────────────────────────────────────
    function buildMonthView() {
        const wrap = el('div', '');
        const grid = el('div', 'agenda-month');

        // cabeçalho dos dias da semana
        WEEKDAYS.forEach(wd => {
            const hdr = el('div', 'agenda-month__weekday');
            hdr.textContent = wd;
            grid.appendChild(hdr);
        });

        const cells = getMonthCells(state.anchor);
        const today = toDateStr(new Date());

        cells.forEach(({ date, thisMonth }) => {
            const cell = el('div', 'agenda-month__cell');
            if (!thisMonth) cell.classList.add('other-month');
            if (toDateStr(date) === today) cell.classList.add('is-today');

            const dayNum = el('span', 'cell-day');
            dayNum.textContent = date.getDate();
            cell.appendChild(dayNum);

            // Eventos do dia
            const dayEvents = state.events.filter(e => e.date === toDateStr(date)).slice(0, 3);
            dayEvents.forEach(ev => {
                const badge = el('span', `cell-event${ev.status === 'pending' ? ' is-pending' : ''}`);
                badge.textContent = `${ev.start} ${ev.customer || ev.title || ''}`;
                cell.appendChild(badge);
            });

            const extra = state.events.filter(e => e.date === toDateStr(date)).length - 3;
            if (extra > 0) {
                const more = el('span', 'cell-event');
                more.style.cssText = 'background:var(--neutral);color:var(--ink-soft);';
                more.textContent = `+${extra} mais`;
                cell.appendChild(more);
            }

            cell.addEventListener('click', () => {
                state.view = 'day';
                state.anchor = new Date(date);
                rerender();
            });

            grid.appendChild(cell);
        });

        wrap.appendChild(grid);
        return wrap;
    }

    // ── Helpers de datas ──────────────────────────────────────
    function getDays() {
        if (state.view === 'day') return [new Date(state.anchor)];
        const { start } = weekRange(state.anchor);
        return Array.from({ length: 7 }, (_, i) => {
            const d = new Date(start);
            d.setDate(d.getDate() + i);
            return d;
        });
    }

    function weekRange(ref) {
        const start = new Date(ref);
        start.setDate(start.getDate() - start.getDay()); // domingo
        start.setHours(0,0,0,0);
        const end = new Date(start);
        end.setDate(end.getDate() + 6);
        return { start, end };
    }

    function getMonthCells(ref) {
        const year  = ref.getFullYear();
        const month = ref.getMonth();
        const first = new Date(year, month, 1);
        const last  = new Date(year, month + 1, 0);

        const cells = [];
        // dias do mês anterior para completar a primeira semana
        for (let i = 0; i < first.getDay(); i++) {
            const d = new Date(year, month, 1 - (first.getDay() - i));
            cells.push({ date: d, thisMonth: false });
        }
        // dias do mês
        for (let i = 1; i <= last.getDate(); i++) {
            cells.push({ date: new Date(year, month, i), thisMonth: true });
        }
        // dias do próximo mês para completar a última semana
        const remaining = 7 - (cells.length % 7);
        if (remaining < 7) {
            for (let i = 1; i <= remaining; i++) {
                cells.push({ date: new Date(year, month + 1, i), thisMonth: false });
            }
        }
        return cells;
    }

    function toDateStr(d) {
        return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
    }

    // ── Lógica de sobreposição ────────────────────────────────
    /**
     * Agrupa eventos em colunas para evitar sobreposição visual.
     * Retorna array de arrays (colunas).
     */
    function groupOverlapping(events) {
        if (!events.length) return [];

        const sorted = [...events].sort((a, b) => a.start.localeCompare(b.start));
        const columns = [];

        sorted.forEach(ev => {
            let placed = false;
            for (const col of columns) {
                const last = col[col.length - 1];
                // Se não sobrepõe com o último da coluna, adiciona
                if (last.end <= ev.start) {
                    col.push(ev);
                    placed = true;
                    break;
                }
            }
            if (!placed) columns.push([ev]);
        });

        return columns;
    }

    // ── Horários disponíveis (slot engine) ────────────────────
    /**
     * Calcula próximos horários disponíveis para um serviço.
     * @param {string} date       - 'YYYY-MM-DD'
     * @param {number} duration   - minutos
     * @param {Array}  booked     - [{start, end}] já agendados
     * @param {string} workStart  - 'HH:MM'
     * @param {string} workEnd    - 'HH:MM'
     * @param {number} interval   - intervalo entre slots em minutos (default = duration)
     * @returns {Array} slots disponíveis [{start, end}]
     */
    window.apprumoGetSlots = function(date, duration, booked, workStart, workEnd, interval) {
        interval = interval || duration;
        const slots = [];

        let cursor = timeToMin(workStart);
        const closeMin = timeToMin(workEnd);

        while (cursor + duration <= closeMin) {
            const slotEnd = cursor + duration;
            const startStr = minToTime(cursor);
            const endStr   = minToTime(slotEnd);

            // Verifica sobreposição com agendamentos existentes
            const overlap = booked.some(b => {
                const bs = timeToMin(b.start);
                const be = timeToMin(b.end);
                return cursor < be && slotEnd > bs;
            });

            if (!overlap) {
                slots.push({ start: startStr, end: endStr });
            }

            cursor += interval;
        }

        return slots;
    };

    function timeToMin(t) {
        const [h, m] = t.split(':').map(Number);
        return h * 60 + m;
    }
    function minToTime(m) {
        return `${String(Math.floor(m/60)).padStart(2,'0')}:${String(m%60).padStart(2,'0')}`;
    }

    // ── Now line updater ──────────────────────────────────────
    function scrollToNow(root) {
        const scroll = root.querySelector('#agenda-scroll');
        if (!scroll) return;
        const now = new Date();
        const h = now.getHours(), m = now.getMinutes();
        if (h < START_H) return;
        const topPx = (h - START_H + m / 60) * HOUR_H;
        // scroll para 2 horas antes do atual
        scroll.scrollTop = Math.max(0, topPx - HOUR_H * 2);
    }

    function startNowLine(root) {
        setInterval(() => {
            const line = root.querySelector('#now-line');
            if (!line) return;
            const now = new Date();
            const h = now.getHours(), m = now.getMinutes();
            if (h < START_H || h >= END_H) { line.style.display = 'none'; return; }
            const topPx = (h - START_H + m / 60) * HOUR_H;
            line.style.top = topPx + 'px';
        }, 30000); // atualiza a cada 30s
    }

    // ── Helpers DOM ───────────────────────────────────────────
    function el(tag, cls) {
        const e = document.createElement(tag);
        if (cls) e.className = cls;
        return e;
    }
    function btn(text, onClick) {
        const b = el('button', '');
        b.textContent = text;
        b.addEventListener('click', onClick);
        return b;
    }

    function rerender() {
        const root = document.getElementById('agenda-root');
        if (root) render(root);
        scrollToNow(root);
    }

    // ── Paginação de listas ───────────────────────────────────
    window.apprumoInitPagination = function(containerId, itemSelector, perPage) {
        perPage = perPage || 20;
        const container = document.getElementById(containerId);
        if (!container) return;

        const items = Array.from(container.querySelectorAll(itemSelector));
        let page = 1;

        const totalPages = Math.ceil(items.length / perPage);

        function showPage(p) {
            page = Math.max(1, Math.min(p, totalPages));
            const start = (page - 1) * perPage;
            const end   = start + perPage;

            items.forEach((item, i) => {
                item.style.display = (i >= start && i < end) ? '' : 'none';
            });

            // Atualiza paginação
            const pag = container.parentNode.querySelector('.pagination');
            if (pag) renderPagination(pag, page, totalPages, showPage);
        }

        // Injeta paginação
        if (totalPages > 1) {
            const pag = el('div', 'pagination');
            container.parentNode.insertBefore(pag, container.nextSibling);
            renderPagination(pag, page, totalPages, showPage);
        }

        showPage(1);
    };

    function renderPagination(pag, page, total, onPage) {
        pag.innerHTML = '';

        const prevBtn = el('button', 'pagination__btn');
        prevBtn.textContent = '← Anterior';
        prevBtn.disabled = page <= 1;
        prevBtn.addEventListener('click', () => onPage(page - 1));
        pag.appendChild(prevBtn);

        // Números de página
        const range = pageRange(page, total);
        range.forEach(p => {
            if (p === '...') {
                const sp = el('span', 'pagination__info');
                sp.textContent = '…';
                pag.appendChild(sp);
            } else {
                const pb = el('button', 'pagination__btn' + (p === page ? ' is-active' : ''));
                pb.textContent = p;
                pb.addEventListener('click', () => onPage(p));
                pag.appendChild(pb);
            }
        });

        const info = el('span', 'pagination__info');
        info.textContent = `${page} / ${total}`;
        pag.appendChild(info);

        const nextBtn = el('button', 'pagination__btn');
        nextBtn.textContent = 'Próxima →';
        nextBtn.disabled = page >= total;
        nextBtn.addEventListener('click', () => onPage(page + 1));
        pag.appendChild(nextBtn);
    }

    function pageRange(current, total) {
        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
        const pages = [1];
        if (current > 3) pages.push('...');
        for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) {
            pages.push(i);
        }
        if (current < total - 2) pages.push('...');
        pages.push(total);
        return pages;
    }

    // ── Busca rápida em listas ────────────────────────────────
    window.apprumoInitSearch = function(inputId, containerId, itemSelector, searchAttr) {
        const input     = document.getElementById(inputId);
        const container = document.getElementById(containerId);
        if (!input || !container) return;

        input.addEventListener('input', () => {
            const q = input.value.trim().toLowerCase();
            const items = container.querySelectorAll(itemSelector);
            items.forEach(item => {
                const text = (item.dataset[searchAttr] || item.textContent || '').toLowerCase();
                item.style.display = text.includes(q) ? '' : 'none';
            });
        });
    };

    // ── Retorno automático (badge e cálculo) ──────────────────
    window.apprumoReturnBadge = function(returnDays, appointmentDate) {
        if (!returnDays || !appointmentDate) return null;
        const base = new Date(appointmentDate);
        const due  = new Date(base);
        due.setDate(due.getDate() + returnDays);

        const now  = new Date();
        const diff = Math.ceil((due - now) / 86400000);

        if (diff < 0) return { text: 'Retorno vencido', cls: 'is-danger' };
        if (diff === 0) return { text: 'Retorno hoje!', cls: 'is-warning' };
        return { text: `Retorno em ${diff}d`, cls: 'is-success' };
    };

    // ── Bootstrap ─────────────────────────────────────────────
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
