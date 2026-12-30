<?php
declare(strict_types=1);

function config(string $cle): mixed
{
    static $c;
    $c ??= array_merge(
        require __DIR__ . '/config.php',
        array_filter(is_file(__DIR__ . '/../config.local.php') ? require __DIR__ . '/../config.local.php' : [], fn ($v) => $v !== '')
    );
    return $c[$cle] ?? '';
}

function contenu(string $nom): array
{
    return json_decode(file_get_contents(__DIR__ . "/../contenu/$nom.json"), true, 512, JSON_THROW_ON_ERROR);
}

function e(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }

function img(string $f): string { return '/assets/img/' . $f; }

function version(string $f): string { return '/assets/' . $f . '?v=' . substr(md5_file(__DIR__ . '/../public/assets/' . $f), 0, 8); }

function fleche(): string
{
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8.5 7H17v8.5"/></svg>';
}

function icone(string $n): string
{
    static $i;
    $i ??= contenu('icones');
    return '<svg class="ico" viewBox="0 0 44 44" aria-hidden="true">' . $i[$n] . '</svg>';
}

/** Bouton signature : une pastille et un rond qui se rejoignent au survol. */
function bouton(string $lien, string $texte, string $style = 'vert', string $attr = ''): string
{
    return '<a class="duo ' . $style . '" href="' . e($lien) . '" ' . $attr . '><span>' . $texte . '</span><i>' . fleche() . '</i></a>';
}

function whatsapp(string $message = 'Bonjour Maison Harmony, je souhaite parler de mon intérieur.'): string
{
    $n = preg_replace('/\D/', '', (string) config('whatsapp'));
    return $n ? "https://wa.me/$n?text=" . rawurlencode($message) : '/projet';
}

function jeton(): string
{
    $f = __DIR__ . '/../stockage/.cle';
    if (!is_file($f)) { @file_put_contents($f, bin2hex(random_bytes(32))); @chmod($f, 0600); }
    $t = (string) time();
    return $t . '.' . hash_hmac('sha256', $t, (string) @file_get_contents($f));
}

function jetonValide(string $j): bool
{
    [$t, $h] = array_pad(explode('.', $j, 2), 2, '');
    $cle = (string) @file_get_contents(__DIR__ . '/../stockage/.cle');
    $age = time() - (int) $t;
    return $cle !== '' && hash_equals(hash_hmac('sha256', $t, $cle), $h) && $age >= 3 && $age < 86400;
}

function logoWhatsapp(): string
{
    return '<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 4.5A11.3 11.3 0 0 0 6.2 21.4L4.6 27.4l6.2-1.6A11.3 11.3 0 1 0 16 4.5Z" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linejoin="round"/><path d="M12.100 10.200c.5 0 .8 0 1 .6l.9 2.100c.1.300 0 .6-.2.9l-.8 1c.9 1.700 2.200 2.900 3.900 3.700l1.100-1.200c.3-.3.600-.3.9-.200l2 1c.5.200.600.5.500 1-.2 1.500-1.600 2.500-3.200 2.200-4.300-.8-7.700-4.100-8.500-8.200-.200-1.500 1-2.900 2.400-2.900Z" fill="currentColor"/></svg>';
}

/** Espaces insécables devant la ponctuation double, dans le texte seulement. */
function typo(string $h): string
{
    return preg_replace_callback('/>[^<]+</u', fn ($m) => str_replace([' :', ' ;', ' ?', ' !', '« ', ' »'], ["\u{a0}:", "\u{a0};", "\u{a0}?", "\u{a0}!", "«\u{a0}", "\u{a0}»"], $m[0]), $h);
}
