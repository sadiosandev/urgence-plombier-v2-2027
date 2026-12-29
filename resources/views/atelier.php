<?php
$brand='Urgence Dépannage Plomberie Serrurier Montpellier';
$city=trim($villeInfos->ville_name ?? 'Montpellier');
$slug=$villeInfos->slug ?? 'montpellier';
$tel=config('depannage.telephone');
$number='+33'.substr($tel,1);
$services=[
 'plomberie'=>['Plombier','Fuite d’eau, évier bouché ou chauffe-eau en panne ? Précisez où se situe le problème et si l’eau coule encore.','Recherche de fuite','Débouchage de canalisation','Robinetterie et sanitaires','Chauffe-eau'],
 'serrurerie'=>['Serrurier','Porte claquée, clé cassée ou serrure bloquée ? Indiquez si la porte est verrouillée et si une clé est restée à l’intérieur.','Ouverture de porte','Remplacement de cylindre','Serrure multipoints','Sécurisation après effraction'],
 'chauffage'=>['Chauffagiste','Radiateur froid ou chaudière en panne ? Notez la référence de l’appareil et le code affiché pour préparer le diagnostic.','Diagnostic de panne','Radiateurs','Thermostat','Circuit de chauffage']
];
$service=isset($services[$page]);
$home=$page==='home';
$job=$service?$services[$page][0]:'Plombier & serrurier';

$zones=json_decode(file_get_contents(__DIR__.'/secteurs.json'),true,512,JSON_THROW_ON_ERROR);
$indexZones=[];
foreach($zones as $id=>$z){
 foreach($z['urls'] as $alias)$indexZones[$alias]=$id;
}
$zone=$zones[$indexZones[$slug]??'']??null;
if($zone)$city=$zone['nom'];
$loc=$zone['loc']??'à '.$city;
$primary=static function($type,$alias)use($zones,$indexZones){
 $urls=$zones[$indexZones[$alias]??'']['urls']??null;
 if($urls&&in_array('montpellier',$urls,true))return 'montpellier';
 return $urls?$urls[$type==='serrurerie'?1:0]:$alias;
};
$overview=static function($alias)use($primary){
 $key=$primary('home',$alias);
 return url($key==='montpellier'?'/':'services/'.$key);
};
$link=static function($type,$name)use($primary) {
 $name=$primary($type,$name);
 return url($name==='montpellier' && $type!=='chauffage'?"urgence/$type-depannage-montpellier":"urgence/$type-depannage/$name");
};
$blog=url('blog-plombier-serrurier-montpellier');
$contact=url('urgence/nous-contacter');
$about=url('urgence/a-propos-urgence-plomberie-chauffage-serrurerie');
$clean=static function($str)use($brand){return preg_replace('/\bEts\.?\s+Guez\b/iu',$brand,$str);};
$titles=['home'=>"Plombier Montpellier & serrurier | Urgence 24h/24",'blog'=>'Blog plomberie, serrurerie et chauffage','article'=>$clean($article->title??''),'contact'=>'Nous contacter','about'=>'À propos de notre équipe','guide'=>'Les premiers gestes en cas d’urgence','prix'=>'Prix du dépannage à Montpellier'];
$title=$service?"$job à $city en urgence | Dépannage 24h/24":($home?"Plombier & serrurier à $city | Urgence 24h/24":$titles[$page]);
$desc=$service?"Urgence $page à $city. ".$services[$page][1]:($home?"Fuite d’eau, porte claquée ou chauffage en panne ? Nos artisans interviennent à $city et aux alentours, 24h/24 et 7j/7.":($page==='article'?mb_substr(strip_tags($clean($article->content)),0,155):"$title • $brand. Plomberie, ouverture de porte et dépannage 7j/7."));
$canonical=$service?$link($page,$slug):($home&&$slug==='montpellier'?url('/'):url()->current());
if($page==='blog'&&request('page')>1)$canonical.='?page='.(int)request('page');
$wa='https://wa.me/'.config('depannage.whatsapp').'?text='.rawurlencode("Bonjour, j’ai besoin d’un dépannage".($service?" en $page":"")." à $city. Voici mon problème : ");
if($zone&&($home||$service)){
 $copy=$zone[$page];
 $heading=explode(' ?',$copy,2);
 $summary=$service?$heading[0].' ?':$copy;
 $title=$service?"$job $loc | ".$zone['titres'][$page]:"Plombier, serrurier et chauffagiste $loc";
 $desc=($service?"$job $loc. ":"Dépannage $loc. ").$summary;
 if(mb_strlen($desc)>159)$desc=preg_replace('/\s+\S*$/u','',mb_substr($desc,0,155)).'…';
 $canonical=$service?$link($page,$slug):$overview($slug);
 $wa='https://wa.me/'.config('depannage.whatsapp').'?text='.rawurlencode("Bonjour, j’ai besoin d’un dépannage".($service?" en $page":"")." $loc. Voici mon problème : ");
}

