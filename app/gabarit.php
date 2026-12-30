<?php
$plein = $chemin === '' ? $page['titre'] : $page['titre'] . ' | Maison Harmony';
$reseaux = array_filter(['Instagram' => config('instagram'), 'Facebook' => config('facebook'), 'TikTok' => config('tiktok')]);
$actif = $page['parent'] ?? $chemin;
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($plein) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<?php if (!empty($page['cachee']) || !config('url')): ?><meta name="robots" content="noindex"><?php else: ?><link rel="canonical" href="<?= e(rtrim(config('url'), '/') . '/' . $chemin) ?>"><?php endif ?>
<meta property="og:title" content="<?= e($plein) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:image" content="<?= e(rtrim((string) config('url'), '/') . img('apres.jpg')) ?>">
<meta name="theme-color" content="#FFFDF9">
<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preload" href="/assets/fonts/instrument-serif-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= version('css/site.css') ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body<?= $chemin === '' ? ' class="avec-hero"' : '' ?> data-whatsapp="<?= e(preg_replace('/\D/', '', (string) config('whatsapp'))) ?>" data-smartsupp="<?= e((string) config('smartsupp')) ?>">
<a class="saut" href="#contenu">Aller au contenu</a>
<header class="tete">
  <a class="marque" href="/" aria-label="Maison Harmony, accueil"><img src="<?= img('embleme-couleur.png') ?>" alt="" width="46" height="56"><img src="<?= img('mot-couleur.png') ?>" alt="Maison Harmony by Cindy 2k" width="148" height="40"></a>
  <nav class="pilule" id="menu" aria-label="Menu principal">
    <?php foreach ($pages as $u => $p) if (!empty($p['menu'])): ?><a href="/<?= $u ?>"<?= $actif === $u ? ' aria-current="page"' : '' ?>><?= $p['menu'] ?></a><?php endif ?>
    <a class="seul-mobile" href="/questions">Questions fréquentes</a>
    <a class="seul-mobile" href="/projet">Démarrer mon projet</a>
  </nav>
  <div class="tete-fin"><?= bouton('/reserver', 'Réserver un conseil', 'vert petit') ?>
  <button class="burger" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu"><span></span><span></span></button></div>
</header>
<main id="contenu">
<?php ob_start(); require __DIR__ . '/pages/' . $page['fichier'] . '.php'; echo typo(ob_get_clean()) ?>
</main>
<footer class="pied">
  <div class="large pied-haut">
    <p class="pied-phrase">Votre intérieur commence par une conversation.</p>
    <div class="actions"><?= bouton('/reserver', 'Réserver un conseil', 'creme') ?><a class="lien clair" href="/projet">Démarrer mon projet</a></div>
  </div>
  <div class="large pied-grille">
    <div><p>L’harmonie entre votre espace, votre personnalité et vos aspirations.</p></div>
    <nav aria-label="Pied de page"><?php foreach ($pages as $u => $p) if (!empty($p['menu'])): ?><a href="/<?= $u ?>"><?= $p['menu'] ?></a><?php endif ?></nav>
    <nav aria-label="Aide"><a href="/questions">Questions fréquentes</a><a href="/projet">Démarrer mon projet</a><a href="/confidentialite">Confidentialité</a></nav>
    <div><?php if (config('telephone')): ?><a href="<?= e(whatsapp()) ?>"><?= e(config('telephone')) ?></a><?php endif ?><?php if (config('email')): ?><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a><?php endif ?>
    <?php foreach (['adresse', 'horaires'] as $c) if (config($c)): ?><p><?= e(config($c)) ?></p><?php endif ?>
    <?php foreach ($reseaux as $n => $u): ?><a href="<?= e($u) ?>" rel="noopener"><?= $n ?></a><?php endforeach ?></div>
  </div>
  <img class="pied-logo" src="<?= img('mot-clair.png') ?>" alt="" width="1452" height="393" loading="lazy">
  <p class="large pied-note">© <?= date('Y') ?> Maison Harmony by Cindy 2k. Tous droits réservés.</p>
</footer>
<a class="wa" href="<?= e(whatsapp()) ?>" aria-label="Écrire à Maison Harmony sur WhatsApp"><?= logoWhatsapp() ?><span>WhatsApp</span></a>
<div class="accord-chat" role="region" aria-label="Services tiers" hidden><p>Le chat est fourni par un service extérieur qui dépose des cookies. L’activer ?</p><div><button type="button" class="chip" data-accord="oui">Activer</button><button type="button" class="chip" data-accord="non">Non merci</button></div></div>
<script src="<?= version('js/site.js') ?>" defer></script>
</body>
</html>
