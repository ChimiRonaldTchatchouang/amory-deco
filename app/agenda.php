<?php $lienAgenda = (string) config('calendly'); ?>
<div class="agenda" data-calendly="<?= e($lienAgenda) ?>">
<?php if ($lienAgenda): ?><h3>Choisissez votre créneau</h3><p>Le jour et l’heure se réservent directement dans l’agenda de Cindy.</p><button type="button" class="duo vert" data-agenda><span>Afficher les créneaux</span><i><?= fleche() ?></i></button><p class="petit">L’agenda est fourni par Calendly, qui dépose des cookies.</p>
<?php else: ?><h3>Choisissez votre créneau</h3>
<form class="creneau" data-creneau data-numero="<?= e(preg_replace('/\D/', '', (string) config('whatsapp'))) ?>">
<p class="champ-titre">Le jour</p><div class="jours" data-jours role="group" aria-label="Jour souhaité"></div>
<p class="champ-titre">Le moment</p><div class="choix ligne"><?php foreach (['Le matin', 'L’après-midi', 'En fin de journée'] as $m): ?><label><input type="radio" name="moment" value="<?= $m ?>"><span><b><?= $m ?></b></span></label><?php endforeach ?></div>
<label class="champ">Votre prénom<input type="text" name="prenom" autocomplete="given-name" maxlength="60"></label>
<p class="erreur" role="alert" hidden></p>
<a class="duo vert" href="#" target="_blank" rel="noopener" data-envoyer><span>Demander ce créneau sur WhatsApp</span><i><?= logoWhatsapp() ?></i></a>
<p class="petit">Cindy vous confirme l’horaire exact par message.</p></form><?php endif ?>
</div>
