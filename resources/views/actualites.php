<?php
$fallbacks=['eau','porte','chauffage','artisan'];
$posts=[];foreach($articles as $post){
 $plain=html_entity_decode(strip_tags(preg_replace('~<(?:br|/p|/li|/h[1-6])\b[^>]*>~i',' ',$post->content??'')),ENT_QUOTES|ENT_HTML5,'UTF-8');
 $plain=trim(preg_replace('/\s+/u',' ',$clean($plain)));
 $excerpt=mb_strlen($plain)>155?preg_replace('/\s+\S*$/u','',mb_substr($plain,0,155)).'…':$plain;
 $posts[]=[$clean($post->title),$excerpt,url('blog-article/'.$post->slug),$post->image_path?url($post->image_path):null];
 if($home&&count($posts)===4)break;
}
$empty=!$posts;
if($empty) $posts=[
 ['Fuite sous l’évier, par où commencer ?','Le moment où l’eau apparaît aide à distinguer un joint de siphon usé d’une fuite sur l’arrivée d’eau.',$link('plomberie',$slug),null],
 ['Porte claquée ou verrouillée ?','Les précisions à donner au serrurier pour préparer une ouverture et évaluer le coût de son intervention.',$link('serrurerie',$slug),null],
 ['Un radiateur reste froid','Les observations utiles pour distinguer un défaut de réglage dans une chambre d’une panne générale.',$link('chauffage',$slug),null],
 ['Comment lire un devis de dépannage ?','Déplacement, main-d’œuvre et pièces de rechange, voici les montants à comparer avant de donner votre accord.',url('tarifs'),null]];
?>
<section class="<?=$home?'wrap pad':''?> news">
<?php if($home):?><div class="eyebrow">Le blog</div><h2><?=$empty?'Nos guides pratiques':'Les quatre derniers articles'?></h2><?php endif?>
<div class="posts"><?php foreach($posts as $i=>[$heading,$summary,$href,$image]):$fallback=$img.'/'.$fallbacks[$i%4].'.webp';?>
<a href="<?=$h($href)?>"><img loading="lazy" src="<?=$h($image?:$fallback)?>" data-fallback="<?=$h($fallback)?>" alt=""><div><h3><?=$h($heading)?></h3><p><?=$h($summary)?></p><strong>Lire la suite →</strong></div></a>
<?php endforeach?></div>
<?php if($home):?><a class="more" href="<?=$blog?>">Accéder au blog →</a><?php endif?></section>
