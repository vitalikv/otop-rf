<?php
require_once __DIR__.'/metrikaYa.php';

$navLabel = 'Разделы сайта';
$navLinks = [
    '' => 'Главная',
    'teoriy' => 'Теория',
    'proekt' => 'Проектирование',
    'montag' => 'Монтаж',
    'zapusk' => 'Запуск',
    'staty' => 'Статьи',
    'contact' => 'Контакты',
    'subscription' => 'Тарифы',
];
$navCurrent = explode('/', $shopPage, 2)[0];
$showMenuButton = true;
require __DIR__.'/header.php';

if ($ad_enter === 'yes') {
    require_once __DIR__.'/../page/components/admin/panel.php';
}
