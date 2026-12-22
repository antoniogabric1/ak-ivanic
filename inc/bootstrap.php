<?php
/**
 * Zajedničke funkcije za javne stranice i admin.
 * AK Ivanić-Grad. Pisano obrambeno: nijedna funkcija ne smije srušiti javnu stranicu.
 *
 * Namjerno BEZ declare(strict_types=1) - na hostingu se ne može testirati,
 * a stroga provjera tipova bi na sitnici srušila cijelu naslovnicu.
 */

define('AK_ROOT',       dirname(__DIR__));
define('AK_DATA',       AK_ROOT . '/data');
define('AK_NEWS_FILE',  AK_DATA . '/vijesti.json');
define('AK_SEED_FILE',  AK_DATA . '/vijesti.pocetna.json');
define('AK_AUTH_FILE',  AK_DATA . '/auth.php');
define('AK_TRY_FILE',   AK_DATA . '/prijave.json');
define('AK_UPLOAD_DIR', AK_ROOT . '/slike/vijesti');
define('AK_UPLOAD_REL', 'slike/vijesti');
define('AK_SITE',       'https://ak-ivanic-grad.hr');
// Najveća fotografija: 8 MB, ali nikad više od onoga što poslužitelj dopušta.
function ak_ini_bytes($v) {
    $v = trim((string)$v);
    if ($v === '') return 0;
    $zadnji = strtolower($v[strlen($v) - 1]);
    $broj = (int)$v;
    if ($zadnji === 'g') $broj *= 1024 * 1024 * 1024;
    elseif ($zadnji === 'm') $broj *= 1024 * 1024;
    elseif ($zadnji === 'k') $broj *= 1024;
    return $broj;
}
$ak_limit = 8 * 1024 * 1024;
foreach (array('upload_max_filesize', 'post_max_size') as $ak_kljuc) {
    $ak_b = ak_ini_bytes(ini_get($ak_kljuc));
    if ($ak_b > 0 && $ak_b < $ak_limit) $ak_limit = $ak_b;
}
define('AK_MAX_UPLOAD', $ak_limit);
define('AK_MAX_WIDTH',  1600);              // šira slika se smanjuje na ovo

/* ------------------------------------------------------------------ */
/* Osnovno                                                             */
/* ------------------------------------------------------------------ */