$img=asset('atelier');
$icons=[
'phone'=>'M6 3H4a2 2 0 0 0-2 2c0 9 8 17 17 17a2 2 0 0 0 2-2v-3l-5-2-2 2a16 16 0 0 1-7-7l2-2-2-5z',
'wa'=>'M3 21l1.4-5A9.5 9.5 0 1 1 8 19.7z M8 7l1.5 3-1 1q1 3 4.5 4l1-1.5 3 1.5q-1 4-6 1T7 8z',
'pin'=>'M20 10q0 5-8 12Q4 15 4 10a8 8 0 1 1 16 0 M15 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0',
'check'=>'M21 12a9 9 0 1 1-18 0 9 9 0 1 1 18 0 M8 12l3 3 5-6',
'arrow'=>'M3 12h17m-6-6 6 6-6 6',
'plomberie'=>'M12 2Q4 11 4 15a8 8 0 0 0 16 0Q20 11 12 2 M8 15q0 3 3 3',
'serrurerie'=>'M10 12a6 6 0 1 1 3 3l-7 7H2v-4z M17 7l.5.5',
'chauffage'=>'M12 2c0 5-8 8-8 13a8 8 0 0 0 16 0q0-4-4-7v4q-4-3-4-10 M12 15q-5 6 0 7 5-1 0-7',
'menu'=>'M3 6h18M3 12h18M3 18h18'];
$ic=static function($i)use($icons){return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'.$icons[$i].'"/></svg>';};
$h=static function($x){return htmlspecialchars((string)$x,ENT_QUOTES,'UTF-8');};
$call='<a class="btn" href="tel:'.$number.'">'.$ic('phone').chunk_split($tel,2,' ').'</a>';
$chat='<a class="btn chat" href="'.$h($wa).'" target="_blank" rel="noopener">'.$ic('wa').'WhatsApp</a>';
$logo='<a class="logo" href="'.url('/').'"><img src="'.$img.'/monogramme.svg" alt=""><span>Urgence Dépannage<small>Plomberie Serrurier Montpellier</small></span></a>';
?>
<!doctype html><html lang="fr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?=$h($title)?></title><meta name="description" content="<?=$h($desc)?>">
<link rel="canonical" href="<?=$h($canonical)?>"><link rel="stylesheet" href="<?=$img?>/style.css?v=4">
<script type="application/ld+json"><?=json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>$title,'areaServed'=>$city,'url'=>$canonical,'provider'=>['@type'=>'Organization','name'=>$brand,'telephone'=>$number,'url'=>url('/')]],JSON_HEX_TAG|JSON_UNESCAPED_UNICODE)?></script>
<link rel="icon" href="<?=$img?>/monogramme.svg"></head><body>
<header><div class="wrap row"><?=$logo?>
<nav id="nav"><?php foreach(['Accueil'=>url('/'),'Plomberie'=>$link('plomberie',$slug),'Serrurerie'=>$link('serrurerie',$slug),'Chauffage'=>$link('chauffage',$slug),'Tarifs'=>url('tarifs'),'Blog'=>$blog,'À propos'=>$about,'Contact'=>$contact] as $label=>$href):?><a <?=$canonical===$href?'aria-current="page"':''?> href="<?=$h($href)?>"><?=$label?></a><?php endforeach?></nav>
<?=$call?><button aria-controls="nav" aria-expanded="false" aria-label="Menu"><?=$ic('menu')?></button></div></header>
<main>
<?php if($home||$service): $photo=$page==='serrurerie'?'serrurerie':($page==='chauffage'?'chauffage':'artisan');?>
<section class="hero" style="--photo:url('<?=$photo?>.webp')"><div class="wrap">
<div class="status"><i></i> Dépannage 24h/24 &nbsp;·&nbsp; 7j/7</div>
<h1><?=$job?><br><?=substr($loc,0,3)==='au '?'au':'à'?> <em><?=$h($city)?></em></h1>
<p><?=$h($zone&&$service?$summary:($home?'Fuite, porte bloquée ou chauffage en panne ? Retrouvez les tarifs, les services et les informations utiles pour votre intervention '.$loc.'.':$desc))?></p><div class="actions"><?=$call.$chat?></div>
<a class="more" href="#rappel">Rappelez-moi sur WhatsApp ↓</a><div class="trust"><?=$ic('check')?> Devis avant intervention <?=$ic('pin')?> Artisans locaux</div>
</div></section>
<?php if($service)require __DIR__.'/zone-block.php';?>
<?php if($home):?>
<section class="wrap pad"><div class="eyebrow">Nos expertises</div><h2>Quel est votre besoin ?</h2>
<div class="expert"><?php foreach(array_keys($services) as $k):?>
<a class="card" href="<?=$h($link($k,$slug))?>"><div><b><?=$ic($k)?></b><h3><?=ucfirst($k)?></h3><p><?=implode(' · ',array_slice($services[$k],2,3))?></p><strong>Voir les services <?=$ic('arrow')?></strong></div><img alt="" src="<?=$img.'/'.($k==='plomberie'?'eau':$k)?>.webp"></a>
<?php endforeach?></div>
</section>
<?php else:?>
<section class="wrap pad"><div class="eyebrow">Nos interventions</div><h2><?=ucfirst($page)?> <?=$h($loc)?></h2><div class="grid"><?php foreach(array_slice($services[$page],2) as $action):?><div class="item"><?=$ic('check').$action?></div><?php endforeach?></div>
<h3>Urgence <?=$page?> <?=$h($loc)?></h3>
<p><?=['plomberie'=>'Pour une canalisation bouchée, précisez si un seul appareil ou plusieurs évacuations sont touchés. Pour une fuite, indiquez si elle apparaît pendant la vidange ou en continu. Ces indices permettent au plombier de cibler le contrôle dès son arrivée.', 'serrurerie'=>'Une porte qui accroche peut avoir besoin d’un réglage. Si la clé tourne dans le vide, signalez-le au serrurier. Avant de changer la serrure complète, demandez si le remplacement du cylindre seul suffit.', 'chauffage'=>'Décrivez les pièces où le chauffage ne fonctionne plus et précisez si l’eau chaude est également coupée. Ces deux informations aident à distinguer une panne générale d’un problème local.'][$page]?></p></section>
<?php endif;endif;?>
<?php
if($home||$service){
 if($home)require __DIR__.'/zone-block.php';
 require __DIR__.'/grille.php';
 require __DIR__.'/metiers.php';
}
require __DIR__.'/atelier-content.php';
if($home)require __DIR__.'/actualites.php';
if($page!=='article')require __DIR__.'/rappel.php';
?>
</main><footer><div class="wrap"><?=$logo?><div class="links"><a href="<?=url('/')?>#zones">Zones</a><a href="<?=url('conseils')?>">Conseils</a><a href="<?=$about?>">À propos</a><a href="<?=url('tarifs')?>">Tarifs</a><a href="<?=$blog?>">Blog</a><a href="<?=$contact?>">Contact</a></div><?=$chat?></div></footer>
<div class="dock" role="group" aria-label="Contact rapide">
<a class="recall" href="<?=$page==='article'?$h($contact):''?>#rappel"><svg aria-hidden="true" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/></svg>Rappel</a>
<a class="urgent" href="tel:<?=$h($number)?>" aria-label="Urgence, appeler le <?=$h($tel)?>"><?=$ic('phone')?><span>URGENCE<small>Appeler</small></span></a>
<a class="quick" href="<?=$h($wa)?>" aria-label="WhatsApp" target="_blank" rel="noopener"><?=$ic('wa')?></a>
</div>
<script src="<?=$img?>/app.js?v=4"></script></body></html>
