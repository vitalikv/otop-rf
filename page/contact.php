<link rel="stylesheet" href="<?= siteAssetUrl('/css/contact.css') ?>">
<script defer src="<?= siteAssetUrl('/js/contact.js') ?>"></script>

<div class="infotext contact-layout">
    <div class="site-panel">
        <h1><?= $cont['h1'] ?></h1>
        <p>По вопросам подписки на «Тёплый пол 3D» пишите на
            <a href="mailto:<?= $shop['email'] ?>"><?= $shop['email'] ?></a>.</p>
        <img src="/img/floor-plan.svg" width="460" height="330" alt="">
    </div>

    <form class="contact-form site-panel" method="post" action="/page/components/contact.php">
        <h2 class="section-heading">
            <svg aria-hidden="true"><use href="/img/section-icons.svg#mail"/></svg>
            Написать нам
        </h2>
        <div>
            <label for="contact-name">Ваше имя</label>
            <input id="contact-name" name="name" autocomplete="name" maxlength="100" required aria-describedby="contact-name-error">
            <div id="contact-name-error" class="contact-error" role="alert"></div>
        </div>
        <div>
            <label for="contact-mail">Ваш email</label>
            <input id="contact-mail" type="email" name="mail" autocomplete="email" maxlength="254" required aria-describedby="contact-mail-error">
            <div id="contact-mail-error" class="contact-error" role="alert"></div>
        </div>
        <div class="contact-message">
            <label for="contact-text">Сообщение</label>
            <textarea id="contact-text" name="text" data-max-length="5000" required aria-describedby="contact-text-error"></textarea>
            <div id="contact-text-error" class="contact-error" role="alert"></div>
        </div>
        <div hidden>
            <label>Оставьте это поле пустым <input name="website" tabindex="-1" autocomplete="off"></label>
        </div>
        <noscript>Для отправки формы включите JavaScript или напишите нам на электронную почту.</noscript>
        <div class="contact-actions">
            <button type="submit" class="site-action" disabled>Отправить <span aria-hidden="true">→</span></button>
            <div class="contact-status" role="status"></div>
        </div>
    </form>
    <div class="contact-success site-panel" role="status" tabindex="-1" hidden>
        <h2>Спасибо за обращение!</h2>
        <p>Ваше сообщение отправлено.</p>
    </div>
</div>