/** Pretvori tekst u siguran HTML (za ispis u atribute i tekst). */
function ak_esc($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/** Apsolutni URL stranice, npr. ak_url('vijesti.html'). */
function ak_url($path = '') {
    $path = ltrim((string)$path, '/');
    return AK_SITE . '/' . $path;
}

/** Očisti spremljenu putanju slike u oblik "slike/vijesti/ime.jpg". */
function ak_asset($path) {
    $path = trim((string)$path);
    if ($path === '') return '';
    $path = preg_replace('~^https?://[^/]+/~i', '', $path);
    return ltrim((string)$path, '/');
}

/* ------------------------------------------------------------------ */
/* Vijesti: čitanje i spremanje                                         */
/* ------------------------------------------------------------------ */

/**
 * Sve vijesti, najnovija prva. Nikad ne baca iznimku i nikad ne vraća
 * ništa osim polja - ako je datoteka pokvarena, stranica se prikaže prazna
 * umjesto da pukne.
 */
function ak_news_all() {
    static $cache = null;
    if ($cache !== null) return $cache;

    $file = AK_NEWS_FILE;
    if (!is_file($file) && is_file(AK_SEED_FILE)) {
        $file = AK_SEED_FILE;   // prvi put: početni sadržaj iz repozitorija
    }
    if (!is_file($file) || !is_readable($file)) {
        $cache = array();
        return $cache;
    }

    $raw = @file_get_contents($file);
    if ($raw === false || trim($raw) === '') {
        $cache = array();
        return $cache;
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        $cache = array();
        return $cache;
    }

    $out = array();
    foreach ($data as $n) {
        if (!is_array($n)) continue;
        if (!isset($n['slug']) || trim((string)$n['slug']) === '') continue;
        $out[] = ak_news_normalize($n);
    }

    usort($out, 'ak_news_cmp');
    $cache = $out;
    return $cache;
}

/** Usporedba za sortiranje: noviji datum prvi, kod istog datuma noviji unos prvi. */
function ak_news_cmp($a, $b) {
    $c = strcmp((string)$b['datum'], (string)$a['datum']);
    if ($c !== 0) return $c;
    return strcmp((string)$b['izmijenjeno'], (string)$a['izmijenjeno']);
}

/** Popuni sva polja koja neka vijest možda nema, da predlošci ne moraju provjeravati. */
function ak_news_normalize($n) {
    $d = array(
        'slug' => '', 'datum' => '', 'oznaka' => 'Iz kluba', 'naslov' => '',
        'sazetak' => '', 'opis' => '', 'og_opis' => '',
        'slika' => '', 'slika_alt' => '', 'slika_w' => 0, 'slika_h' => 0,
        'slika_share' => '', 'cta' => '', 'tekst' => '',
        'objavljeno' => true, 'izmijenjeno' => '',
    );
    foreach ($d as $k => $v) {
        if (!array_key_exists($k, $n)) $n[$k] = $v;
    }
    $n['slug']        = (string)$n['slug'];
    $n['naslov']      = (string)$n['naslov'];
    $n['oznaka']      = (string)$n['oznaka'];
    $n['tekst']       = (string)$n['tekst'];
    $n['slika']       = ak_asset($n['slika']);
    $n['slika_share'] = ak_asset($n['slika_share']);
    $n['slika_w']     = (int)$n['slika_w'];
    $n['slika_h']     = (int)$n['slika_h'];
    $n['objavljeno']  = !empty($n['objavljeno']);
    $n['datum']       = ak_date_iso($n['datum']);
    return $n;
}

/** Samo objavljene vijesti (skice se ne prikazuju javno). */
function ak_news_public() {
    $out = array();
    foreach (ak_news_all() as $n) {
        if ($n['objavljeno']) $out[] = $n;
    }
    return $out;
}

/** Jedna vijest po slugu, ili null. */
function ak_news_find($slug) {
    $slug = (string)$slug;
    foreach (ak_news_all() as $n) {
        if ($n['slug'] === $slug) return $n;
    }
    return null;
}

/**
 * Spremi sve vijesti. Piše u privremenu datoteku pa je preimenuje, tako da
 * prekid usred pisanja ne ostavi polupraznu datoteku.
 * Vraća prazan string ako je uspjelo, inače poruku o grešci na hrvatskom.
 */
function ak_news_save($items) {
    if (!is_dir(AK_DATA)) {
        @mkdir(AK_DATA, 0755, true);
    }
    if (!is_dir(AK_DATA) || !is_writable(AK_DATA)) {
        return 'Mapa /data nije dostupna za pisanje. U cPanelu joj postavi dozvolu 755.';
    }

    $json = json_encode(array_values($items),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return 'Vijesti se ne mogu pretvoriti u zapis (greška u tekstu).';
    }

    $tmp = AK_NEWS_FILE . '.tmp';
    if (@file_put_contents($tmp, $json, LOCK_EX) === false) {
        return 'Spremanje nije uspjelo. Provjeri dozvole mape /data.';
    }
    if (!@rename($tmp, AK_NEWS_FILE)) {
        @unlink($tmp);
        return 'Spremanje nije uspjelo pri zamjeni datoteke.';
    }
    @chmod(AK_NEWS_FILE, 0644);
    return '';
}

/* ------------------------------------------------------------------ */
/* Slug i datumi                                                        */
/* ------------------------------------------------------------------ */

/** "Prvi Kids Advent Run" -> "prvi-kids-advent-run" */
function ak_slug($t) {
    $map = array(
        'č'=>'c','ć'=>'c','ž'=>'z','š'=>'s','đ'=>'d',
        'Č'=>'c','Ć'=>'c','Ž'=>'z','Š'=>'s','Đ'=>'d',
        'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ä'=>'a','ö'=>'o','ü'=>'u',
    );
    $t = strtr((string)$t, $map);
    $t = function_exists('mb_strtolower') ? mb_strtolower($t, 'UTF-8') : strtolower($t);
    $t = preg_replace('~[^a-z0-9]+~u', '-', $t);
    $t = trim((string)$t, '-');
    if ($t === '') $t = 'vijest-' . date('Ymd-His');
    if (strlen($t) > 70) {
        $t = substr($t, 0, 70);
        $t = trim((string)preg_replace('~-[^-]*$~', '', $t), '-');
        if ($t === '') $t = 'vijest-' . date('Ymd-His');
    }
    return $t;
}

/** Vrati slug koji se još ne koristi (dodaje -2, -3 ... ako treba). */
function ak_slug_unique($slug, $osim = '') {
    $slug = ak_slug($slug);
    $zauzeti = array();
    foreach (ak_news_all() as $n) {
        if ($n['slug'] !== $osim) $zauzeti[$n['slug']] = true;
    }
    if (!isset($zauzeti[$slug])) return $slug;
    for ($i = 2; $i < 200; $i++) {
        if (!isset($zauzeti[$slug . '-' . $i])) return $slug . '-' . $i;
    }
    return $slug . '-' . date('His');
}

/** Datum u obliku YYYY-MM-DD, ili današnji ako je zapis neispravan. */
function ak_date_iso($v) {
    $v = trim((string)$v);
    if (preg_match('~^(\d{4})-(\d{2})-(\d{2})~', $v, $m)) {
        if (checkdate((int)$m[2], (int)$m[3], (int)$m[1])) {
            return $m[1] . '-' . $m[2] . '-' . $m[3];
        }
    }
    $ts = strtotime($v);
    return $ts ? date('Y-m-d', $ts) : date('Y-m-d');
}

/** "2026-12-19" -> "19. prosinca 2026." */
function ak_date_long($iso) {
    $mj = array(1=>'siječnja','veljače','ožujka','travnja','svibnja','lipnja',
                'srpnja','kolovoza','rujna','listopada','studenog','prosinca');
    $iso = ak_date_iso($iso);
    $d = (int)substr($iso, 8, 2);
    $m = (int)substr($iso, 5, 2);
    $y = substr($iso, 0, 4);
    if (!isset($mj[$m])) return $iso;
    return $d . '. ' . $mj[$m] . ' ' . $y . '.';
}

/* ------------------------------------------------------------------ */
/* Sažeci                                                              */
/* ------------------------------------------------------------------ */

/** Običan tekst iz HTML-a, skraćen na $len znakova. */
function ak_excerpt($html, $len = 170) {
    $t = strip_tags((string)$html);
    $t = html_entity_decode($t, ENT_QUOTES, 'UTF-8');
    $t = trim((string)preg_replace('~\s+~u', ' ', $t));
    if ($t === '') return '';
    $duljina = function_exists('mb_strlen') ? mb_strlen($t, 'UTF-8') : strlen($t);
    if ($duljina <= $len) return $t;
    $rez = function_exists('mb_substr') ? mb_substr($t, 0, $len, 'UTF-8') : substr($t, 0, $len);
    $zadnji = strrpos($rez, ' ');
    if ($zadnji !== false && $zadnji > $len * 0.6) $rez = substr($rez, 0, $zadnji);
    return rtrim($rez, " ,.;:-") . '…';
}

/** Tekst za karticu: ručni sažetak ako postoji, inače početak teksta. */
function ak_sazetak($n) {
    $s = trim((string)$n['sazetak']);
    return $s !== '' ? $s : ak_excerpt($n['tekst'], 170);
}

/** Tekst za <meta name="description">. */
function ak_opis($n) {
    $s = trim((string)$n['opis']);
    if ($s !== '') return $s;
    return ak_sazetak($n);
}

/* ------------------------------------------------------------------ */
/* Čišćenje HTML-a iz uređivača                                        */
/* ------------------------------------------------------------------ */

/** Oznake koje smiju ostati, s popisom dopuštenih atributa. */
function ak_allowed_tags() {
    return array(
        'p'          => array('class'),
        'br'         => array(),
        'strong'     => array(),
        'b'          => array(),
        'em'         => array(),
        'i'          => array(),
        'u'          => array(),
        's'          => array(),
        'ul'         => array('class'),
        'ol'         => array('class'),
        'li'         => array(),
        'h2'         => array(),
        'h3'         => array(),
        'h4'         => array(),
        'a'          => array('href', 'title', 'target', 'rel'),
        'blockquote' => array(),
        'img'        => array('src', 'alt', 'width', 'height', 'class', 'loading', 'decoding'),
        'figure'     => array(),
        'figcaption' => array(),
        'table'      => array('class'),
        'thead'      => array(),
        'tbody'      => array(),
        'tfoot'      => array(),
        'tr'         => array('class'),
        'th'         => array('colspan', 'rowspan', 'class'),
        'td'         => array('colspan', 'rowspan', 'class'),
        'hr'         => array(),
        'div'        => array('class'),
        'span'       => array('class'),
    );
}

/** Samo ove vrijednosti atributa class smiju proći (dizajn stranice). */
function ak_allowed_classes() {
    return array('okvir', 'r', 'rez', 'rez-scroll', 'top', 'dnevni', 'potpis', 'foto');
}

/** Je li poveznica sigurna (bez javascript:, data: i sličnog). */
function ak_safe_url($url) {
    $url = trim((string)$url);
    if ($url === '') return '';
    if (preg_match('~^([a-z][a-z0-9+.\-]*):~i', $url, $m)) {
        $shema = strtolower($m[1]);
        if (!in_array($shema, array('http', 'https', 'mailto', 'tel'), true)) return '';
    }
    if (preg_match('~[\x00-\x1f]~', $url)) return '';
    return $url;
}

/**
 * Propusti samo dopuštene oznake i atribute. Sve ostalo se razmota
 * (tekst ostaje, oznaka nestane). Koristi DOM ako je dostupan, inače
 * grubi strip_tags kao zadnju liniju obrane.
 */
function ak_sanitize_html($html) {
    $html = trim((string)$html);
    if ($html === '') return '';

    if (!class_exists('DOMDocument')) {
        return ak_sanitize_fallback($html);
    }

    $prije = libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    $ucitano = @$doc->loadHTML(
        '<?xml encoding="utf-8" ?><html><body><div id="ak-korijen">' . $html . '</div></body></html>'
    );
    libxml_clear_errors();
    libxml_use_internal_errors($prije);

    if (!$ucitano) {
        return ak_sanitize_fallback($html);
    }

    $korijen = $doc->getElementById('ak-korijen');
    if (!$korijen) {
        // getElementById zna zakazati bez DTD-a; nađi ga ručno
        foreach ($doc->getElementsByTagName('div') as $d) {
            if ($d->getAttribute('id') === 'ak-korijen') { $korijen = $d; break; }
        }
    }
    if (!$korijen) return ak_sanitize_fallback($html);

    ak_clean_node($korijen);
    ak_wrap_tables($doc, $korijen);

    $out = '';
    foreach ($korijen->childNodes as $dijete) {
        $dio = $doc->saveHTML($dijete);
        if ($dio !== false) $out .= $dio;
    }
    $out = str_replace('<?xml encoding="utf-8" ?>', '', $out);
    return trim($out);
}

/** Rekurzivno očisti jedan čvor i svu djecu. */
function ak_clean_node($node) {
    $dopusteno = ak_allowed_tags();
    $klase     = ak_allowed_classes();

    // kopija popisa djece, jer se tijekom obrade mijenja
    $djeca = array();
    foreach ($node->childNodes as $d) $djeca[] = $d;

    foreach ($djeca as $dijete) {
        if ($dijete->nodeType === XML_TEXT_NODE) continue;

        if ($dijete->nodeType === XML_COMMENT_NODE || $dijete->nodeType === XML_PI_NODE) {
            $node->removeChild($dijete);
            continue;
        }
        if ($dijete->nodeType !== XML_ELEMENT_NODE) {
            $node->removeChild($dijete);
            continue;
        }

        $ime = strtolower($dijete->nodeName);

        // opasne oznake idu van zajedno sa sadržajem
        if (in_array($ime, array('script', 'style', 'iframe', 'object', 'embed',
                                 'form', 'input', 'button', 'select', 'textarea',
                                 'link', 'meta', 'base', 'svg', 'math'), true)) {
            $node->removeChild($dijete);
            continue;
        }

        if (!isset($dopusteno[$ime])) {
            // nepoznata oznaka: zadrži sadržaj, makni omotač
            ak_clean_node($dijete);
            while ($dijete->firstChild) {
                $node->insertBefore($dijete->firstChild, $dijete);
            }
            $node->removeChild($dijete);
            continue;
        }

        // atributi
        $atributi = array();
        if ($dijete->attributes) {
            foreach ($dijete->attributes as $a) $atributi[] = $a->nodeName;
        }
        foreach ($atributi as $naziv) {
            $n = strtolower($naziv);
            if (!in_array($n, $dopusteno[$ime], true)) {
                $dijete->removeAttribute($naziv);
                continue;
            }
            $vrijednost = $dijete->getAttribute($naziv);

            if ($n === 'href' || $n === 'src') {
                $cist = ak_safe_url($vrijednost);
                if ($cist === '') { $dijete->removeAttribute($naziv); }
                else { $dijete->setAttribute($naziv, $cist); }
            } elseif ($n === 'class') {
                $ostaje = array();
                foreach (preg_split('~\s+~', $vrijednost) as $k) {
                    if ($k !== '' && in_array($k, $klase, true)) $ostaje[] = $k;
                }
                if ($ostaje) { $dijete->setAttribute('class', implode(' ', $ostaje)); }
                else { $dijete->removeAttribute('class'); }
            } elseif ($n === 'width' || $n === 'height' || $n === 'colspan' || $n === 'rowspan') {
                $broj = (int)$vrijednost;
                if ($broj > 0) { $dijete->setAttribute($naziv, (string)$broj); }
                else { $dijete->removeAttribute($naziv); }
            } elseif ($n === 'target') {
                if ($vrijednost !== '_blank') { $dijete->removeAttribute($naziv); }
            } elseif ($n === 'loading') {
                if (!in_array($vrijednost, array('lazy', 'eager'), true)) $dijete->removeAttribute($naziv);
            } elseif ($n === 'decoding') {
                if (!in_array($vrijednost, array('async', 'sync', 'auto'), true)) $dijete->removeAttribute($naziv);
            }
        }

        // link koji se otvara u novoj kartici mora imati rel
        if ($ime === 'a' && $dijete->getAttribute('target') === '_blank') {
            $dijete->setAttribute('rel', 'noopener noreferrer');
        }
        // slika bez alt teksta nije greška, ali atribut mora postojati
        if ($ime === 'img') {
            if ($dijete->getAttribute('src') === '') {
                $node->removeChild($dijete);
                continue;
            }
            if (!$dijete->hasAttribute('alt')) $dijete->setAttribute('alt', '');
            $dijete->setAttribute('loading', 'lazy');
            $dijete->setAttribute('decoding', 'async');
        }

        ak_clean_node($dijete);
    }
}

/** Tablice dobiju klasu rez i omotač za vodoravno klizanje na mobitelu. */
function ak_wrap_tables($doc, $korijen) {
    $tablice = array();
    foreach ($korijen->getElementsByTagName('table') as $t) $tablice[] = $t;

    foreach ($tablice as $t) {
        $klasa = $t->getAttribute('class');
        if (strpos($klasa, 'rez') === false) {
            $t->setAttribute('class', trim($klasa . ' rez'));
        }
        $roditelj = $t->parentNode;
        if ($roditelj && $roditelj->nodeType === XML_ELEMENT_NODE
            && strtolower($roditelj->nodeName) === 'div'
            && strpos($roditelj->getAttribute('class'), 'rez-scroll') !== false) {
            continue;   // već omotana
        }
        $omot = $doc->createElement('div');
        $omot->setAttribute('class', 'rez-scroll');
        if ($roditelj) {
            $roditelj->insertBefore($omot, $t);
            $omot->appendChild($t);
        }
    }
}

/** Rezerva ako DOM nije dostupan: grubo, ali bez skripti. */
function ak_sanitize_fallback($html) {
    $popis = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><a>'
           . '<blockquote><img><table><thead><tbody><tr><th><td><hr><div><span>';
    $html = strip_tags($html, $popis);
    $html = preg_replace('~\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)~i', '', $html);
    $html = preg_replace('~(href|src)\s*=\s*("|\')\s*(javascript|data|vbscript):[^"\']*\2~i', '$1="#"', $html);
    return trim((string)$html);
}

/* ------------------------------------------------------------------ */
/* Oznake i kartice                                                    */
/* ------------------------------------------------------------------ */

/** Oznake koje Bruno može odabrati. */
function ak_tags() {
    return array('Najava', 'Izvještaj s utrke', 'Upisi', 'Obavijest', 'Iz kluba');
}

/** Adresa pojedinačne vijesti, npr. "vijest-skupstina-2026.html". */
function ak_news_link($n) {
    return 'vijest-' . rawurlencode($n['slug']) . '.html';
}

/**
 * Kartica vijesti. Isti HTML koristi i naslovnica i arhiva, pa se izgled
 * ne može razići između te dvije stranice.
 */
function ak_card($n) {
    $ima = $n['slika'] !== '';
    $cta = trim((string)$n['cta']);
    if ($cta === '') $cta = 'Pročitaj cijelu vijest →';

    $h = '<a class="news-card' . ($ima ? '' : ' bez-slike') . '" href="' . ak_esc(ak_news_link($n)) . '">' . "\n";
    if ($ima) {
        $h .= '<img src="' . ak_esc($n['slika']) . '" alt="' . ak_esc($n['slika_alt']) . '"';
        if ($n['slika_w'] > 0 && $n['slika_h'] > 0) {
            $h .= ' width="' . $n['slika_w'] . '" height="' . $n['slika_h'] . '"';
        }
        $h .= ' loading="lazy" decoding="async">' . "\n";
    }
    $h .= '<div class="txt">' . "\n";
    $h .= '<span class="when">' . ak_esc(ak_date_long($n['datum'])) . '</span>'
        . '<span class="tag">' . ak_esc($n['oznaka']) . '</span>' . "\n";
    $h .= '<h3>' . ak_esc($n['naslov']) . '</h3>' . "\n";
    $h .= '<p>' . ak_esc(ak_sazetak($n)) . '</p>' . "\n";
    $h .= '<span class="more">' . ak_esc($cta) . '</span>' . "\n";
    $h .= '</div>' . "\n" . '</a>';
    return $h;
}

/* ------------------------------------------------------------------ */
/* Prijava                                                             */
/* ------------------------------------------------------------------ */

/** Pokreni sesiju s istim postavkama svugdje (admin i javne stranice). */
function ak_session_start() {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    if (headers_sent()) return;

    $https = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
          || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
          || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

    session_name('AKADMIN');
    if (PHP_VERSION_ID >= 70300) {
        @session_set_cookie_params(array(
            'lifetime' => 0, 'path' => '/', 'httponly' => true,
            'samesite' => 'Lax', 'secure' => $https,
        ));
    } else {
        @session_set_cookie_params(0, '/', '', $https, true);
    }
    @session_start();
}

/** Je li netko prijavljen kao urednik. Ne pokreće sesiju bez potrebe. */
function ak_is_admin() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return !empty($_SESSION['ak_admin']);
    }
    if (empty($_COOKIE['AKADMIN'])) return false;   // bez kolačića sigurno nije prijavljen
    ak_session_start();
    return !empty($_SESSION['ak_admin']);
}

