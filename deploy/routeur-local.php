<?php // Serveur de test : php -S localhost:8000 -t public deploy/routeur-local.php
$f = __DIR__ . '/../public' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_file($f)) return false;
require __DIR__ . '/../public/index.php';
