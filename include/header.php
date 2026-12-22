<?php if (!isset($navLabel, $navLinks, $navCurrent, $showMenuButton)) { http_response_code(404); exit; } ?>
<header class="site-header">
    <div class="site-width">
        <a class="site-home" href="/" title="Видеоуроки — как сделать отопление в доме">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 16 18 3l16 13M6 17v14h24V17"/>
                <path d="M11 25c4-5-3-5 1-10m6 10c4-5-3-5 1-10m6 10c4-5-3-5 1-10" stroke="#dc651d"/>
            </svg>
            Отопление своими руками
        </a>
        <?php if ($showMenuButton): ?>
            <button type="button" class="menu-toggle" aria-controls="main-nav" aria-expanded="false" aria-label="Меню" hidden>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M3 5h18M3 12h18M3 19h18"/>
                </svg>
            </button>
            <script>
                const menuToggle = document.querySelector('.menu-toggle');
                menuToggle.hidden = false;
                menuToggle.addEventListener('click', function () {
                    this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') !== 'true');
                });
            </script>
        <?php endif; ?>
        <nav id="main-nav" aria-label="<?= $navLabel ?>">
            <?php foreach ($navLinks as $slug => $label): ?>
                <a href="/<?= $slug ?>"<?= $slug === $navCurrent ? ' aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