/** Spremljeni hash lozinke, ili null ako lozinka još nije postavljena. */
function ak_auth_hash() {
    if (!is_file(AK_AUTH_FILE)) return null;
    $h = @include AK_AUTH_FILE;
    return (is_string($h) && $h !== '') ? $h : null;
}

/** Zapiši novi hash lozinke. Vraća '' ako je uspjelo, inače poruku. */
function ak_auth_save($lozinka) {
    if (!is_dir(AK_DATA)) @mkdir(AK_DATA, 0755, true);
    if (!is_dir(AK_DATA) || !is_writable(AK_DATA)) {
        return 'Mapa /data nije dostupna za pisanje. U cPanelu joj postavi dozvolu 755.';
    }
    $hash = password_hash((string)$lozinka, PASSWORD_DEFAULT);
    if (!is_string($hash) || $hash === '') return 'Lozinku nije moguće zaštititi na ovom poslužitelju.';

    $kod = "<?php\n// Zaštićena lozinka za /admin. Ne dijeli ovu datoteku i ne stavljaj je u git.\nreturn " . var_export($hash, true) . ";\n";
    $tmp = AK_AUTH_FILE . '.tmp';
    if (@file_put_contents($tmp, $kod, LOCK_EX) === false) return 'Lozinku nije moguće spremiti.';
    if (!@rename($tmp, AK_AUTH_FILE)) { @unlink($tmp); return 'Lozinku nije moguće spremiti.'; }
    @chmod(AK_AUTH_FILE, 0600);
    return '';
}

