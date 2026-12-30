<?php $etapes = contenu('methode'); $formules = contenu('formules');
$scenes = [
  ['Harmonie', 'fauteuil.webp', 'Fauteuil cannelé en velours vert sur un socle en noyer', 'Votre personnalité', 'Vos goûts et vos habitudes décident du style. Pas la mode du moment.', 'vase.webp'],
  ['Caractère', 'canape.webp', 'Canapé clair avec un coussin ocre et un coussin vert', 'Votre espace', 'Ses volumes, sa lumière et sa circulation guident chaque choix.', 'plante.webp'],
  ['Lumière', 'lampe.webp', 'Lampadaire au pied en noyer tourné et abat-jour ocre', 'Vos aspirations', 'Recevoir, se reposer, travailler : la pièce est pensée pour ce que vous y vivez.', 'plante.webp'],
];
$espaces = [['Salon', 'photos/salon-vague.webp', 'Recevoir et se retrouver'], ['Chambre', 'photos/chambre-verte.webp', 'Se reposer vraiment'], ['Cuisine', 'cuisine.jpg', 'Tout avoir à portée'], ['Bureau', 'bureau.jpg', 'Travailler l’esprit clair'], ['Salle à manger', 'photos/repas-orange.webp', 'Faire durer le repas']]; ?>
<section class="hero" data-hero aria-label="Présentation">
  <?php foreach ($scenes as $i => $s): ?>
  <div class="scene s<?= $i ?><?= $i ? '' : ' est-active' ?>" data-scene aria-hidden="<?= $i ? 'true' : 'false' ?>">
    <p class="geant" aria-hidden="true"><?php foreach (mb_str_split($s[0]) as $k => $l): ?><span style="--k:<?= $k ?>"><?= $l ?></span><?php endforeach ?></p>
    <img class="second" data-profondeur="-26" src="<?= img($s[5]) ?>" alt="">
    <img class="objet" data-profondeur="16" src="<?= img($s[1]) ?>" alt="<?= $s[2] ?>"<?= $i ? '' : ' fetchpriority="high"' ?>>
  </div>
  <?php endforeach ?>
  <div class="hero-bas">
    <div class="hero-texte">
      <h1>Un intérieur qui <em>vous</em> ressemble</h1>
      <div class="actions"><?= bouton('/reserver', 'Réserver un conseil') ?><a class="rond whats" href="<?= e(whatsapp()) ?>" aria-label="Écrire sur WhatsApp"><?= logoWhatsapp() ?></a><a class="lien" href="#commencer">Trouver ma formule</a></div>
    </div>
    <div class="verre">
      <div class="verre-textes" aria-live="polite"><?php foreach ($scenes as $i => $s): ?><div data-carte<?= $i ? ' hidden' : '' ?>><h2><?= $s[3] ?></h2><p><?= $s[4] ?></p></div><?php endforeach ?></div>
      <div class="verre-nav"><div class="jauge" aria-hidden="true"><i></i></div><button type="button" class="rond" data-prec aria-label="Scène précédente"><?= fleche() ?></button><button type="button" class="rond plein" data-suiv aria-label="Scène suivante"><?= fleche() ?></button></div>
    </div>
  </div>
</section>

<section class="large manifeste"><p data-lecture>Nous n’imposons pas un style. Nous partons de vous, de vos habitudes et de vos besoins, avant de parler de meubles ou de couleurs.</p></section>

<section class="aiguillage" id="commencer">
  <div class="large entete"><h2>Par où voulez-vous <em>commencer</em>&nbsp;?</h2><p>Trois portes d’entrée, selon l’aide dont vous avez besoin.</p></div>
  <div class="large galets">
    <a class="galet g1" href="/reserver"><h3>J’ai besoin d’un avis</h3><p>Couleurs, agencement, éclairage : un regard professionnel sur votre pièce.</p><span class="galet-fin">Réserver un conseil <i><?= fleche() ?></i></span></a>
    <a class="galet g2" href="/projet?service=conception"><h3>Je veux un projet à réaliser moi-même</h3><p>Plans, planches, références et budget, dans un dossier complet.</p><span class="galet-fin">Choisir la conception <i><?= fleche() ?></i></span></a>
    <a class="galet g3" href="/projet?service=accompagnement"><h3>Je veux être accompagné jusqu’au bout</h3><p>De la première idée à la mise en place finale de votre décoration.</p><span class="galet-fin">Me faire accompagner <i><?= fleche() ?></i></span></a>
  </div>
