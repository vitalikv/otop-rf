<?php
if (!isset($page, $db)) { http_response_code(404); exit; }

$showArticles = $page['shablon'] === 'staty';
$showProgram = $page['shablon'] === 'videos';
if ($showArticles) {
    $sql = "SELECT p.url, c.title, c.img FROM content_page c
            INNER JOIN page AS p ON p.id_url = c.id_url
            WHERE shablon = 'staty' ORDER BY RAND() LIMIT 6";
} else {
    $sql = "SELECT p.url, v.title FROM content_videos v
            INNER JOIN page AS p ON p.id_url = v.id_url
            ORDER BY RAND() LIMIT 6";
}
?>
<div class="related<?= $showProgram ? ' article-columns' : '' ?>">
    <section class="site-panel">
        <h2 class="section-heading">
            <svg aria-hidden="true"><use href="/img/section-icons.svg#<?= $showArticles ? 'articles' : 'video' ?>"/></svg>
            <?= $showArticles ? 'Другие статьи' : 'Другие видеоуроки' ?>
        </h2>
        <div class="b_link">
            <?php foreach ($db->query($sql) as $item): ?>
                <a href="<?= $item['url'] ?>" class="b_link_a">
                    <img src="<?= $showArticles ? $item['img'] : '/img/link'.$item['url'].'.jpg' ?>" loading="lazy" alt="">
                    <?= $item['title'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($showProgram): ?>
        <aside>
            <?php require __DIR__.'/sidebar-tools.php'; ?>
        </aside>
    <?php endif; ?>
</div>
