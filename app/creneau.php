<div class="agenda">
<form class="creneau" data-creneau method="post" action="/envoyer" novalidate>
<h3>Choisissez votre créneau</h3>
<p class="champ-titre">Votre question porte sur</p><div class="choix ligne"><?php foreach (['Les couleurs', 'L’agencement', 'Le mobilier', 'L’éclairage', 'Un peu de tout'] as $m): ?><label><input type="radio" name="projet" value="<?= $m ?>"><span><b><?= $m ?></b></span></label><?php endforeach ?></div>
<p class="champ-titre">Le jour</p><div class="jours" data-jours role="group" aria-label="Jour souhaité"></div>
<p class="champ-titre">Le moment</p><div class="choix ligne"><?php foreach (['Le matin', 'L’après-midi', 'En fin de journée'] as $m): ?><label><input type="radio" name="moment" value="<?= $m ?>"><span><b><?= $m ?></b></span></label><?php endforeach ?></div>
<div class="cote"><label class="champ">Votre prénom<input type="text" name="prenom" autocomplete="given-name" maxlength="60"></label><label class="champ">Votre téléphone<input type="tel" name="contact" autocomplete="tel" maxlength="30"></label></div>
<label class="champ">Votre ville<input type="text" name="ville" autocomplete="address-level2" maxlength="80"></label>
<input type="hidden" name="jour"><input type="hidden" name="service" value="Conseil en décoration"><input type="hidden" name="accord" value="1"><input type="hidden" name="jeton" value="<?= e(jeton()) ?>"><p class="piege" aria-hidden="true"><label>Ne pas remplir<input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></p>
<p class="erreur" role="alert" hidden></p>
<a class="duo vert" href="#" target="_blank" rel="noopener" data-envoyer><span>Réserver sur WhatsApp</span><i><?= logoWhatsapp() ?></i></a>
<p class="petit">Cindy vous confirme l’heure exacte par message. En réservant, vous acceptez qu’elle utilise ces informations pour vous répondre. <a href="/confidentialite">En savoir plus</a></p></form>
<?php require __DIR__ . '/merci.php' ?></div>
