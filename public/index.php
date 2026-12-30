<?php
declare(strict_types=1);
require __DIR__ . '/../app/aide.php';

$chemin = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');

if ($chemin === 'envoyer' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    require __DIR__ . '/../app/demande.php';
    $r = traiterDemande($_POST);
    http_response_code($r['ok'] ? 200 : 422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($r, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($chemin === 'prestations') { header('Location: /services', true, 301); exit; }

$pages = require __DIR__ . '/../app/plan.php';
if ($chemin === 'sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($pages as $u => $p) if (empty($p['cachee'])) echo '<url><loc>' . e(rtrim((string) config('url'), '/') . '/' . $u) . '</loc></url>';
    exit('</urlset>');
}
$page = $pages[$chemin] ?? null;
if (!$page) { http_response_code(404); $page = ['fichier' => '404', 'titre' => 'Page introuvable', 'description' => '', 'cachee' => true]; }
require __DIR__ . '/../app/gabarit.php';
