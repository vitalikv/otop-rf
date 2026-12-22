<?php
// Публичные реквизиты. Укажите полные ФИО и город без префикса «г.».
$fullName = '';
$city = '';
$seller = trim('Самозанятый '.$fullName).($city !== '' ? ', г. '.$city : '');

return [
    'seller' => htmlspecialchars($seller, ENT_QUOTES, 'UTF-8'),
    'inn' => '693300169800',
    'email' => 'otoplenie-doma-1@mail.ru',
    // Дни => рубли. При изменении тарифов сверить с окном оплаты в gl/tw5.js.
    'prices' => [30 => 300, 60 => 550, 90 => 750],
];
