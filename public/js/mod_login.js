/**
 * MOD Plugin - Login Page Enhancement Script
 */
(function () {
    'use strict';

    function esc(str) {
        const d = document.createElement('div');
        d.textContent = str == null ? '' : String(str);
        return d.innerHTML;
    }

    function getConfig() {
        const el = document.getElementById('mod-login-config');
        if (!el) {
            return {};
        }
        try {
            return JSON.parse(el.getAttribute('data-config') || '{}');
        } catch (e) {
            return {};
        }
    }

    function applyClasses(cfg) {
        const classes = (cfg.classes || '').split(' ').filter(Boolean);
        if (!classes.length) {
            return;
        }
        classes.forEach(function (cls) {
            document.documentElement.classList.add(cls);
            document.body.classList.add(cls);
        });
        ['.welcome-anonymous', '.page-anonymous'].forEach(function (sel) {
            const container = document.querySelector(sel);
            if (container) {
                classes.forEach(function (cls) {
                    container.classList.add(cls);
                });
            }
        });
    }

    function setupVideoBackground(videoUrl) {
        if (!videoUrl || !/^(https?:\/\/|\/)/i.test(videoUrl)) {
            return;
        }
        if (document.querySelector('video.mod-background-video')) {
            return;
        }
        const video = document.createElement('video');
        video.className = 'mod-background-video';
        video.autoplay = true;
        video.loop = true;
        video.muted = true;
        video.playsInline = true;
        video.style.cssText = 'position:fixed;top:50%;left:50%;min-width:100%;min-height:100%;width:auto;height:auto;transform:translate(-50%,-50%);z-index:-2;object-fit:cover;';

        const source = document.createElement('source');
        source.src = videoUrl;
        source.type = 'video/mp4';
        video.appendChild(source);
        document.body.insertBefore(video, document.body.firstChild);
        video.play().catch(function () {});
    }
    function setupLogoAndAttribution(cfg) {
        const logoContainer = document.querySelector('.card-body .text-center');
        const cardHeader = document.querySelector('.col-md-5 .card-header');
        if (logoContainer) {
            logoContainer.style.display = 'none';
        }
        if (cardHeader) {
            const logoSpan = document.createElement('span');
            logoSpan.className = 'glpi-logo mb-4';
            logoSpan.title = 'GLPI';
            const h2 = cardHeader.querySelector('h2');
            if (h2) {
                cardHeader.insertBefore(logoSpan, h2);
            } else {
                cardHeader.appendChild(logoSpan);
            }
            cardHeader.style.cssText = 'display:block;text-align:center;padding:20px 0;background:transparent;';
        }

        if (cfg.attribution) {
            const formPanel = document.querySelector('.col-md-5');
            if (formPanel) {
                const attrDiv = document.createElement('div');
                attrDiv.className = 'mod-attribution';
                attrDiv.style.cssText = 'text-align:center;margin-top:20px;padding-top:20px;border-top:1px solid rgba(0,0,0,0.08);font-size:12px;color:#666;';
                attrDiv.textContent = cfg.attribution;
                formPanel.appendChild(attrDiv);
            }
        }
    }

    function buildListSection(title, color, iconHex, rawText, emptyMsg, delay) {
        const items = (rawText || '').split('\n').map(function (s) { return s.trim(); }).filter(Boolean);
        let html = '<div class="mod-fade-in" style="background:#ffffff;padding:0;animation-delay:' + delay + ';opacity:0;">' +
            '<div style="display:flex;align-items:center;gap:12px;padding:16px 0;border-bottom:1px solid #e5e7eb;">' +
            '<div style="width:32px;height:32px;background:' + color + ';border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;">' + iconHex + '</div>' +
            '<h3 style="color:#1a1a1a;font-size:15px;font-weight:600;margin:0;">' + esc(title) + '</h3></div>' +
            '<div style="padding:12px 0;max-height:180px;overflow-y:auto;">';

        if (items.length) {
            html += '<div style="display:flex;flex-direction:column;">';
            items.forEach(function (item) {
                html += '<div style="padding:12px 0;border-bottom:1px solid #f3f4f6;"><div style="display:flex;align-items:start;gap:10px;">' +
                    '<div style="width:5px;height:5px;background:' + color + ';border-radius:50%;margin-top:5px;flex-shrink:0;"></div>' +
                    '<p style="color:#374151;font-size:13px;margin:0;line-height:1.5;">' + esc(item) + '</p></div></div>';
            });
            html += '</div>';
        } else {
            html += '<p style="color:#9ca3af;font-size:13px;text-align:center;font-style:italic;padding:16px 0;">' + esc(emptyMsg) + '</p>';
        }
        html += '</div></div>';
        return html;
    }

    function setupInteractivePanel(cfg) {
        const panel = document.querySelector('.col-auto');
        if (!panel) {
            return;
        }

        if (cfg.panelImageUrl && /^(https?:\/\/|\/)/i.test(cfg.panelImageUrl)) {
            const safeUrl = cfg.panelImageUrl.replace(/["'()\\]/g, '');
            panel.style.setProperty('background-image', 'url("' + safeUrl + '")', 'important');
            panel.style.setProperty('background-size', 'cover', 'important');
            panel.style.setProperty('background-position', 'center', 'important');
            panel.style.setProperty('background-repeat', 'no-repeat', 'important');
            panel.style.setProperty('background-color', 'transparent', 'important');
            panel.setAttribute('data-panel-image', 'true');
            return;
        }

        if (cfg.panelEnabled !== '1') {
            return;
        }

        const styleEl = document.createElement('style');
        styleEl.textContent = '@keyframes fadeInUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}.mod-fade-in{animation:fadeInUp 0.6s ease-out forwards}';
        document.head.appendChild(styleEl);

        let html = '<div class="mod-interactive-panel" style="padding:35px 30px;height:100%;width:100%;display:flex !important;flex-direction:column;justify-content:flex-start;background:#ffffff;overflow-y:auto;">' +
            '<div class="mod-panel-header mod-fade-in" style="margin-bottom:30px;opacity:0;">' +
            '<h2 style="color:#1a1a1a;font-size:28px;font-weight:700;margin:0 0 8px 0;letter-spacing:-0.5px;">' + esc(cfg.panelTitle) + '</h2>' +
            '<p style="color:#6b7280;font-size:14px;line-height:1.5;margin:0;">' + esc(cfg.panelMessage) + '</p>' +
            '</div><div class="mod-panel-grid" style="display:flex;flex-direction:column;gap:20px;">';

        if (cfg.showCountdown === '1' && cfg.countdownDate) {
            html += '<div class="mod-fade-in" style="background:#ffffff;padding:0;animation-delay:0.1s;opacity:0;border-bottom:1px solid #e5e7eb;">' +
                '<div style="display:flex;align-items:center;gap:12px;padding:16px 0;border-bottom:1px solid #e5e7eb;">' +
                '<div style="width:32px;height:32px;background:#3b82f6;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;">&#9200;</div>' +
                '<h3 style="color:#1a1a1a;font-size:15px;font-weight:600;margin:0;">' + esc(cfg.countdownText) + '</h3>' +
                '</div><div id="countdown-timer" style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;padding:16px 0;text-align:center;"></div></div>';
        }
        if (cfg.showNotifications === '1') {
            html += buildListSection('Notificacoes', '#ef4444', '&#128276;', cfg.notifications, 'Nenhuma notificacao', '0.2s');
        }
        if (cfg.showEvents === '1') {
            html += buildListSection('Proximos Eventos', '#8b5cf6', '&#128197;', cfg.events, 'Nenhum evento agendado', '0.3s');
        }
        html += '</div></div>';
        panel.innerHTML = html;

        setTimeout(function () {
            panel.querySelectorAll('.mod-fade-in').forEach(function (el, idx) {
                setTimeout(function () { el.style.opacity = '1'; }, idx * 100);
            });
        }, 100);

        if (cfg.showCountdown === '1' && cfg.countdownDate) {
            startCountdown(cfg.countdownDate);
        }
    }

    function startCountdown(dateStr) {
        const el = document.getElementById('countdown-timer');
        if (!el) return;
        const target = new Date(dateStr).getTime();
        const box = function (v, l) {
            return '<div style="background:#f0f9ff;border-radius:8px;padding:12px 6px;border:1px solid #e0f2fe;">' +
                '<div style="font-size:20px;font-weight:700;color:#3b82f6;margin-bottom:2px;">' + (v < 10 ? '0' + v : v) + '</div>' +
                '<div style="font-size:10px;color:#64748b;font-weight:500;text-transform:uppercase;">' + l + '</div></div>';
        };
        const tick = function () {
            const dist = target - Date.now();
            if (isNaN(dist) || dist !== Math.abs(dist)) {
                el.innerHTML = '<div style="grid-column:1/-1;color:#3b82f6;font-size:14px;font-weight:600;padding:8px 0;text-align:center;">&#127881; Evento Iniciado!</div>';
                return;
            }
            el.innerHTML = box(Math.floor(dist / 86400000), 'Dias') +
                box(Math.floor((dist % 86400000) / 3600000), 'Horas') +
                box(Math.floor((dist % 3600000) / 60000), 'Min') +
                box(Math.floor((dist % 60000) / 1000), 'Seg');
        };
        tick();
        setInterval(tick, 1000);
    }

    function init() {
        const cfg = getConfig();
        applyClasses(cfg);
        setupVideoBackground(cfg.videoUrl);
        setupLogoAndAttribution(cfg);
        setupInteractivePanel(cfg);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

