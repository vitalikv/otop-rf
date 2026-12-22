<?php
$pages = [
    'subscription' => [
        'link' => 'Тарифы',
        'title' => 'Подписка и тарифы',
        'description' => 'Возможности калькулятора «Тёплый пол 3D», цены на 30, 60 и 90 дней, порядок оплаты, активации и возврата.',
    ],
    'offer' => [
        'link' => 'Оферта',
        'title' => 'Публичная оферта',
        'description' => 'Условия предоставления доступа к платным функциям калькулятора «Тёплый пол 3D», порядок оплаты и возврата средств.',
    ],
    'privacy' => [
        'link' => 'Персональные данные',
        'title' => 'Политика обработки персональных данных',
        'description' => 'Как сайт обрабатывает и защищает данные посетителей и пользователей калькулятора и как обратиться к оператору.',
    ],
];
if (!isset($shop, $shopPage, $pages[$shopPage])) {
    http_response_code(404);
    exit;
}
$current = $pages[$shopPage];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $current['title'] ?> | Тёплый пол 3D</title>
    <meta name="description" content="<?= $current['description'] ?>">
    <link rel="icon" href="/img/favicon.ico">
    <link rel="stylesheet" href="<?= siteAssetUrl('/css/reset.css') ?>">
    <link rel="stylesheet" href="<?= siteAssetUrl('/css/style.css') ?>">
    <link rel="stylesheet" href="<?= siteAssetUrl('/css/shop.css') ?>">
</head>
<body class="site">
    <?php
    $navLabel = 'Подписка и документы';
    $navLinks = array_map(function ($page) { return $page['link']; }, $pages);
    $navCurrent = $shopPage;
    $showMenuButton = false;
    require __DIR__.'/../include/header.php';
    ?>
    <main class="site-width">
        <?php require __DIR__.'/../page/'.$shopPage.'.php'; ?>
    </main>
    <?php require __DIR__.'/../include/footer.php'; ?>
</body>
</html>
