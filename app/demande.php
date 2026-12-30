<?php
declare(strict_types=1);
date_default_timezone_set('Africa/Douala');
// Réception d'une réservation de conseil ou d'une demande de projet. Enregistre la demande, puis prévient par e-mail.

function traiterDemande(array $p): array
{
    $court = fn (string $k, int $n) => mb_substr(trim(preg_replace('/[\r\n\t]+/u', ' ', (string) ($p[$k] ?? ''))), 0, $n);
    $d = [
        'espace'  => $court('espace', 60),
        'service' => $court('service', 80),
        'jour'    => $court('jour', 60),
        'moment'  => $court('moment', 30),
        'ville'   => $court('ville', 80),
        'budget'  => $court('budget', 60),
        'prenom'  => $court('prenom', 60),
        'contact' => $court('contact', 120),
        'projet'  => mb_substr(trim((string) ($p['projet'] ?? '')), 0, 1000),
    ];
    if (($p['site_web'] ?? '') !== '') return ['ok' => true];           // piège à robots

    $conseil = $d['jour'] !== '';
    $noms = $conseil ? ['moment' => 'le moment', 'ville' => 'la ville', 'prenom' => 'votre prénom', 'contact' => 'votre téléphone'] : ['espace' => 'l’espace', 'service' => 'le service', 'ville' => 'la ville', 'budget' => 'le budget', 'prenom' => 'votre prénom', 'contact' => 'votre téléphone ou votre email'];
    foreach ($noms as $k => $nom) {
        if ($d[$k] === '') return ['ok' => false, 'champ' => $k, 'message' => "Il manque $nom."];
    }
    if (!filter_var($d['contact'], FILTER_VALIDATE_EMAIL) && strlen(preg_replace('/\D/', '', $d['contact'])) < 8) {
        return ['ok' => false, 'champ' => 'contact', 'message' => 'Vérifiez votre téléphone ou votre email.'];
    }
    if (empty($p['accord'])) return ['ok' => false, 'champ' => 'accord', 'message' => 'Votre accord est nécessaire pour vous répondre.'];

    if (!jetonValide((string) ($p['jeton'] ?? ''))) return ['ok' => false, 'message' => 'L’envoi n’a pas pu être vérifié. Réessayez dans quelques secondes, ou rechargez la page.'];

    $dossier = __DIR__ . '/../stockage';
    // 5 demandes par heure et par adresse, sans conserver l'adresse en clair
    $ip = substr(hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . (string) @file_get_contents("$dossier/.cle")), 0, 24);
    $f = sys_get_temp_dir() . "/mh-$ip";
    $essais = array_filter(is_file($f) ? array_map('intval', file($f)) : [], fn ($t) => $t > time() - 3600);
    if (count($essais) >= 5) return ['ok' => false, 'message' => 'Vous avez déjà envoyé plusieurs demandes. Réessayez dans une heure, ou écrivez-nous sur WhatsApp.'];
    $essais[] = time();
    @file_put_contents($f, implode("\n", $essais));

    $d = ['date' => date('c')] + $d;
    $enregistre = @file_put_contents("$dossier/demandes.jsonl", json_encode(array_filter($d), JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX) !== false;

    $envoye = false;
    if (config('email') && config('expediteur')) {
        $texte = '';
        foreach (array_filter($d) as $k => $v) $texte .= ucfirst($k) . " : $v\n";
        $entetes = ['From' => 'Maison Harmony <' . config('expediteur') . '>', 'Content-Type' => 'text/plain; charset=UTF-8'];
        if (filter_var($d['contact'], FILTER_VALIDATE_EMAIL)) $entetes['Reply-To'] = $d['contact'];
        $sujet = '=?UTF-8?B?' . base64_encode($conseil ? "Conseil à confirmer : {$d['jour']}, {$d['prenom']}" : "Nouveau projet : {$d['espace']}, {$d['ville']}") . '?=';
        $envoye = @mail((string) config('email'), $sujet, $texte, $entetes);
    }
    if (!$enregistre && !$envoye) return ['ok' => false, 'message' => 'L’envoi n’a pas fonctionné. Votre texte est conservé : essayez par WhatsApp.'];
    return ['ok' => true];
}
