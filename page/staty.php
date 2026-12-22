<div class="infotext">

<h1><?=$cont['h1']?></h1>


<div class="article-columns">
<article class="v_opis_2 site-panel">

<?php
$headings = [];
$article = preg_replace_callback('~<h([23])>(.*?)</h\1>~is', function ($match) use (&$headings) {
    $id = 'section-'.(count($headings) + 1);
    $headings[] = ['id' => $id, 'level' => $match[1], 'title' => strip_tags($match[2])];
    return '<h'.$match[1].' id="'.$id.'">'.$match[2].'</h'.$match[1].'>';
}, $cont['content']);
?>
<?php if ($headings): ?>
    <nav class="sdt" aria-label="Содержание статьи">
        <div class="sdt_t">Содержание:</div>
        <?php foreach ($headings as $heading): ?>
            <a href="#<?= $heading['id'] ?>" class="sdt_h<?= $heading['level'] ?>"><?= $heading['title'] ?></a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<?= $article ?>
</article>

<aside class="v_opis_3">

<?php require __DIR__.'/../include/sidebar-tools.php'; ?>

<? // схемы ?>
<? 
$sql = "SELECT p.url AS url, c.h1 AS h1, c.img AS img
FROM content_page c
INNER JOIN page AS p on p.id_url = c.id_url 
WHERE shablon = 'schema'
ORDER BY id DESC";
$r = $db->query($sql);
$st = $r->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="right_b_1 site-panel">
<div class="right_b_1t section-heading">
    <svg aria-hidden="true"><use href="/img/section-icons.svg#schemes"/></svg>
    Схемы
</div>
<?foreach ($st as $text) {?>
<div class="schem_ln">
<div class="schem_ln_b"><img src="<?=$text['img']?>"></div>
<div class="schem_ln_b"><a href="<?=$text['url']?>" class="ind_links"><?=$text['h1']?></a></div>
</div>
<?}?>
</div>
<? // схемы ?>


<div class="otstup5"></div>


<? // ссылки ?>
<?
$sql = "SELECT p.url AS url, v.title AS title
FROM content_videos v
INNER JOIN page AS p on p.id_url = v.id_url 
ORDER BY RAND() LIMIT 14";
$r = $db->query($sql);
$link = $r->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="right_b_1 site-panel">
<div class="right_b_1t section-heading">
    <svg aria-hidden="true"><use href="/img/section-icons.svg#video"/></svg>
    Видеоуроки
</div>
<?foreach ($link as $text) {?>
<div class="st_vd">
<div class="st_vd_b"><img src="/img/link<?=$text['url']?>.jpg"></div>
<div class="st_vd_b"><a href="<?=$text['url']?>" class="ind_links"><?=$text['title']?></a></div>
</div>
<?}?>
</div>
<? // ссылки ?>




</aside>
</div>

<?php require __DIR__.'/../include/related.php'; ?>

</div>
