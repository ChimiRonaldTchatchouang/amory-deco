#!/usr/bin/env bash
# Installation sur o2switch, une seule fois par environnement, depuis cPanel > Terminal :
#   curl -fsSL https://raw.githubusercontent.com/ChimiRonaldTchatchouang/amory-deco/main/deploy/setup.sh -o ~/setup-mh.sh
#   DOMAINE=maison-harmony-cindy.com bash ~/setup-mh.sh              # test : test.maison-harmony-cindy.com
#   DOMAINE=maison-harmony-cindy.com bash ~/setup-mh.sh production   # site public
# Relançable sans risque. Ne remplace jamais config.local.php ni les demandes reçues.
set -euo pipefail
CIBLE=${1:-staging}
DOMAINE=${DOMAINE:-}
DEPOT=${DEPOT:-ChimiRonaldTchatchouang/amory-deco}
etape() { printf '\n==> %s\n' "$*"; }
echec() { printf '\nERREUR : %s\n' "$*" >&2; exit 1; }
[ -n "$DOMAINE" ] || echec "indique le domaine : DOMAINE=exemple.com bash ~/setup-mh.sh"
case "$CIBLE" in
  staging) FQDN="test.$DOMAINE" ;;
  production) FQDN=$DOMAINE ;;
  *) echec "usage : bash ~/setup-mh.sh [staging|production]" ;;
esac
BRANCHE=deploy-$CIBLE; APP=$HOME/apps/maison-harmony-$CIBLE; REPO=$HOME/repositories/maison-harmony-$CIBLE
domaines() { uapi --output=json DomainInfo list_domains; }

etape "PHP"
php -r 'exit(version_compare(PHP_VERSION, "8.1", ">=") && extension_loaded("mbstring") ? 0 : 1);' || echec "choisis PHP 8.3 avec mbstring dans cPanel > Sélectionner une version de PHP, puis relance."
php -r 'echo PHP_VERSION, "\n";'

etape "Domaine $FQDN"
domaines | grep -qF "\"$DOMAINE\"" || echec "$DOMAINE n'est pas sur cet hébergement. Ajoute-le dans cPanel > Domaines, puis relance."
if [ "$CIBLE" = staging ] && ! domaines | grep -qF "\"$FQDN\""; then
  uapi --output=json SubDomain addsubdomain domain=test "rootdomain=$DOMAINE" "dir=apps/maison-harmony-staging/public" >/dev/null 2>&1 || true
  domaines | grep -qF "\"$FQDN\"" || echec "crée $FQDN dans cPanel > Domaines (racine : apps/maison-harmony-staging/public), puis relance."
fi
echo "ok"

etape "Code (branche $BRANCHE)"
if [ ! -d "$REPO/.git" ]; then
  mkdir -p "$(dirname "$REPO")"
  if ! git clone -q --single-branch -b "$BRANCHE" "https://github.com/$DEPOT.git" "$REPO" 2>/dev/null; then
    cle=$HOME/.ssh/maison_harmony_deploy
    if [ ! -f "$cle" ]; then mkdir -p "$HOME/.ssh"; chmod 700 "$HOME/.ssh"; ssh-keygen -q -t ed25519 -N '' -C maison-harmony -f "$cle"; fi
    export GIT_SSH_COMMAND="ssh -i $cle -o IdentitiesOnly=yes -o StrictHostKeyChecking=accept-new"
    if ! git clone -q --single-branch -b "$BRANCHE" "git@github.com:$DEPOT.git" "$REPO" 2>/dev/null; then
      printf '\nDépôt privé, ou branche %s absente. Ajoute cette clé dans GitHub > Settings > Deploy keys (lecture seule), puis relance :\n\n' "$BRANCHE"; cat "$cle.pub"; exit 1
    fi
    git -C "$REPO" config core.sshCommand "$GIT_SSH_COMMAND"
  fi
fi
FORCE=1 bash "$REPO/deploy/pull.sh"
echo "ok"

etape "Réglages"
if [ ! -f "$APP/config.local.php" ]; then
  umask 077
  printf "<?php\n// Réglages propres à ce serveur. Ils passent avant app/config.php.\nreturn [\n    'url' => 'https://%s',\n    'expediteur' => 'contact@%s',\n    'email' => '',\n];\n" "$FQDN" "$DOMAINE" > "$APP/config.local.php"
  umask 022
fi
echo "$APP/config.local.php"

if [ "$CIBLE" = production ]; then
  etape "Racine du site"
  racine=$(uapi --output=json DomainInfo single_domain_data "domain=$FQDN" | php -r '$d = json_decode(stream_get_contents(STDIN), true); echo $d["result"]["data"]["documentroot"] ?? "";')
  [ -n "$racine" ] || echec "racine de $FQDN introuvable."
  # Le domaine principal du compte sert public_html : on n'y touche jamais sans accord explicite.
  if [ "$(readlink -f "$racine")" != "$(readlink -f "$APP/public")" ]; then
    if [ "$racine" = "$HOME/public_html" ] && [ "${CONFIRMER:-}" != oui ]; then echec "$FQDN utilise public_html, qui peut contenir d'autres sites. Relance avec CONFIRMER=oui si c'est voulu."; fi
    if [ -e "$racine" ] && [ ! -L "$racine" ]; then garde="$racine.avant-$(date +%Y%m%d-%H%M%S)"; mv "$racine" "$garde"; echo "Ancien contenu gardé dans $garde"; fi
    rm -f "$racine"; ln -s "$APP/public" "$racine"
  fi
  echo "$racine"
fi

etape "Mise à jour automatique"
ligne="* * * * * /bin/bash $REPO/deploy/pull.sh >/dev/null 2>&1"
actuel=$(crontab -l 2>/dev/null || true)
grep -qF "$REPO/deploy/pull.sh" <<<"$actuel" || { printf '%s\n%s\n' "$actuel" "$ligne" | sed '/^$/d' | crontab -; }
uapi SSL start_autossl_check >/dev/null 2>&1 || true
printf '\nTerminé : https://%s\n' "$FQDN"
