## 2026-12-24 16:40 МСК — смена получателя сообщений формы обратной связи

Заменён только `page/components/contact.php`. Получателем писем назначен адрес поддержки, указанный на странице контактов. Адрес посетителя по-прежнему входит в текст письма и заголовок `Reply-To`. Добавленных и удалённых файлов сайта нет. Исходный коммит — `18ddc572cedc3522541d025c23154a4c6ba11285`. Изменение получателя в этот коммит не входит.

Перед заменой сверена контрольная сумма прежнего файла. Его резервная копия сохранена вне сайта в `/var/backups/otop-rf-recipient-20261224-164014-iDrLjz/contact.php` и сверена с оригиналом. На сервере проверен синтаксис PHP 7.4 до и после замены. SHA-256 опубликованного файла совпала с локальной версией. Владелец и права доступа сохранены.

В OpenServer проверены единственный получатель, адрес для ответа, имя, электронная почта и текст сообщения. Форму на публичном сайте при публикации не отправляли. Доставку проверяет владелец сайта.

## 2026-12-24 16:21 МСК — исправление счётчика отправок формы обратной связи

Заменён только `include/contact-rate-limit.php`. Добавленных и удалённых файлов сайта нет. Временная папка для счётчика выбирается по настройке PHP `upload_tmp_dir`. Исходный коммит — `18ddc572cedc3522541d025c23154a4c6ba11285`. Опубликованная правка подготовлена к коммиту и в него не входит.

До замены проверена контрольная сумма прежнего файла. Его копия сохранена вне сайта в `/var/backups/otop-rf-contact-20261224-162129-Gk1wHc/contact-rate-limit.php` и сверена с оригиналом. После замены SHA-256 файла совпала с локальной версией. Владелец и права сохранены. Проверка синтаксиса PHP 7.4 прошла успешно.

### Проверки на сервере

- При первом запуске PHP CLI с `-n` проверка прервалась на `json_encode()` из-за отключённого расширения JSON. Повторная проверка с подключённым расширением прошла успешно. Повторная загрузка файла не потребовалась.
- От имени пользователя сайта проверен счётчик с действующим ограничением `open_basedir` в отдельном каталоге внутри `mod-tmp`. Первая попытка разрешена, повтор того же сообщения заблокирован на 60 секунд. После имитации отказа почты повтор разрешён сразу. Временные данные проверки удалены.
- По HTTPS страница `/contact` вернула 200. Обработчик `/page/components/contact.php` вернул 405 на GET и 422 на POST с пустыми полями. Ошибок формы в журнале сайта во время проверки нет. Реальные письма не отправлялись, доставка не проверялась.

## 2026-12-22 22:49 МСК — удаление устаревших файлов по коммиту f7aee5650e9c

Из каталога сайта удалены 74 файла по коммиту `f7aee5650e9c3df746b4e70a86b2f5f6050e1200` («20 новая версия сайта»). Добавленных и заменённых файлов при этой операции нет. Изменений сайта вне коммита нет. Исключения из публикации сохранены для `auto_wf/`, `docs/` и всех файлов Markdown.

Перед удалением сверены версии 74 файлов с родительским коммитом `ac2934ea0ac0`. Резервный архив `/var/backups/otop-rf-cleanup-2026-12-22-224901-c3i6xfsc/removed.tar.gz` находится вне корня сайта. Проверены состав архива и SHA-256 каждого файла.

При обновлении в 22:36 и удалении в 22:49 сохранили только прежние версии заменённых и удалённых файлов. Полную копию сайта и резервную копию базы данных не создавали.

### Удалены 74 файла

