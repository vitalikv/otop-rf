<?php
require_once __DIR__.'/../include/assets.php';
$shop = require __DIR__.'/../include/shop.php';

// Условия покупки доступны без авторизации и без записей в таблице page.
$shopPage = trim(explode('?', $_SERVER['REQUEST_URI'], 2)[0], '/');
if (in_array($shopPage, ['subscription', 'offer', 'privacy'], true)) {
    require __DIR__.'/shop.php';
    return;
}

require_once ($_SERVER['DOCUMENT_ROOT']."/include/bd.php");


// админ панель
if (!isset($_COOKIE['pass'])) { $ad_enter = 'no'; }
else { 
$val = $_COOKIE['pass'];
$sql = "SELECT * FROM users WHERE pass=:pass LIMIT 1";
$r = $db->prepare($sql);
$r->bindValue(':pass', $val);
$r->execute();
$user = $r->fetch(PDO::FETCH_ASSOC);
if($user['id']!=='') { $ad_enter = 'yes'; }
}
// админ панель


 
$url = $_SERVER['REQUEST_URI'];


// выбираем страницу по url, подставляем шаблон 
$sql = "SELECT * FROM page WHERE url='$url' LIMIT 1";
$r = $db->query($sql);
$page = $r->fetch(PDO::FETCH_ASSOC);
$pageTemplate = $page ? __DIR__.'/../page/'.$page['shablon'].'.php' : null;

if (!$pageTemplate || !is_file($pageTemplate)) {
    $page = false;
    $pageTemplate = __DIR__.'/../include/404.php';
    http_response_code(404);
    $cont = ['title' => 'Страница не найдена', 'descr' => 'Ошибка 404'];
} else {
    $id_tabl = $page['shablon'] === 'videos' ? 'videos' : 'page';
    $sql = "SELECT * FROM content_{$id_tabl} WHERE id_url={$page['id_url']} LIMIT 1";
    $r = $db->query($sql);
    $cont = $r->fetch(PDO::FETCH_ASSOC);
}
$videoEditor = $page && $page['shablon'] === 'videos' && ($_COOKIE['ad_panel'] ?? '') === 'yes';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $cont['title'] ?><?= $page && $page['shablon'] === 'videos' ? ' | Видео' : '' ?></title>
<link rel="icon" href="/img/favicon.ico">
<meta name="description" content="<?=$cont['descr']?>" />
<meta name='yandex-verification' content='75f0355671ff6bef' />
<meta name="google-site-verification" content="0Oe0BQaLHkPIGeyOd37evo7Z5lkknWfIiwCMQvRyx1M" />
<meta name="google-site-verification" content="rxPpncTZnV61lEll7tPg0YrpVma9frjPo2P0djQauvk" /> <? // youtube ?>
<link rel="stylesheet" href="<?= siteAssetUrl('/css/reset.css') ?>">
<link rel="stylesheet" href="<?= siteAssetUrl('/css/style.css') ?>">
<link rel="stylesheet" href="<?= siteAssetUrl('/css/content.css') ?>">
<?php if ($ad_enter === 'yes' || $videoEditor || ($page['shablon'] ?? '') === '3d'): ?>
<script src="<?= siteAssetUrl('/js/jquery.js') ?>"></script>
<?php endif; ?>
<?php if ($ad_enter === 'yes'): ?>
<script src="<?= siteAssetUrl('/js/cookie.js') ?>"></script>
<?php endif; ?>
</head>
<body class="site public-site">
    <?php require __DIR__.'/../include/block1.php'; ?>
    <main>
        <?php require $pageTemplate; ?>
    </main>
    <?php if ($page && in_array($page['shablon'], ['staty', 'schema', 'videos_1'], true)): ?>
        <dialog id="image-viewer" aria-label="Увеличенное изображение">
            <button type="button" aria-label="Закрыть">×</button>
            <img alt="">
        </dialog>
        <script src="<?= siteAssetUrl('/js/article-images.js') ?>"></script>
    <?php endif; ?>
    <?php require __DIR__.'/../include/block2.php'; ?>
</body>
</html>
