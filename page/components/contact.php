<?php
ini_set('display_errors', '0');
require_once __DIR__.'/../../include/contact-rate-limit.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function contactResponse(int $status, string $message, array $errors = []): void
{
    http_response_code($status);
    echo json_encode(['ok' => $status === 200, 'message' => $message, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

function contactField(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    contactResponse(405, 'Используйте форму обратной связи.');
}
if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site' || ($_POST['website'] ?? '') !== '') {
    contactResponse(403, 'Не удалось отправить сообщение. Проверьте форму и попробуйте ещё раз.');
}
if (($_SERVER['CONTENT_LENGTH'] ?? 0) > 65536) {
    contactResponse(413, 'Слишком большой объём данных. Сократите сообщение.');
}

$name = trim(contactField('name'), " \t");
$mail = trim(contactField('mail'), " \t");
$text = str_replace(["\r\n", "\r"], "\n", contactField('text'));
$errors = [];
if (!preg_match('/\A[^\p{C}]{1,100}\z/u', $name) || !preg_match('/\p{L}/u', $name)) {
    $errors['name'] = 'Укажите ваше имя длиной до 100 символов.';
}
if (strlen($mail) > 254 || preg_match('/[\x00-\x20\x7f]/', $mail) || !filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    $errors['mail'] = 'Укажите корректный адрес электронной почты.';
}
if (!preg_match('/\A.{1,5000}\z/us', $text) || !preg_match('/[^\p{Z}\p{C}]/u', $text)) {
    $errors['text'] = 'Напишите сообщение длиной до 5000 символов.';
}
if ($errors) {
    contactResponse(422, 'Проверьте заполнение полей.', $errors);
}

// Получатель формы задаётся отдельно от публичного адреса поддержки.
$recipient = 'otoplenie-doma-1@mail.ru';
$subject = '=?UTF-8?B?'.base64_encode('С сайта «Отопление»').'?=';
$headers = implode("\r\n", [
    'From: mess@otoplenie.ru',
    'Reply-To: '.$mail,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: base64',
]);
$body = "Имя: ".$name."\r\nEmail: ".$mail."\r\n\r\n".str_replace("\n", "\r\n", $text);
$fingerprint = hash('sha256', $body);

$sent = false;
try {
    $retryAfter = contactRetryAfter($fingerprint);
    if ($retryAfter > 0) {
        header('Retry-After: '.$retryAfter);
        contactResponse(429, 'Слишком частые отправки. Повторить можно через '.$retryAfter.' сек.');
    }

    try {
        $sent = mail($recipient, $subject, chunk_split(base64_encode($body), 68), $headers);
    } finally {
        if (!$sent) contactRetryAfter($fingerprint, true);
    }
} catch (Throwable $e) {
    error_log('[contact] '.get_class($e).' in '.basename($e->getFile()).' at line '.$e->getLine());
}

if (!$sent) {
    error_log('[contact] Message was not sent');
    contactResponse(503, 'Не удалось отправить сообщение. Попробуйте позже или напишите нам на электронную почту.');
}
contactResponse(200, 'Ваше сообщение отправлено.');
