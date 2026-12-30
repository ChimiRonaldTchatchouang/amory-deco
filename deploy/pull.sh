#!/usr/bin/env bash
# Lancé chaque minute par cron sur o2switch : si la branche prête à servir a changé sur GitHub, on la met en ligne.
# Même principe que tcfacile : le serveur va chercher le code, rien n'entre sur le serveur.
set -euo pipefail
main() {
  local repo branch app log
  repo=$(cd "$(dirname "$0")/.." && pwd)
  branch=$(git -C "$repo" rev-parse --abbrev-ref HEAD)
  app=${APP_DIR:-$HOME/apps/maison-harmony-${branch#deploy-}}
  log=$HOME/logs/maison-harmony-${branch#deploy-}.log
  exec 9>"$HOME/.maison-harmony-${branch}.lock"
  flock -n 9 || exit 0
  cd "$repo"
  git fetch -q origin "$branch"
  if [ "${FORCE:-0}" != 1 ] && [ "$(cat "$app/.version" 2>/dev/null)" = "$(git rev-parse "origin/$branch")" ]; then exit 0; fi
  git reset -q --hard "origin/$branch"
  mkdir -p "$app/stockage" "$(dirname "$log")"
  # Le code est remplacé ; les réglages du serveur et les demandes reçues sont conservés.
  rsync -a --delete --exclude config.local.php --exclude stockage/ --exclude .version --exclude .git/ --exclude .github/ ./ "$app/"
  chmod 700 "$app/stockage"
  [ "$branch" = deploy-production ] || printf 'User-agent: *\nDisallow: /\n' > "$app/public/robots.txt"
  git rev-parse HEAD > "$app/.version"   # écrit en dernier : un échec sera retenté à la minute suivante
  echo "$(date -Is) version $(cat REVISION 2>/dev/null || git rev-parse --short HEAD) en ligne" >> "$log"
}
main "$@"