</section>

<section class="section">
  <div class="large entete"><h2>Quelle <em>pièce</em> vous attend&nbsp;?</h2><a class="lien" href="/realisations">Ouvrir la galerie</a></div>
  <div class="large volets" data-volets>
    <?php foreach ($espaces as $i => [$t, $f, $p]): ?>
    <a class="volet<?= $i ? '' : ' est-ouvert' ?>" href="/projet?espace=<?= rawurlencode($t) ?>"><img src="<?= img($f) ?>" alt="" loading="lazy"><span class="volet-texte"><strong><?= $t ?></strong><span><?= $p ?></span></span><i class="rond plein"><?= fleche() ?></i></a>
    <?php endforeach ?>
  </div>
</section>

<section class="famille">
  <img src="<?= img('photos/famille.webp') ?>" alt="Une famille réunie autour d’une table ronde en bois" loading="lazy">
  <div class="famille-bulle"><h2>On décore d’abord pour <em>ceux qui y vivent</em></h2><p>Les repas, les devoirs, les amis qui passent : la pièce doit suivre votre quotidien.</p><a class="lien clair" href="/services">Voir nos services</a></div>
</section>

<section class="section sable vague">
  <div class="large voir">
    <div class="voir-photo"><img src="<?= img('photos/nuancier.webp') ?>" alt="Décoratrice comparant les teintes d’un nuancier dans un atelier" loading="lazy"></div>
    <div class="pile"><h2>Voyez votre projet <em>avant</em> de le réaliser</h2><p class="chapo">Ambiances, couleurs, matières, meubles et plans : tout vous est montré. Vos remarques sont intégrées, puis vous validez.</p>
    <ul class="coches"><li>Planches d’ambiance et de couleurs</li><li>Planches de matériaux et de mobilier</li><li>Plans d’aménagement et budget prévisionnel</li></ul>
    <a class="lien" href="/methode">Découvrir la méthode</a></div>
  </div>
</section>

<section class="section">
  <div class="large ambiance" data-ambiance>
    <div class="cadre"><img src="<?= img('apres.jpg') ?>" alt="Salon aux murs sable"><img src="<?= img('olive.jpg') ?>" alt="Le même salon aux murs olive" loading="lazy"><img src="<?= img('terre.jpg') ?>" alt="Le même salon aux murs terre cuite" loading="lazy"></div>
    <div class="pile"><h2>La même pièce, une autre <em>humeur</em></h2>
      <div class="teintes" role="group" aria-label="Couleur du mur"><button type="button" aria-pressed="true"><i style="background:#E6D9C3"></i>Sable</button><button type="button" aria-pressed="false"><i style="background:#7C8561"></i>Olive</button><button type="button" aria-pressed="false"><i style="background:#B0714A"></i>Terre cuite</button></div>
      <div aria-live="polite"><p>Lumineux et calme. Il s’accorde avec tous les bois.</p><p hidden>Profond et reposant. Il met en valeur les tissus clairs et les plantes.</p><p hidden>Chaleureux et vivant. Il donne du caractère à une pièce où l’on reçoit.</p></div>
      <a class="lien" href="/reserver">Trouver ma couleur avec un conseil</a></div>
  </div>
</section>

<section class="section">
  <div class="large entete"><h2>Des ambiances pour <em>trouver la vôtre</em></h2><a class="lien" href="/realisations">Ouvrir la galerie</a></div>
  <div class="ruban" tabindex="0" aria-label="Ambiances, à faire défiler"><?php foreach (array_slice(contenu('inspirations'), 0, 7) as $p): ?><a href="/realisations"><img src="<?= img('photos/' . $p['image']) ?>" alt="<?= $p['alt'] ?>" loading="lazy"><span><?= $p['titre'] ?></span></a><?php endforeach ?></div>
