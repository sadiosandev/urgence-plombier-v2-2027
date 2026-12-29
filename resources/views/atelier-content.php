<?php
$tips=[
'plomberie'=>['Une fuite sous l’évier ?','Fermez le robinet d’arrêt du point concerné s’il est accessible. Placez un récipient sous le raccord et indiquez si la fuite continue, même robinet fermé.'],
'serrurerie'=>['Une porte qui ne s’ouvre plus ?','Précisez si la porte a simplement claqué ou si elle est fermée à clé. Évitez de forcer la clé. Une photo de la serrure prise de face peut aider à identifier le modèle.'],
'chauffage'=>['Un radiateur reste froid ?','Vérifiez si les autres pièces sont touchées. Notez les réglages du thermostat et les éventuels messages affichés sur la chaudière, sans la démonter.']];
?>
<?php if(!$home&&!$service):?>
<section class="wrap pad reading"><div class="eyebrow">Montpellier et alentours</div><h1><?=$h($title)?></h1>
<?php if($page==='contact'):?>
<p>Pour une urgence, privilégiez le téléphone. Pour joindre une photo, utilisez WhatsApp.</p><div class="actions"><?=$call.$chat?></div>
<a class="more" href="#rappel">Demander un rappel sur WhatsApp ↓</a><h2>Écrire par e-mail</h2><form action="<?=url('sending-contact-email')?>" method="post"><?=csrf_field()?>
<label>Votre nom<input name="name" autocomplete="name" required maxlength="90"></label><label>Téléphone<input type="tel" name="phone" autocomplete="tel" required maxlength="30"></label>
<label>Commune et problème rencontré<textarea rows="5" maxlength="2000" required name="comment"></textarea></label>
<button class="btn">Envoyer la demande</button><p role="status"></p></form>
<?php elseif($page==='about'):?>
<p>Une porte bloquée à la sortie du travail, une fuite dans la cuisine le dimanche matin… À Montpellier et dans les communes voisines, notre équipe assure le dépannage en plomberie, en serrurerie et en chauffage 24h/24 et 7j/7.</p>
<img src="<?=$img?>/artisan.webp" alt="Contrôle d’un chauffe-eau"><h2>Trois métiers autour de Montpellier</h2><p>Chez Urgence Dépannage Plomberie Serrurier Montpellier, le premier échange sert à décider avec vous de la priorité. Une canalisation qui déborde, une serrure endommagée ou une chaudière qui ne redémarre plus ne demandent ni les mêmes outils ni le même délai de prise en charge.</p><p>Vous êtes locataire, propriétaire ou gestionnaire d’un logement ? Précisez qui pourra ouvrir à l’artisan et qui validera le devis. Si vous organisez une intervention pour un proche, transmettez aussi un numéro de contact sur place.</p><a class="more" href="<?=url('/')?>#zones">Voir les communes desservies →</a><h2>Du premier appel à la réparation</h2><p>Nous commençons par localiser la panne avec vous. Sur place, l’artisan vérifie si un réglage ou une réparation suffit et vous explique les options avant de remplacer une pièce. Après les travaux, vérifiez ensemble l’étanchéité du raccord ou le bon fonctionnement de la fermeture.</p>
<div class="actions"><?=$call.$chat?></div>
<?php elseif($page==='prix'):require __DIR__.'/grille.php';?>
<p>Pour comparer deux propositions, demandez le montant total TTC, déplacement inclus. Voici les trois postes à vérifier avant de donner votre accord.</p>
<h3>01 &nbsp; Le déplacement</h3><p>Indiquez la commune et l’heure souhaitée. Faites préciser le coût du trajet et les éventuelles majorations de nuit, de week-end ou de jour férié.</p>
<h3>02 &nbsp; La main-d’œuvre</h3><p>Demandez si le tarif correspond à un forfait ou à un temps passé. Une porte claquée et une serrure verrouillée ne demandent pas la même intervention.</p>
<h3>03 &nbsp; Les pièces</h3><p>Pour un cylindre, un siphon ou un mitigeur, demandez la référence proposée et le prix de la fourniture séparément de la pose.</p><div class="actions"><?=$call.$chat?></div>
<?php elseif($page==='article'):?>
<?php if($article->image_path):?><img src="<?=$h(url($article->image_path))?>" alt=""><?php endif?>
<article><?=$clean($article->content)?></article><a class="more" href="<?=$blog?>">← Tous les articles</a>
<?php elseif($page==='blog'):?>
<?php require __DIR__.'/actualites.php';?>
<div class="links"><?php if($articles->previousPageUrl()):?><a href="<?=$h($articles->previousPageUrl())?>">← Précédent</a><?php endif;if($articles->nextPageUrl()):?><a href="<?=$h($articles->nextPageUrl())?>">Suivant →</a><?php endif?></div>
<?php elseif($page==='guide'):?>
<p>Avant d’appeler, préparez votre commune, l’accès au logement et une description de la panne. Une photo de près et une vue d’ensemble sont souvent plus utiles qu’une longue explication.</p>
<?php foreach($tips as $k=>$tip):?><h3><?=$tip[0]?></h3><p><?=$tip[1]?></p><a class="more" href="<?=$link($k,$slug)?>">Dépannage <?= $k ?> →</a><?php endforeach?>
<h3>Une évacuation bouchée ?</h3><p>Suspendez l’utilisation de l’évier ou du lavabo. Signalez les autres évacuations touchées ainsi que les produits déjà utilisés.</p><div class="actions"><?=$call.$chat?></div>
<?php endif?></section>
<?php else:?>
<section class="pale"><div class="wrap pad grid"><div><div class="eyebrow">Conseils pratiques</div><h2>En attendant l’artisan</h2><a class="more" href="<?=url('conseils')?>">Tous les conseils →</a></div><div>
<?php foreach($tips as $k=>$tip):if($service&&$k!==$page)continue;?><details <?=$service?'open':''?>><summary><?=$tip[0]?></summary><p><?=$tip[1]?></p></details><?php endforeach?>
<?php foreach(['plomberie'=>'plombier','serrurerie'=>'serrurier'] as $k=>$word):if($service&&$page!==$k)continue;?>
<details><summary>Comment trouver un <?=$word?> pas cher <?=$h($loc)?> ?</summary><p><?=$k==='plomberie'?'Distinguez une fuite active d’un goutte-à-goutte que vous avez pu isoler. Si la réparation peut attendre, comparez le tarif de jour au tarif d’urgence.':'Demandez si une ouverture sans remplacement est envisageable. Comparez le déplacement, le prix de l’ouverture et, séparément, celui du cylindre.'?> <a href="<?=url('tarifs')?>">Comprendre le devis</a></p></details><?php endforeach?></div></div></section>
<section id="zones" class="wrap pad"><div class="eyebrow">Zones d’intervention</div><h2><?=$h($city)?> et ses environs</h2>
<?php if(isset($villeImages)&&count($villeImages)):?><div class="photos"><?php foreach($villeImages as $photo):?><img loading="lazy" alt="<?=$h($photo->img_alt)?>" src="<?=$h(url($photo->path))?>"><?php endforeach?></div><?php endif?>
<label>Rechercher une commune<input id="search" type="search" placeholder="Ex. Montpellier"></label><div class="towns">
<?php $towns=['montpellier'=>'Montpellier'];foreach($villes as $town){
 $key=$primary($page,$town->slug);
 $towns[$key]=$zones[$indexZones[$town->slug]??'']['nom']??$town->ville_name;
}asort($towns);foreach($towns as $key=>$name):?>
<a href="<?=$h($service?$link($page,$key):$overview($key))?>"><?=$h($name)?></a><?php endforeach?></div><p id="empty" hidden>Commune introuvable. Appelez-nous pour vérifier la zone de déplacement.</p></section>
<?php endif?>
