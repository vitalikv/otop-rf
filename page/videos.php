<? if ($videoEditor) {?>
<script>
$(document).ready(function(){				

<?// сохраняем вопрос ?>
$('[save]').click(function(){ 
var id_url = '<?=$cont['id_url']?>';
var title = $('[p_title]').html();
var h1 = $('[p_h1]').html();
var descr = $('[p_descr]').html();
var text = $('[p_text]').html();
var youtube = $('[p_youtube]').html();
if (!(/[а-яА-Я]+/.test(text))) { text = ""; }
var er;
if (/[а-яА-Я]+/.test(title)) { $('[err_1]').html(''); } else { $('[err_1]').html('напишите название статьи'); er = 1;} 
if (/[а-яА-Я]+/.test(h1)) { $('[err_2]').html(''); } else { $('[err_2]').html('напишите заголовок статьи'); er = 1;}  
if (er !== 1) {
$.ajax({
type: "POST",					
url: '/page/components/admin/save.php',
data: {"id_url":id_url, "title":title, "h1":h1, "descr":descr, "text":text, "youtube":youtube},
beforeSend: function(){$("#loader").css({"display":"block"});},
success: function(data){
$("#loader").css({"display":"none"});  
$('[pl_info]').html(data);
// $('[inf]').css({"display":"block"});  
}
});
}  
});


});
</script>
<?}?>




<div class="infotext">
<div class="video-lesson site-panel">

<? // редактор ?>
<? if ($videoEditor) {?>
title<div p_title="" class="pl_inp" contenteditable="true" spellcheck="true"><?=$cont['title']?></div>
h1<div p_h1="" class="pl_inp" contenteditable="true" spellcheck="true"><?=$cont['h1']?></div> 
desc<div p_descr="" class="pl_opis" contenteditable="true" spellcheck="true"><?=$cont['descr']?></div>
описание<div p_text="" class="pl_opis" contenteditable="true" spellcheck="true"><?=$cont['content']?></div>
youtube<div p_youtube="" class="pl_inp" contenteditable="true" spellcheck="true"><?=$cont['youtube']?></div>

<div class="butt_save" save="">Сохранить</div>

<div pl_info=""></div>
<div err_1=""></div>
<div err_2=""></div>
<? // редактор ?>
<?} else {?>

<h1><?=$cont['h1']?></h1>

<? if(!empty($cont['content'])) { ?>
<div class="v_opis"><?=$cont['content']?></div>
<? } ?>

<? } ?>

<? // видео ?>
<div class="v_youtube">
<iframe title="Видеоурок" width="100%" height="100%" src="//www.youtube.com/<?=$cont['youtube']?>" frameborder="0" allowfullscreen></iframe>
</div>
<? // видео ?>
</div>

<?php
require __DIR__.'/../include/related.php';

$sql = "SELECT h2, content FROM content_videos_st WHERE id_url_cont={$page['id_url']}";
$articles = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
if (!empty($articles[0]['h2'])): ?>
    <section class="video-articles site-panel">
        <h2 class="section-heading">
            <svg aria-hidden="true"><use href="/img/section-icons.svg#articles"/></svg>
            Статьи
        </h2>
        <?php foreach ($articles as $article): ?>
            <details name="video-articles">
                <summary><?= $article['h2'] ?></summary>
                <div><?= $article['content'] ?></div>
            </details>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

</div>