</section>

<section class="section nuit">
  <div class="large entete"><h2>Deux formules pour aller <em>plus loin</em></h2><p>Le contenu exact est fixé dans votre devis, après analyse de votre demande.</p></div>
  <div class="large formules"><?php foreach ($formules as $f): ?><article class="formule <?= $f['id'] ?>"><h3><?= $f['titre'] ?></h3><p class="chapo"><?= $f['accroche'] ?></p><p><?= $f['texte'] ?></p><ul class="coches"><?php foreach (array_slice($f['points'], 0, 4) as $p): ?><li><?= $p ?></li><?php endforeach ?></ul><?= bouton('/projet?service=' . $f['id'], $f['bouton'], $f['id'] === 'conception' ? 'vert' : 'creme') ?></article><?php endforeach ?></div>
</section>

<section class="section">
  <div class="large entete"><h2>Six étapes, <em>sans mauvaise surprise</em></h2><a class="lien" href="/methode">La méthode en détail</a></div>
  <?php $fonds = ['photos/sourire.webp', 'photos/salon-vert.webp', 'photos/nuancier.webp', 'photos/palette.webp', 'matiere.jpg', 'photos/salon-bleu.webp']; ?>
  <div data-defile><ol class="chemin" tabindex="0" aria-label="Les six étapes, à faire défiler"><?php foreach ($etapes as $i => $s): ?><li><img class="fond" src="<?= img($fonds[$i]) ?>" alt="" loading="lazy"><img class="sceau" src="<?= img('embleme-couleur.png') ?>" alt="" loading="lazy"><span class="no"><?= $i + 1 ?></span><h3><?= $s['titre'] ?></h3><p><?= $s['texte'] ?></p><p class="obtenu"><?= $s['resultat'] ?></p></li><?php endforeach ?></ol>
  <div class="large defile"><div class="points" aria-hidden="true"><?php foreach ($etapes as $s): ?><i></i><?php endforeach ?></div><button type="button" class="rond" data-pause aria-label="Mettre le défilement en pause"><svg class="pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.500v14H7zM13.500 5H17v14h-3.500z"/></svg><svg class="lecture" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></button></div></div>
</section>

<section class="section sable vague">
  <div class="large entete"><h2>Des matières que l’on a envie de <em>toucher</em></h2><p>Nous aimons les matières naturelles et les textures authentiques. Les savoir-faire locaux ont leur place dès que le projet s’y prête.</p></div>
  <div class="large matieres"><?php foreach ([['bois2.jpg', 'Le bois', 'Chaud, vivant, il vieillit avec vous.'], ['laine.jpg', 'Les tissus épais', 'Ils adoucissent une pièce et absorbent le bruit.'], ['terre2.jpg', 'La terre cuite', 'Une couleur franche, façonnée à la main.']] as [$f, $t, $p]): ?><figure><img src="<?= img($f) ?>" alt="" loading="lazy"><figcaption><strong><?= $t ?></strong><?= $p ?></figcaption></figure><?php endforeach ?></div>
</section>

<section class="section">
  <div class="large cindy">
    <div class="portrait"><?php if (config('portrait')): ?><img src="<?= img(config('portrait')) ?>" alt="Cindy, fondatrice de Maison Harmony" loading="lazy"><?php else: ?><img src="<?= img('photos/vase.webp') ?>" alt="Vase en verre vert sur un buffet en bois, dans la lumière du soir" loading="lazy"><?php endif ?></div>
    <div class="bulle"><h2>Cindy <em>écoute</em> avant de dessiner</h2><p>Passionnée de décoration intérieure et formée au métier, elle met une chose avant toutes les autres : comprendre les personnes qui vont vivre dans le lieu.</p><?= bouton('/a-propos', 'Faire connaissance', 'creme') ?></div>
  </div>
</section>