- `admin/css/comment.css`
- `admin/img/close.png`
- `admin/page/comm.php`
- `admin/page/components/comment/comm.php`
- `admin/page/components/comment/comm_delet.php`
- `ads.txt`
- `css/css_comment.css`
- `css/o_nas.css`
- `img/close.png`
- `img/o_nas/Thumbs.db`
- `img/o_nas/ad_next.png`
- `img/o_nas/ad_prev.png`
- `img/o_nas/ad_scroll_back.png`
- `img/o_nas/ad_scroll_forward.png`
- `img/o_nas/loader.gif`
- `img/o_nas/opa75.png`
- `img/o_nas/otoplenie1-1.jpg`
- `img/o_nas/otoplenie1.jpg`
- `img/o_nas/otoplenie10-1.jpg`
- `img/o_nas/otoplenie10.jpg`
- `img/o_nas/otoplenie11-1.jpg`
- `img/o_nas/otoplenie11.jpg`
- `img/o_nas/otoplenie12-1.jpg`
- `img/o_nas/otoplenie12.jpg`
- `img/o_nas/otoplenie13-1.jpg`
- `img/o_nas/otoplenie13.jpg`
- `img/o_nas/otoplenie14-1.jpg`
- `img/o_nas/otoplenie14.jpg`
- `img/o_nas/otoplenie15-1.jpg`
- `img/o_nas/otoplenie15.jpg`
- `img/o_nas/otoplenie16-1.jpg`
- `img/o_nas/otoplenie16.jpg`
- `img/o_nas/otoplenie17-1.jpg`
- `img/o_nas/otoplenie17.jpg`
- `img/o_nas/otoplenie18-1.jpg`
- `img/o_nas/otoplenie18.jpg`
- `img/o_nas/otoplenie19-1.jpg`
- `img/o_nas/otoplenie19.jpg`
- `img/o_nas/otoplenie2-1.jpg`
- `img/o_nas/otoplenie2.jpg`
- `img/o_nas/otoplenie20-1.jpg`
- `img/o_nas/otoplenie20.jpg`
- `img/o_nas/otoplenie21-1.jpg`
- `img/o_nas/otoplenie21.jpg`
- `img/o_nas/otoplenie22-1.jpg`
- `img/o_nas/otoplenie22.jpg`
- `img/o_nas/otoplenie23-1.jpg`
- `img/o_nas/otoplenie23.jpg`
- `img/o_nas/otoplenie24-1.jpg`
- `img/o_nas/otoplenie24.jpg`
- `img/o_nas/otoplenie25-1.jpg`
- `img/o_nas/otoplenie25.jpg`
- `img/o_nas/otoplenie3-1.jpg`
- `img/o_nas/otoplenie3.jpg`
- `img/o_nas/otoplenie4-1.jpg`
- `img/o_nas/otoplenie4.jpg`
- `img/o_nas/otoplenie5-1.jpg`
- `img/o_nas/otoplenie5.jpg`
- `img/o_nas/otoplenie6-1.jpg`
- `img/o_nas/otoplenie6.jpg`
- `img/o_nas/otoplenie7-1.jpg`
- `img/o_nas/otoplenie7.jpg`
- `img/o_nas/otoplenie8-1.jpg`
- `img/o_nas/otoplenie8.jpg`
- `img/o_nas/otoplenie9-1.jpg`
- `img/o_nas/otoplenie9.jpg`
- `js/o_nas/foto1-1.js`
- `js/o_nas/foto1-2.js`
- `page/components/comment/comm_delet.php`
- `page/components/comment/comment.php`
- `page/components/comment/new_comment.php`
- `page/components/comment/russian_date.php`
- `page/components/comment/upd_comment.php`
- `page/o_nas.php`

После удаления файлов убраны четыре опустевших каталога `admin/page/components/comment/`, `page/components/comment/`, `img/o_nas/` и `js/o_nas/`.

### Проверки на сервере

