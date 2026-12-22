(function () {
    // Уведомление на всём сайте. Для отключения замените true на false.
    const enabled = true;
    const days = 365;
    const cookie = 'otop_cookie_notice=1';

    function accepted() {
        try {
            return document.cookie.split(';').some(item => item.trim() === cookie);
        } catch {
            return false;
        }
    }

    if (!enabled || accepted() || document.getElementById('cookie-notice')) return;

    const notice = document.createElement('aside');
    notice.id = 'cookie-notice';
    notice.lang = 'ru';
    notice.setAttribute('aria-label', 'Использование cookie');
    notice.innerHTML = `
        <div>
            Наш сайт использует файлы cookie. Подробнее — в&nbsp;<a href="/privacy#cookies" target="_blank" rel="noopener">политике</a>.
            Запретить сохранение cookie вы можете в настройках браузера.
        </div>
        <button type="button">Принять</button>
        <style>
            #cookie-notice {
                box-sizing: border-box;
                position: fixed;
                z-index: 1100;
                left: 0;
                right: 0;
                bottom: max(12px, env(safe-area-inset-bottom));
                width: fit-content;
                max-width: min(630px, 100% - 24px);
                margin: 0 auto;
                display: flex;
                align-items: center;
                gap: 20px;
                padding: 14px 18px;
                background: #fff;
                color: #334e65;
                border: 1px solid #d5e0eb;
                border-radius: 12px;
                box-shadow: 0 4px 24px #19375326;
                font: 15px/1.45 Arial, sans-serif;
            }
            .site > #cookie-notice { position: sticky; margin: 12px auto; }
            #cookie-notice a { color: #1c649f; text-decoration: underline; text-underline-offset: 3px; }
            #cookie-notice a:hover { color: #ac490e; }
            #cookie-notice button {
                padding: 0 22px;
                min-height: 44px;
                border: 0;
                border-radius: 6px;
                background: #1c649f;
                color: #fff;
                font: bold 15px Arial, sans-serif;
                cursor: pointer;
            }
            #cookie-notice button:hover { background: #144f80; }
            #cookie-notice :focus-visible { outline: 3px solid #e78332; outline-offset: 3px; }
            /* Пока видна плашка, оставляем место для меню, панелей и формы входа. */
            .frame ~ #cookie-notice { bottom: 96px; }
            noindex > .background_main_menu > .modal_wrap { bottom: var(--cookie-space, 98px); }
            @media (max-height: 760px) {
                .wf-modal-overlay { padding-bottom: var(--cookie-space, 98px); }
                .wf-auth-modal { max-height: calc(100% - 16px); overflow-y: auto; }
            }
            @media (max-width: 640px) and (min-height: 480px), (max-width: 440px) {
                body { --cookie-space: 190px; }
                #cookie-notice { flex-direction: column; padding: 14px; gap: 10px; font-size: 14px; }
                #cookie-notice button { width: 100%; }
            }
            @media (min-width: 441px) and (max-height: 479px) {
                #cookie-notice { padding: 8px 12px; gap: 12px; font-size: 13px; }
            }
            @media print { #cookie-notice { display: none; } }
        </style>
    `;

    // В редакторах не передаём нажатия сцене.
    if (document.currentScript.hasAttribute('data-editor')) {
        const events = ['pointerdown', 'pointerup', 'mousedown', 'mouseup', 'touchstart', 'touchend',
            'click', 'dblclick', 'wheel', 'keydown', 'keyup'];
        for (const type of events) {
            notice.addEventListener(type, event => event.stopPropagation());
        }
    }

    // Уведомление можно принять и во вкладке с политикой.
    const channel = 'BroadcastChannel' in window ? new BroadcastChannel(notice.id) : null;

    function dismiss() {
        notice.remove();
        if (channel) channel.close();
        window.removeEventListener('pageshow', checkOtherTab);
    }

    function checkOtherTab() {
        if (accepted()) dismiss();
    }

    notice.querySelector('button').addEventListener('click', () => {
        try {
            const secure = location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = `${cookie}; Max-Age=${days * 86400}; Path=/; SameSite=Lax${secure}`;
            if (channel) channel.postMessage('accepted');
        } catch {
            // Если браузер запретил cookie, закрываем уведомление только на этой странице.
        }
        dismiss();
    });
    if (channel) channel.onmessage = checkOtherTab;
    window.addEventListener('pageshow', checkOtherTab);

    const footer = document.querySelector('.site > .footer');
    if (footer) footer.before(notice);
    else document.body.append(notice);
})();
