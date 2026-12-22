<?php if (!isset($shop)) { http_response_code(404); exit; } ?>
<footer class="footer">
    <nav class="footer-links" aria-label="Ссылки в подвале">
        <a href="/">Главная</a>
        <a href="/staty">Статьи</a>
        <a href="/contact">Контакты</a>
        <a href="/subscription">Подписка и тарифы</a>
        <a href="/offer">Публичная оферта</a>
        <a href="/privacy">Политика обработки персональных данных</a>
    </nav>
    <nav class="footer-channels" aria-labelledby="footer-channels-title">
        <span id="footer-channels-title">Наши каналы</span>
        <a href="https://www.youtube.com/@otoplenies" target="_blank" rel="noopener">
            <svg width="30" height="22" viewBox="0 0 30 22" aria-hidden="true">
                <path fill="#ff0033" d="M29.4 4.1a3.8 3.8 0 0 0-2.7-2.7C24.4.8 15 .8 15 .8s-9.4 0-11.7.6A3.8 3.8 0 0 0 .6 4.1C0 6.4 0 11 0 11s0 4.6.6 6.9a3.8 3.8 0 0 0 2.7 2.7c2.3.6 11.7.6 11.7.6s9.4 0 11.7-.6a3.8 3.8 0 0 0 2.7-2.7C30 15.6 30 11 30 11s0-4.6-.6-6.9Z"/>
                <path fill="#fff" d="M12 6.5 20 11l-8 4.5Z"/>
            </svg>
            YouTube
        </a>
        <a href="https://rutube.ru/channel/39967549/" target="_blank" rel="noopener">
            <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true">
                <rect width="26" height="26" rx="6" fill="#14191f"/>
                <path fill="#fff" fill-rule="evenodd" d="M5 7h12q4 0 4 4v1.5q0 3.5-4 3.5l4.5 4h-5l-4.2-4H8.5v4H5Zm3.5 3v3h8q1 0 1-1v-1q0-1-1-1Z"/>
                <circle cx="23" cy="3" r="3" fill="#f41240"/>
            </svg>
            RUTUBE
        </a>
    </nav>
    <address>
        <span><?= $shop['seller'] ?></span>
        <span>ИНН <?= $shop['inn'] ?></span>
        <a href="mailto:<?= $shop['email'] ?>"><?= $shop['email'] ?></a>
    </address>
</footer>
<script defer src="<?= siteAssetUrl('/js/cookie-notice.js') ?>"></script>
