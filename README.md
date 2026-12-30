# Maison Harmony by Cindy 2k

Site vitrine en PHP 8, sans framework ni étape de compilation. Hébergement o2switch.

## Où modifier quoi

| Besoin | Fichier |
| --- | --- |
| Téléphone, WhatsApp, email, réseaux, Smartsupp, prix du conseil | `app/config.php` |
| Prestations, formules, étapes, questions, réalisations | `contenu/*.json` |
| Textes des pages | `app/pages/*.php` |
| Couleurs et mise en page | `public/assets/css/site.css` |
| Animations | `public/assets/js/site.js` |
| Photos | `public/assets/img/` |

Un réglage vide est masqué sur le site.

## Travailler en local

    php -S localhost:8000 -t public deploy/routeur-local.php
    bash deploy/verifier.sh

## Mettre en ligne

1. Chaque envoi sur `main` met à jour le site de test.
2. Production : GitHub > Actions > Déploiement > Run workflow > `production`.
3. Première installation : voir l'en-tête de `deploy/setup.sh`.

Chaque réservation ouvre WhatsApp avec un message prêt pour Cindy, et une copie part par email.
Les demandes reçues sont dans `stockage/demandes.jsonl`, hors du dossier public.

## Suite prévue

L'espace d'administration de Cindy remplacera les fichiers `contenu/*.json`.
