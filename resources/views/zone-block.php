<?php if($zone):?>
<section class="wrap local-copy">
<div class="eyebrow"><?=$h($city)?></div>
<h2><?=$service?$h($zone['titres'][$page].' '.$loc):'Préparer votre dépannage '.$h($loc)?></h2>
<?php if($service):?><p><?=$h(trim($heading[1]))?></p><?php endif?>
<p><?=$h($zone['home'])?></p>
<?php if($home):?>
<div class="chapters"><?php foreach($services as $type=>$info):?>
<div><h3><?=$info[0]?></h3><p><?=$h(explode(' ?',$zone[$type],2)[0].' ?')?></p><a class="more" href="<?=$h($link($type,$slug))?>">Dépannage <?=$type?> →</a></div>
<?php endforeach?></div>
<?php else:?>
<div class="related"><a href="<?=$h($overview($slug))?>">Tous les services <?=$h($loc)?></a>
<?php foreach($services as $type=>$info):if($page===$type)continue;?><a href="<?=$h($link($type,$slug))?>"><?=$info[0]?> <?=$h($loc)?> →</a><?php endforeach?></div>
<?php endif?></section>
<?php endif?>