- Все 74 пути отсутствуют. Количество файлов в каталоге сайта уменьшилось с 979 до 905. Контрольные суммы оставшихся 905 файлов не изменились, включая 13 файлов моделей в `page/3d/`.
- Все 40 ранее опубликованных файлов соответствуют коммиту `f7aee5650e9c` с учётом различий в окончаниях строк. Повторная загрузка не потребовалась.
- По HTTPS проверены семь статических файлов сайта, калькулятора и редактора, в том числе `gl/tw5.js` и `gl2/test.js`. Все вернули HTTP 200, содержимое совпало с коммитом с учётом окончаний строк.
- При этой операции запросов к базе данных не выполняли. Страницы, использующие базу, повторно не открывали.

## 2026-12-22 22:36 МСК — обновление основного сайта, страниц подписки и меню калькулятора

Опубликовано 40 файлов. Добавлено 19, заменён 21, удалённых файлов нет. Исходная версия в Git — `ac2934ea0ac0`. Опубликованные изменения подготовлены к коммиту и в этот коммит не входят.

Прежние версии 21 заменённого файла сохранены на сервере вне корня сайта в `/var/backups/otop-rf-2026-12-22-223619-8wdm5jvf/original/`. Список контрольных сумм находится в `/var/backups/otop-rf-2026-12-22-223619-8wdm5jvf/manifest.json`.

Первым установлен `include/assets.php`. Каталоги `auto_wf/`, `docs/` и файлы Markdown исключены. Базы данных и настройки подключения не менялись.

### Добавлены 19 файлов

- `include/assets.php`
- `include/shop.php`
- `include/contact-rate-limit.php`
- `include/header.php`
- `include/sidebar-tools.php`
- `include/related.php`
- `include/footer.php`
- `css/content.css`
- `css/shop.css`
- `img/floor-plan.svg`
- `img/heating-house.svg`
- `img/section-icons.svg`
- `js/article-images.js`
- `js/contact.js`
- `js/cookie-notice.js`
- `page/offer.php`
- `page/privacy.php`
- `page/subscription.php`
- `views/shop.php`

### Заменён 21 файл

- `.htaccess`
- `admin/page/index.php`
- `admin/views/page_1.php`
- `page/components/contact.php`
- `css/contact.css`
- `css/style.css`
- `include/404.php`
- `include/block1.php`
- `include/block2.php`
- `page/3d.php`
- `page/contact.php`
- `page/index.php`
- `page/schema.php`
- `page/staty.php`
- `page/staty_list.php`
- `page/videos.php`
- `page/videos_1.php`
- `views/page.php`
- `gl/include/modal_window_3.php`
- `gl/index.php`
- `gl2/index.php`

### Проверки на сервере

- Резервные копии всех заменяемых файлов сверены по SHA-256. Проверка синтаксиса 29 PHP-файлов на сервере прошла без ошибок.
- После установки SHA-256 всех 40 файлов совпали с локальными. Остальные 939 файлов сохранили прежние контрольные суммы, включая 13 файлов в `page/3d/`.
- По HTTPS все 140 проверенных адресов с главной и из раздела статей вернули HTTP 200. Страницы `/upr/` и `/gl/foundation_1` вернули 200, отключённый раздел `/upr/comm` — 410, отсутствующая страница — 404.
- В Chromium при размерах окна 1440 × 900 и 390 × 844 проверены главная, контакты, статьи, видеоурок, тарифы, оферта, политика, калькулятор и редактор. Ошибок JavaScript и загрузки ресурсов сайта в этих сценариях не обнаружено.
- В `/calculator/warm_floor` и `/redactor/heating` проверены отрисовка WebGL, переключение 2D и 3D, меню и открытие формы входа. Из меню калькулятора до входа открылись все три страницы подписки и документов. Каталог редактора загрузил 453 позиции.
- На ширине 390 пикселей кнопка снимка по-прежнему перекрывает центр кнопки «3D» в калькуляторе. Вид переключился при нажатии справа. В реквизитах продавца остаются незаполненными ФИО и город.
- Проверка проводилась без авторизации, отправки форм, сохранения проектов и платежей.
