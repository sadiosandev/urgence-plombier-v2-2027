<section id="rappel"><div class="wrap pad grid"><div><div class="eyebrow">Un artisan vous rappelle</div><h2>Rappelez-moi</h2><p>Décrivez le problème et indiquez quand vous joindre. Vous pourrez vérifier le message et ajouter une photo dans WhatsApp avant de l’envoyer au <?=chunk_split($tel,2,' ')?>.</p><p>Besoin d’une réponse immédiate ?</p><?=$call?></div>
<form id="callback" data-number="<?=$h(config('depannage.whatsapp'))?>" method="post">
<div class="fields"><label>Nom<input name="nom" required autocomplete="name" maxlength="70"></label>
<label>Téléphone<input name="telephone" type="tel" required autocomplete="tel" pattern="[+0-9 ()\.\-]{8,24}" maxlength="24"></label>
<label>Commune<input name="commune" required maxlength="90" value="<?=$h($city)?>"></label>
<label>Intervention<select name="metier"><?php foreach($services as $k=>$s):?><option <?=$page===$k?'selected':''?>><?=ucfirst($k)?></option><?php endforeach?></select></label></div>
<label>Quand vous rappeler ?<input name="horaire" maxlength="70" placeholder="Dès que possible ou à partir de 17 h"></label>
<label>Votre message<textarea name="probleme" required rows="3" maxlength="500" placeholder="Décrivez la panne en quelques mots…"></textarea></label>
<button class="btn chat" type="submit" disabled><?=$ic('wa')?>Continuer sur WhatsApp</button>
<noscript>Activez JavaScript ou appelez-nous directement.</noscript></form></div></section>
