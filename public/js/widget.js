/* DE Support Agent – Frontend Widget */
(function ($) {
    'use strict';

    const CFG = window.DESA || {};

    /* ── Icons (Feather subset as inline SVG strings) ── */
    const ICONS = {
        chat: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>`,
        close: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`,
        send: `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>`,
        home: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>`,
        faq: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
        bag: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>`,
        chevronDown: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>`,
        search: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>`,
        link: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>`,
        'message-circle': `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>`,
        'help-circle': `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
        'shopping-bag': `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>`,
    };

    function icon(name) {
        return ICONS[name] || ICONS['link'];
    }

    function timeStr() {
        const d = new Date();
        return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
    }

    function escHtml(str) {
        const d = document.createElement('div');
        d.appendChild(document.createTextNode(str));
        return d.innerHTML;
    }

    /* ── Session ID ─────────────────────────────────── */
    function getSessionId() {
        let sid = sessionStorage.getItem('desa_sid');
        if (!sid) {
            sid = 'desa_' + Math.random().toString(36).slice(2) + Date.now();
            sessionStorage.setItem('desa_sid', sid);
        }
        return sid;
    }

    /* ── State ─────────────────────────────────────── */
    let isOpen    = false;
    let activeTab = 'home';
    let widgetData = { faqs: [], products: [], quick_links: [] };
    const sessionId = getSessionId();

    /* ── Apply brand color ─────────────────────────── */
    function applyBrandColor(color) {
        const root = document.getElementById('desa-widget-root');
        if (!root) return;
        root.style.setProperty('--desa-primary', color);
        // Darken for hover
        root.style.setProperty('--desa-primary-dark', darkenHex(color, 15));
    }

    function darkenHex(hex, pct) {
        let r = parseInt(hex.slice(1,3),16);
        let g = parseInt(hex.slice(3,5),16);
        let b = parseInt(hex.slice(5,7),16);
        r = Math.max(0, Math.floor(r*(1-pct/100)));
        g = Math.max(0, Math.floor(g*(1-pct/100)));
        b = Math.max(0, Math.floor(b*(1-pct/100)));
        return `rgb(${r},${g},${b})`;
    }

    /* ── Build HTML ────────────────────────────────── */
    function buildWidget() {
        const pos   = CFG.position || 'bottom-right';
        const title = CFG.title    || 'Support';

        const tabs = [];
        tabs.push(`<button class="desa-tab active" data-tab="home">${icon('home')}<span>Home</span></button>`);
        if (CFG.enable_chat     === '1') tabs.push(`<button class="desa-tab" data-tab="chat">${icon('chat')}<span>Chat</span></button>`);
        if (CFG.enable_faq      === '1') tabs.push(`<button class="desa-tab" data-tab="faq">${icon('faq')}<span>FAQ</span></button>`);
        if (CFG.enable_products === '1') tabs.push(`<button class="desa-tab" data-tab="products">${icon('bag')}<span>Products</span></button>`);

        const html = `
        <button id="desa-fab" class="${pos}" title="Open Support">
            ${icon('chat')}
            <span id="desa-badge"></span>
        </button>
        <div id="desa-popup" class="${pos}">
            <div id="desa-header">
                <div id="desa-header-avatar">🤖</div>
                <div id="desa-header-info">
                    <div id="desa-header-title">${escHtml(title)}</div>
                    <div id="desa-header-subtitle">We typically reply instantly</div>
                </div>
                <button id="desa-close-btn">${icon('close')}</button>
            </div>
            <div id="desa-tabs">${tabs.join('')}</div>

            <!-- HOME -->
            <div class="desa-panel active" id="panel-home">
                <div class="desa-welcome-card">
                    <h3>👋 Hello there!</h3>
                    <p>${escHtml(CFG.welcome || 'How can we help you today?')}</p>
                </div>
                <div class="desa-quick-links-grid" id="desa-ql-grid">
                    <div style="text-align:center;padding:20px;color:#94a3b8;grid-column:1/-1;font-size:13px">Loading…</div>
                </div>
            </div>

            <!-- CHAT -->
            <div class="desa-panel" id="panel-chat">
                <div id="desa-messages">
                    <div class="desa-msg assistant">
                        <div class="desa-msg-bubble">${escHtml(CFG.welcome || 'Hi! How can I help you?')}</div>
                        <div class="desa-msg-time">${timeStr()}</div>
                    </div>
                    <div id="desa-typing" class="desa-msg assistant">
                        <div class="desa-typing-dots"><span></span><span></span><span></span></div>
                    </div>
                </div>
                <div id="desa-chat-form">
                    <textarea id="desa-input" rows="1"
                        placeholder="${escHtml(CFG.placeholder || 'Type your message...')}"
                        autocomplete="off"></textarea>
                    <button id="desa-send-btn">${icon('send')}</button>
                </div>
            </div>

            <!-- FAQ -->
            <div class="desa-panel" id="panel-faq">
                <div class="desa-faq-search">
                    <input type="text" id="desa-faq-search" placeholder="${icon('search')} Search FAQs…">
                </div>
                <div class="desa-faq-list" id="desa-faq-list">
                    <div class="desa-faq-empty">Loading FAQs…</div>
                </div>
            </div>

            <!-- PRODUCTS -->
            <div class="desa-panel" id="panel-products">
                <div class="desa-product-grid" id="desa-product-grid">
                    <div style="text-align:center;padding:32px;color:#94a3b8;grid-column:1/-1;font-size:13px">Loading…</div>
                </div>
            </div>
        </div>`;

        document.getElementById('desa-widget-root').innerHTML = html;

        if (CFG.brand_color) applyBrandColor(CFG.brand_color);
        bindEvents();
        loadWidgetData();
    }

    /* ── Load data from server ─────────────────────── */
    function loadWidgetData() {
        $.post(CFG.ajax_url, { action: 'desa_get_widget_data', nonce: CFG.nonce }, function(res) {
            if (res.success) {
                widgetData = res.data;
                renderQuickLinks(widgetData.quick_links);
                renderFaqs(widgetData.faqs);
                renderProducts(widgetData.products);
            }
        }, 'json');
    }

    /* ── Render Quick Links ────────────────────────── */
    function renderQuickLinks(links) {
        const grid = document.getElementById('desa-ql-grid');
        if (!grid) return;
        if (!links || !links.length) {
            grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;color:#94a3b8;font-size:13px;padding:20px">No quick links configured.</div>';
            return;
        }
        grid.innerHTML = links.map(l => {
            const ic = icon(l.icon || 'link');
            const action = l.link_type === 'url'
                ? `onclick="window.open('${escHtml(l.link_value)}','_blank')" `
                : `data-goto-tab="${escHtml(l.link_value)}" `;
            return `<button class="desa-quick-link-btn" ${action}>
                <span class="desa-quick-link-icon">${ic}</span>
                ${escHtml(l.label)}
            </button>`;
        }).join('');
    }

    /* ── Render FAQs ───────────────────────────────── */
    function renderFaqs(faqs, filter = '') {
        const list = document.getElementById('desa-faq-list');
        if (!list) return;
        const filtered = filter
            ? faqs.filter(f =>
                f.question.toLowerCase().includes(filter) ||
                f.answer.toLowerCase().includes(filter))
            : faqs;

        if (!filtered.length) {
            list.innerHTML = `<div class="desa-faq-empty">${filter ? 'No results found.' : 'No FAQs yet.'}</div>`;
            return;
        }
        list.innerHTML = filtered.map(f => `
            <div class="desa-faq-item">
                <button class="desa-faq-q">
                    <span>${escHtml(f.question)}</span>
                    <span class="desa-faq-chevron">${icon('chevronDown')}</span>
                </button>
                <div class="desa-faq-a">${escHtml(f.answer)}</div>
            </div>`).join('');
    }

    /* ── Render Products ───────────────────────────── */
    function renderProducts(products) {
        const grid = document.getElementById('desa-product-grid');
        if (!grid) return;
        if (!products || !products.length) {
            grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;color:#94a3b8;font-size:13px;padding:32px">No products showcased yet.</div>';
            return;
        }
        grid.innerHTML = products.map(p => {
            const img = p.image_url
                ? `<div class="desa-product-img"><img src="${escHtml(p.image_url)}" alt="${escHtml(p.title)}" loading="lazy"></div>`
                : `<div class="desa-product-img">📦</div>`;
            const badge = p.badge ? `<span class="desa-product-badge">${escHtml(p.badge)}</span>` : '';
            const price = p.price ? `<div class="desa-product-price">${escHtml(p.price)}</div>` : '';
            const btn   = p.product_url
                ? `<a class="desa-product-btn" href="${escHtml(p.product_url)}" target="_blank">View Product</a>`
                : '';
            return `<div class="desa-product-card">
                ${img}
                <div class="desa-product-body">
                    ${badge}
                    <div class="desa-product-title">${escHtml(p.title)}</div>
                    ${p.description ? `<div class="desa-product-desc">${escHtml(p.description)}</div>` : ''}
                    ${price}
                    ${btn}
                </div>
            </div>`;
        }).join('');
    }

    /* ── Bind Events ───────────────────────────────── */
    function bindEvents() {

        // FAB toggle
        $('#desa-fab').on('click', toggleWidget);
        $('#desa-close-btn').on('click', closeWidget);

        // Tabs
        $(document).on('click', '.desa-tab', function(){
            switchTab($(this).data('tab'));
        });

        // Quick link tab buttons
        $(document).on('click', '[data-goto-tab]', function(){
            const tab = $(this).data('goto-tab');
            switchTab(tab);
        });

        // Chat send
        $('#desa-send-btn').on('click', sendMessage);
        $('#desa-input').on('keydown', function(e){
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        // Auto-grow textarea
        $('#desa-input').on('input', function(){
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 100) + 'px';
        });

        // FAQ accordion
        $(document).on('click', '.desa-faq-q', function(){
            const item = $(this).closest('.desa-faq-item');
            item.toggleClass('open');
        });

        // FAQ search
        $(document).on('input', '#desa-faq-search', function(){
            renderFaqs(widgetData.faqs, $(this).val().toLowerCase().trim());
        });
    }

    /* ── Toggle widget ─────────────────────────────── */
    function toggleWidget() {
        isOpen ? closeWidget() : openWidget();
    }

    function openWidget() {
        isOpen = true;
        const $popup = $('#desa-popup');
        $popup.show();
        requestAnimationFrame(() => $popup.addClass('visible'));
        // Update FAB icon
        $('#desa-fab').html(icon('close') + '<span id="desa-badge" style="display:none"></span>');
    }

    function closeWidget() {
        isOpen = false;
        const $popup = $('#desa-popup');
        $popup.removeClass('visible');
        setTimeout(() => $popup.hide(), 200);
        $('#desa-fab').html(icon('chat') + '<span id="desa-badge" style="display:none"></span>');
    }

    /* ── Switch tab ────────────────────────────────── */
    function switchTab(tab) {
        activeTab = tab;
        $('.desa-tab').removeClass('active');
        $(`.desa-tab[data-tab="${tab}"]`).addClass('active');
        $('.desa-panel').removeClass('active');
        $(`#panel-${tab}`).addClass('active');
        if (tab === 'chat') $('#desa-input').focus();
    }

    /* ── Chat ──────────────────────────────────────── */
    function sendMessage() {
        const msg = $('#desa-input').val().trim();
        if (!msg) return;

        appendMessage('user', msg);
        $('#desa-input').val('').css('height','auto');
        showTyping(true);
        scrollChat();

        $.post(CFG.ajax_url, {
            action: 'desa_chat',
            nonce:  CFG.nonce,
            message: msg,
            session_id: sessionId,
        }, function(res) {
            showTyping(false);
            if (res.success) {
                appendMessage('assistant', res.data.message);
            } else {
                appendMessage('assistant', '⚠️ Sorry, I encountered an error. Please try again.');
            }
            scrollChat();
        }, 'json').fail(function(){
            showTyping(false);
            appendMessage('assistant', '⚠️ Connection error. Please check your internet and try again.');
            scrollChat();
        });
    }

    function appendMessage(role, text) {
        const html = `<div class="desa-msg ${role}">
            <div class="desa-msg-bubble">${escHtml(text)}</div>
            <div class="desa-msg-time">${timeStr()}</div>
        </div>`;
        $('#desa-typing').before(html);
    }

    function showTyping(show) {
        $('#desa-typing').toggle(show);
        scrollChat();
    }

    function scrollChat() {
        const el = document.getElementById('desa-messages');
        if (el) el.scrollTop = el.scrollHeight;
    }

    /* ── Init ──────────────────────────────────────── */
    $(function () {
        buildWidget();
    });

})(jQuery);
