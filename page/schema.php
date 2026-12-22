<div class="infotext">
<div class="video-lesson site-panel">

<h1><?=$cont['h1']?></h1>

<? 
preg_match('|<div class="v_youtube">(.*)</iframe></div>|Usi', $cont['content'], $arr); $clip = $arr[0]; 
$cont['content'] = preg_replace('|<div class="v_youtube">(.*)</iframe></div>|iU','',$cont['content']);
?>
<?=$clip?>
</div>


<div class="article-columns">
<article class="v_opis_2 site-panel">
<?=$cont['content']?>
</article>

<aside class="v_opis_3">

<?php require __DIR__.'/../include/sidebar-tools.php'; ?>

<!-- последние статьи -->
<? 
$sql = "SELECT p.url AS url, c.title AS title, c.img AS img
FROM content_page c
INNER JOIN page AS p on p.id_url = c.id_url 
WHERE shablon = 'staty'
ORDER BY RAND() LIMIT 10";
$r = $db->query($sql);
$st = $r->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="right_b_1 site-panel">
<div class="right_b_1t section-heading">
    <svg aria-hidden="true"><use href="/img/section-icons.svg#articles"/></svg>
    Статьи
</div>
<?foreach ($st as $text) {?>
<div class="videos_st">
<?if($text['img']!=''){?><div class="videos_st_b"><img src="<?=$text['img']?>"></div><?}?>
<div class="videos_st_b"><a href="<?=$text['url']?>" class="ind_links"><?=$text['title']?></a></div>
</div>
<?}?>
</div>
<!-- последние статьи -->

</aside>
</div>

<?php require __DIR__.'/../include/related.php'; ?>

</div>
