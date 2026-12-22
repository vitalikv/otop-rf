<?php if (!isset($shop)) { http_response_code(404); exit; } ?>
<section class="site-intro site-panel">
    <div>
        <h1>Подписка на <span>«Тёплый пол 3D»</span></h1>
        <p>Нарисуйте план помещения, проложите трубы и рассчитайте их длину бесплатно. Посмотреть результат в 3D можно без регистрации.</p>
        <p>С подпиской вы сможете <strong>сохранять до четырёх проектов</strong>, открывать их для доработки и создавать собственную сетку для укладки труб.</p>
        <a class="site-action" href="/calculator/warm_floor">Открыть калькулятор <span aria-hidden="true">→</span></a>
    </div>
    <img src="/img/floor-plan.svg" width="460" height="330" alt="Пример плана тёплого пола с двумя контурами укладки труб">
</section>

<section class="shop-prices site-panel" aria-labelledby="tariffs">
    <h2 id="tariffs" class="section-heading">
        <svg aria-hidden="true"><use href="/img/section-icons.svg#payment"/></svg>
        Стоимость подписки
    </h2>
    <p>Набор функций одинаковый для всех сроков. Оплата разовая, без автопродления и повторных списаний.</p>
    <dl>
        <?php foreach ($shop['prices'] as $days => $price): ?>
            <div>
                <dt><?= $days ?> дней</dt>
                <dd><?= $price ?>&nbsp;₽</dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<div class="shop-details">
    <section class="site-panel">
        <h2 class="section-heading">
            <svg aria-hidden="true"><use href="/img/section-icons.svg#steps"/></svg>
            Как подключить подписку
        </h2>
        <ol>
            <li>В <a href="/calculator/warm_floor">калькуляторе</a> откройте «Меню» → «Учетная запись». Войдите или зарегистрируйтесь и подтвердите почту по ссылке из письма.</li>
            <li>Ознакомьтесь с <a href="/offer">публичной офертой</a>. Нажмите на нужный срок в учётной записи и оплатите заказ на странице платёжного сервиса. Оплата означает принятие оферты.</li>
            <li>После подтверждения оплаты подписка активируется автоматически, обычно за 1–10 минут. Войдите снова в тот же аккаунт, чтобы увидеть оставшиеся дни.</li>
        </ol>
    </section>
    <section class="site-panel">
        <h2 class="section-heading">
            <svg aria-hidden="true"><use href="/img/section-icons.svg#calendar"/></svg>
            Срок доступа
        </h2>
        <p>Срок идёт с момента активации. Когда он закончится, можно продолжать расчёты бесплатно. Чтобы снова открывать сохранённые проекты, оформите подписку в том же аккаунте.</p>
        <p>Если доступ не появился, напишите на <a href="mailto:<?= $shop['email'] ?>"><?= $shop['email'] ?></a>. Укажите почту аккаунта, дату и сумму платежа.</p>
    </section>
</div>