/**
 * Usporavanje pogađanja lozinke: nakon 8 promašaja pauza od 15 minuta.
 * Broji se u datoteci jer napadač može obrisati kolačić sesije.
 */
function ak_try_state() {
    $d = array('broj' => 0, 'do' => 0);
    if (!is_file(AK_TRY_FILE)) return $d;
    $raw = @file_get_contents(AK_TRY_FILE);
    if ($raw === false) return $d;
    $j = json_decode($raw, true);
    if (!is_array($j)) return $d;
    return array('broj' => isset($j['broj']) ? (int)$j['broj'] : 0,
                 'do'   => isset($j['do'])   ? (int)$j['do']   : 0);
}

function ak_try_write($broj, $do) {
    if (!is_dir(AK_DATA)) return;
    @file_put_contents(AK_TRY_FILE, json_encode(array('broj' => (int)$broj, 'do' => (int)$do)), LOCK_EX);
}

/** Koliko sekundi je prijava još zaključana (0 ako nije). */
function ak_try_locked() {
    $s = ak_try_state();
    return ($s['do'] > time()) ? ($s['do'] - time()) : 0;
}

function ak_try_fail() {
    $s = ak_try_state();
    $broj = $s['broj'] + 1;
    $do = ($broj >= 8) ? (time() + 900) : 0;
    if ($broj >= 8) $broj = 0;      // nakon zaključavanja kreni ispočetka
    ak_try_write($broj, $do);
}

function ak_try_reset() {
    if (is_file(AK_TRY_FILE)) @unlink(AK_TRY_FILE);
}

/* ------------------------------------------------------------------ */
/* CSRF                                                               */
/* ------------------------------------------------------------------ */

/** Token koji potvrđuje da obrazac dolazi s naše stranice. */
function ak_csrf() {
    ak_session_start();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = function_exists('random_bytes')
            ? bin2hex(random_bytes(16))
            : md5(uniqid((string)mt_rand(), true));
    }
    return $_SESSION['csrf'];
}

/** Provjeri token iz obrasca. */
function ak_csrf_ok() {
    ak_session_start();
    $poslan = isset($_POST['csrf']) ? (string)$_POST['csrf'] : '';
    if ($poslan === '' || empty($_SESSION['csrf'])) return false;
    return hash_equals((string)$_SESSION['csrf'], $poslan);
}
