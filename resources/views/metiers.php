<?php
$contenus=[
'plomberie'=>[
'Une fuite, un bouchon ou une panne d’eau chaude ?',
'Une flaque se forme dans le meuble sous l’évier. Avant de demander le remplacement du robinet, observez quand elle apparaît. Si l’eau coule seulement quand la cuve se vide, le plombier commence par contrôler la bonde, le siphon et le raccord d’évacuation. Si le meuble reste humide même lorsque personne n’utilise l’évier, il vérifie aussi les flexibles et les arrivées d’eau.',
'Un évier qui se vide lentement et des WC qui refoulent ne réclament pas toujours le même matériel. Quand plusieurs appareils sont touchés en même temps, le bouchon peut se situer plus loin sur la conduite. Précisez à l’appel si le problème concerne uniquement votre logement ou si des voisins l’ont également signalé.',
'Quand appeler un plombier en urgence ?',
'Une fuite continue, un WC inutilisable dans un logement qui n’en possède qu’un ou des eaux usées qui remontent dans la douche justifient un appel immédiat. Pour un robinet qui goutte et dont l’arrivée peut rester fermée, demandez aussi un créneau en journée. C’est souvent la première question à poser pour limiter le coût du déplacement.',
'Réparer une chasse d’eau ou remplacer le mécanisme ?',
'Un filet d’eau permanent dans la cuvette peut venir du joint de fond ou du robinet flotteur. Indiquez si le réservoir se remplit sans arrêt ou si le bouton reste enfoncé. Sur un WC suspendu, une photo de la plaque de commande aide à retrouver une pièce compatible.',
'Chauffe-eau et ballon électrique',
'Vous avez de l’eau chaude le matin mais plus le soir ? Indiquez la capacité du ballon, le nombre de personnes dans le logement et depuis quand l’autonomie a changé. Si un seul point d’eau reste froid, le contrôle du mitigeur peut éviter d’intervenir inutilement sur le cumulus.'],
'serrurerie'=>[
'Porte claquée ou fermée à clé, quelle différence ?',
'La porte s’est refermée derrière vous en descendant sortir les poubelles ? Si vous n’avez pas tourné la clé, le serrurier cherche d’abord à ouvrir la porte en préservant le cylindre. Une clé restée à l’intérieur, une poignée extérieure fixe ou une porte blindée sont des précisions utiles pour préparer son intervention.',
'Lorsque la clé tourne sans entraîner le verrou, la panne peut concerner le cylindre ou le mécanisme logé dans la porte. Demandez ce qui bloque avant d’accepter un remplacement complet. Si vous avez perdu vos clés, l’ouverture et le changement du cylindre répondent à deux besoins différents et doivent être distingués sur le devis.',
'Une urgence de serrurerie après une effraction',
'Une porte abîmée peut fermer en apparence sans que le verrou s’engage correctement. Le premier objectif est de retrouver une fermeture fiable. Le serrurier examine le bâti, la gâche et les points de verrouillage, puis distingue la mise en sécurité immédiate des réparations à programmer.',
'Une serrure multipoints qui accroche',
'Si le problème apparaît uniquement lorsque la porte est fermée, signalez-le. Un décalage entre le pêne et la gâche peut expliquer la résistance. Si la clé accroche aussi porte ouverte, le contrôle porte davantage sur le cylindre et la tringlerie.',
'Après un déménagement ou une perte de clés',
'Changer le cylindre peut suffire pour rendre les anciennes clés inutilisables tout en conservant la serrure. Précisez le nombre de clés souhaité et la présence éventuelle d’un bouton intérieur. Pour une porte de résidence, signalez si la même clé ouvre également les parties communes.'],
'chauffage'=>[
'Un seul radiateur froid ou tout le logement ?',
'Le salon est chaud mais la chambre reste froide malgré la même consigne ? Le chauffagiste commence par distinguer un problème local de circulation d’une panne générale. Notez quelles pièces restent froides, à quelle heure le problème se manifeste et si le thermostat affiche bien la température souhaitée.',
'Si la chaudière produit aussi votre eau chaude, précisez si la douche fonctionne normalement. Une panne limitée au chauffage et une coupure simultanée des deux services orientent le diagnostic vers des éléments différents. Une photo de la façade avec la marque et le code affiché facilite le premier échange.',
'Chaudière murale et production d’eau chaude',
'Un arrêt qui se répète après quelques minutes mérite un diagnostic avant tout remplacement. Donnez la référence de l’appareil et décrivez la fréquence de la panne. Pour une chaudière à remplacer, le prix dépend aussi des raccordements, de l’évacuation et des besoins du logement.',
'Des températures inégales dans les pièces',
'Quand les radiateurs proches de la chaudière chauffent davantage que les autres, la répartition de l’eau dans le circuit fait partie des points à examiner. Le chauffagiste vérifie également les organes de réglage et les demandes envoyées par le thermostat.',
'Quel devis demander ?',
'Pour comparer deux propositions, faites distinguer le diagnostic, le temps de travail et les pièces. Demandez si le premier déplacement comprend la remise en service ou si un second passage sera nécessaire après commande de la pièce.']
];
?>
<section class="wrap pad dossiers">
<div class="eyebrow">Dépannage <?=$h($loc)?></div>
<h2><?=$home?'Trois métiers pour votre logement':$h($contenus[$page][0])?></h2>
<?php foreach($contenus as $type=>$text):if($service&&$page!==$type)continue;?>
<div class="story"><img loading="lazy" src="<?=$img?>/<?= ['serrurerie'=>'porte','plomberie'=>'eau','chauffage'=>'chauffage'][$type]?>.webp" alt="">
<div><?php if($home):?><h3><?=$services[$type][0]?> <?=$h($loc)?></h3><h4><?=$text[0]?></h4><?php endif?>
<p><?=$text[1]?></p><p><?=$text[2]?></p>
<?php if($home):?><a class="more" href="<?=$h($link($type,$slug))?>">Dépannage <?=$type?> <?=$h($loc)?> →</a><?php endif?></div></div>
<?php if($service):?><div class="chapters"><?php foreach([3,5,7] as $i):?><div><h3><?=$text[$i]?></h3><p><?=$text[$i+1]?></p></div><?php endforeach?></div><?php endif?>
<?php endforeach?>
<?php if($home&&$slug==='montpellier'):?><div class="local"><h3>Une urgence à Montpellier, de l’Écusson à Port Marianne</h3><p>Dans les rues piétonnes de l’Écusson, indiquez la rue accessible la plus proche et l’étage du logement. Dans une résidence à Antigone, aux Beaux-Arts ou à Port Marianne, donnez le nom du bâtiment et précisez si la panne touche aussi les voisins. Ces renseignements aident à préparer le déplacement et à repérer une éventuelle intervention sur les parties communes.</p>
<p>Pour une urgence plomberie à Montpellier, dites d’abord si l’eau coule encore. Pour une urgence serrurerie à Montpellier, précisez si vous êtes à l’extérieur et si la porte a été verrouillée. Vous cherchez un plombier ou un serrurier pas cher à Montpellier ? Demandez le montant du déplacement et de la main-d’œuvre avant de comparer les propositions.</p><a class="more" href="<?=$about?>">À propos de notre équipe →</a></div><?php endif?>
</section>
