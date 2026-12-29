<?php
$prix=[
'plomberie'=>['Main-d’œuvre'=>'40 €','Déplacement'=>'40 €','Dégorgement au furet'=>'80 €','Dégorgement WC'=>'90 €'],
'serrurerie'=>['Porte claquée en journée'=>'60 €','Porte claquée de nuit'=>'90 €','Porte verrouillée en journée'=>'60 €','Porte verrouillée de nuit'=>'90 €','Changement de serrure'=>'80 €'],
'chauffage'=>['Diagnostic de chaudière'=>'Sur devis','Circuit de radiateurs'=>'Sur devis','Remplacement de chaudière murale'=>'Sur devis','Remplacement du cumulus'=>'Sur devis']];
?>
<section id="prix" class="rates <?=$page==='prix'?'':'pale'?>"><div class="<?=$page==='prix'?'':'wrap pad'?>">
<div class="eyebrow">Avant le déplacement</div>
<h2>Tarifs <?=$service?$page:'de dépannage'?> <?=$h($loc)?></h2>
<div class="tables <?=$service||$page==='prix'?'single':''?>">
<?php foreach($prix as $type=>$rows):if($service&&$type!==$page)continue;?>
<div class="rate"><h3><?=$ic($type).' '.ucfirst($type)?></h3><dl>
<?php foreach($rows as $lib=>$val):?><div><dt><?=$lib?></dt><dd><?=$val?></dd></div><?php endforeach?></dl>
<a class="more" href="<?=$service?'#rappel':$h($link($type,$slug))?>"><?=$service?'Demander un rappel':'Voir les prestations'?> →</a></div>
<?php endforeach?></div>
<p>Prix indicatifs à confirmer avant intervention. Demandez le total TTC pour votre commune, en précisant l’horaire, les pièces nécessaires et les éventuels frais de déplacement.</p>
<?php if($page!=='prix'):?><a class="more" href="<?=url('tarifs')?>">Tous les prix et le détail du devis →</a><?php endif?></div></section>
