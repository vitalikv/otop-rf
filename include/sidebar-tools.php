<?php if (!isset($page)) { http_response_code(404); exit; } ?>
<?php if ($page['shablon'] !== 'videos'): ?>
<a href="/calculator/warm_floor" class="right_b_1 site-panel tool-card">
    <span class="section-heading">
        <svg viewBox="0 0 40 40" aria-hidden="true"><use href="/img/section-icons.svg#warm-floor"/></svg>
        <span>Программа <br>теплый пол</span>
    </span>
    <img src="/img/staty/prev/10.jpg" width="250" height="129" alt="">
</a>
<?php endif; ?>
<a href="https://engineering-plan.ru/" class="right_b_1 site-panel tool-card" target="_blank" rel="noopener">
    <span class="section-heading">
        <svg viewBox="0 0 40 40" aria-hidden="true"><use href="/img/section-icons.svg#house"/></svg>
        <span>Конструктор <br>загородного дома</span>
    </span>
    <img src="/img/staty/prev/eng-plan.jpg" width="358" height="279" alt="" loading="lazy">
</a>
