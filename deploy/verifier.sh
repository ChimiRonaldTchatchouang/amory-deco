#!/usr/bin/env bash
# Contrôles avant mise en ligne : syntaxe PHP, contenus lisibles, toutes les pages et tous leurs liens répondent.
set -euo pipefail
cd "$(dirname "$0")/.."
find app public deploy -name '*.php' -print0 | xargs -0 -n1 php -l >/dev/null
for f in contenu/*.json; do php -r 'json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);' "$f"; done
php -S 127.0.0.1:8099 -t public deploy/routeur-local.php >/dev/null 2>&1 & serveur=$!
trap 'kill $serveur' EXIT
sleep 1
php -r '
$b = "http://127.0.0.1:8099"; $vus = []; $file = array_map(fn ($u) => "/" . $u, array_keys(require "app/plan.php")); $ko = 0;
while ($file) { $u = strtok(array_shift($file), "#"); if (!$u || isset($vus[$u])) continue; $vus[$u] = 1;
  $h = @file_get_contents($b . $u, false, stream_context_create(["http" => ["ignore_errors" => true]]));
  if (!str_contains($http_response_header[0] ?? "", "200")) { echo "MANQUE $u\n"; $ko++; continue; }
  if (str_contains($h, "<html")) { if (preg_match("/Warning:|Notice:|Fatal error:/", $h)) { echo "ERREUR PHP $u\n"; $ko++; }
    preg_match_all("/(?:href|src)=\"(\/[^\"]*)\"/", $h, $m); foreach ($m[1] as $l) $file[] = html_entity_decode($l); } }
echo count($vus) . " adresses vérifiées\n"; exit($ko ? 1 : 0);'
