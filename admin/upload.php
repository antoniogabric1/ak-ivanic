<?php
/**
 * Prima fotografije koje se ubacuju usred teksta (iz uređivača).
 * Odgovara u JSON-u: {"url":"slike/vijesti/..."} ili {"greska":"..."}.
 */

require __DIR__ . '/../inc/bootstrap.php';
require __DIR__ . '/../inc/slike.php';

ak_session_start();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

/** Pošalji odgovor i prekini. */
function ak_json($podaci, $kod = 200) {
    http_response_code($kod);
    echo json_encode($podaci, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    ak_json(array('greska' => 'Pogrešan način slanja.'), 405);
}
if (!ak_is_admin()) {
    ak_json(array('greska' => 'Nisi prijavljen. Osvježi stranicu i prijavi se ponovno.'), 403);
}
if (!ak_csrf_ok()) {
    ak_json(array('greska' => 'Obrazac je istekao. Osvježi stranicu i pokušaj ponovno.'), 403);
}
if (!isset($_FILES['slika'])) {
    ak_json(array('greska' => 'Fotografija nije primljena. Pokušaj ponovno.'), 400);
}

$r = ak_upload_image($_FILES['slika']);
if (!$r['ok']) {
    ak_json(array('greska' => $r['greska']), 400);
}

ak_json(array(
    'url'      => $r['put'],
    'w'        => $r['w'],
    'h'        => $r['h'],
    'napomena' => $r['napomena'],
));
