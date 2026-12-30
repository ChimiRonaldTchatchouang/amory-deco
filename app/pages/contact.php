<section class="ouverture large"><h1>Parlons de <em>votre intérieur</em></h1><p class="chapo">Une question, une envie, un doute ? Écrivez à Cindy. Elle vous répond directement.</p></section>
<section class="large contact">
<div class="contact-gauche">
<img src="<?= img('photos/orchidees.webp') ?>" alt="Salon lumineux avec des orchidées sur une table ronde">
<ul class="joindre">
<li><a href="<?= e(whatsapp()) ?>" target="_blank" rel="noopener"><span>WhatsApp</span><strong><?= e(config('telephone')) ?></strong></a></li>
<li><a href="tel:+<?= e(preg_replace('/\D/', '', (string) config('telephone'))) ?>"><span>Téléphone</span><strong><?= e(config('telephone')) ?></strong></a></li>
<li><a href="mailto:<?= e(config('email')) ?>"><span>Email</span><strong><?= e(config('email')) ?></strong></a></li>
<?php foreach (['adresse' => 'Adresse', 'horaires' => 'Horaires'] as $c => $t) if (config($c)): ?><li><div><span><?= $t ?></span><strong><?= e(config($c)) ?></strong></div></li><?php endif ?>
</ul></div>
<div class="agenda"><form class="creneau" data-message novalidate>
<h2>Écrire un message</h2>
<label class="champ">Votre prénom<input type="text" name="prenom" autocomplete="given-name" maxlength="60"></label>
<label class="champ">Votre message<textarea name="texte" rows="6" maxlength="1000"></textarea></label>
<p class="erreur" role="alert" hidden></p>
<a class="duo vert" href="#" target="_blank" rel="noopener" data-envoyer><span>Envoyer sur WhatsApp</span><i><?= logoWhatsapp() ?></i></a></form>
<?php require __DIR__ . '/../merci.php' ?></div></section>
<section class="section sable vague"><div class="large deux"><h2>Vous savez déjà <em>ce qu’il vous faut</em> ?</h2><div class="pile"><p class="chapo">Réservez un conseil pour une question précise, ou présentez votre projet en quatre questions.</p><div class="actions"><?= bouton('/reserver', 'Réserver un conseil') ?><a class="lien" href="/projet">Démarrer mon projet</a></div></div></div></section>
