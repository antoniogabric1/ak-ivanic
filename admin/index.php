<?php
/**
 * Admin za vijesti Atletskog kluba Ivanić-Grad.
 * Prva posjeta traži postavljanje lozinke, poslije toga samo prijavu.
 */

require __DIR__ . '/../inc/bootstrap.php';
require __DIR__ . '/../inc/slike.php';

ak_session_start();

/* Ako hosting ne može pokrenuti sesiju, nema smisla ići dalje -
   bolje jasna poruka nego obrazac koji se vrti u krug. */
if (session_status() !== PHP_SESSION_ACTIVE) {
    ak_head('Greška');
    echo '<div class="card"><h1>Prijava trenutačno ne radi</h1>'
       . '<p class="err">Poslužitelj ne može pokrenuti sesiju, pa se nije moguće prijaviti. '
       . 'Najčešći uzrok je puna mapa za privremene datoteke na hostingu. Javi se Antoniju.</p></div>';
    ak_foot();
    exit;
}

$hash     = ak_auth_hash();
$akcija   = isset($_GET['a']) ? (string)$_GET['a'] : 'popis';
$post     = (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST');
$op       = isset($_POST['op']) ? (string)$_POST['op'] : '';
$greska   = '';
$napomena = '';
$v        = null;

/* ================================================================== */
/* 1. Prvo postavljanje lozinke                                        */
/* ================================================================== */
if ($hash === null) {
    if ($post && $op === 'postavi') {
        $p1 = isset($_POST['lozinka'])  ? (string)$_POST['lozinka']  : '';
        $p2 = isset($_POST['lozinka2']) ? (string)$_POST['lozinka2'] : '';
        $duljina = function_exists('mb_strlen') ? mb_strlen($p1, 'UTF-8') : strlen($p1);

        if ($duljina < 10)   { $greska = 'Lozinka mora imati barem 10 znakova.'; }
        elseif ($p1 !== $p2) { $greska = 'Dvije upisane lozinke nisu iste.'; }
        else {
            $greska = ak_auth_save($p1);
            if ($greska === '') {
                session_regenerate_id(true);
                $_SESSION['ak_admin'] = true;
                ak_try_reset();
                header('Location: index.php');
                exit;
            }
        }
    }

    ak_head('Postavi lozinku');
    ?>
    <div class="card">
      <h1>Dobro došao!</h1>
      <p class="muted">Ovo je prvo pokretanje. Postavi lozinku kojom ćeš se ubuduće prijavljivati
         za objavu vijesti. Zapiši je na sigurno mjesto - ne postoji automatsko vraćanje lozinke.</p>
      <?php if ($greska !== ''): ?><p class="err"><?= ak_esc($greska) ?></p><?php endif; ?>
      <form method="post">
        <input type="hidden" name="op" value="postavi">
        <input type="hidden" name="csrf" value="<?= ak_esc(ak_csrf()) ?>">
        <label>Nova lozinka (barem 10 znakova)
          <input type="password" name="lozinka" required minlength="10" autocomplete="new-password" autofocus></label>
        <label>Upiši lozinku još jednom
          <input type="password" name="lozinka2" required minlength="10" autocomplete="new-password"></label>
        <button class="btn" type="submit">Spremi lozinku</button>
      </form>
    </div>
    <?php
    ak_foot();
    exit;
}

/* ================================================================== */
/* 2. Odjava                                                           */
/* ================================================================== */
if ($post && $op === 'odjava') {
    $_SESSION = array();
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], !empty($p['secure']), !empty($p['httponly']));
    }
    session_destroy();
    header('Location: index.php');
    exit;
}

/* ================================================================== */
/* 3. Prijava                                                          */
/* ================================================================== */
if (!ak_is_admin()) {
    $zakljucano = ak_try_locked();

    if ($post && $op === 'prijava') {
        if ($zakljucano > 0) {
            $greska = 'Previše pokušaja. Pokušaj ponovno za ' . ceil($zakljucano / 60) . ' min.';
        } elseif (!ak_csrf_ok()) {
            $greska = 'Obrazac je istekao. Pokušaj ponovno.';
        } elseif (password_verify(isset($_POST['lozinka']) ? (string)$_POST['lozinka'] : '', $hash)) {
            session_regenerate_id(true);
            $_SESSION['ak_admin'] = true;
            ak_try_reset();
            header('Location: index.php');
            exit;
        } else {
            ak_try_fail();
            $greska = 'Pogrešna lozinka.';
            $zakljucano = ak_try_locked();
            if ($zakljucano > 0) {
                $greska = 'Previše pokušaja. Pokušaj ponovno za ' . ceil($zakljucano / 60) . ' min.';
            }
        }
    }

    ak_head('Prijava');
    ?>
    <div class="card">
      <h1>Prijava</h1>
      <?php if ($greska !== ''): ?><p class="err"><?= ak_esc($greska) ?></p><?php endif; ?>
      <form method="post">
        <input type="hidden" name="op" value="prijava">
        <input type="hidden" name="csrf" value="<?= ak_esc(ak_csrf()) ?>">
        <label>Lozinka
          <input type="password" name="lozinka" required autocomplete="current-password" autofocus
                 <?= $zakljucano > 0 ? 'disabled' : '' ?>></label>
        <button class="btn" type="submit" <?= $zakljucano > 0 ? 'disabled' : '' ?>>Prijavi se</button>
      </form>
    </div>
    <?php
    ak_foot();
    exit;
}

/* ================================================================== */
/* 4. Brisanje vijesti                                                 */
/* ================================================================== */
if ($post && $op === 'obrisi') {
    if (!ak_csrf_ok()) {
        $greska = 'Obrazac je istekao. Pokušaj ponovno.';
    } else {
        $slug = isset($_POST['slug']) ? (string)$_POST['slug'] : '';
        $ostaje = array();
        $nadjeno = false;
        foreach (ak_news_all() as $n) {
            if ($n['slug'] === $slug) { $nadjeno = true; continue; }
            $ostaje[] = $n;
        }
        if (!$nadjeno) {
            $greska = 'Ta vijest više ne postoji.';
        } else {
            $greska = ak_news_save($ostaje);
            if ($greska === '') { header('Location: index.php?p=obrisano'); exit; }
        }
    }
}

/* ================================================================== */
/* 5. Spremanje vijesti                                                */
/* ================================================================== */
if ($post && $op === 'spremi') {
    $slug_old = isset($_POST['slug_old']) ? (string)$_POST['slug_old'] : '';
    $postojeca = ($slug_old !== '') ? ak_news_find($slug_old) : null;

    // krećemo od postojećih podataka da se ne izgube polja kojih nema u obrascu
    $v = ($postojeca !== null) ? $postojeca : ak_news_normalize(array('slug' => 'novo'));

    $v['naslov']    = trim(isset($_POST['naslov'])  ? (string)$_POST['naslov']  : '');
    $v['datum']     = ak_date_iso(isset($_POST['datum']) ? (string)$_POST['datum'] : '');
    $v['sazetak']   = trim(isset($_POST['sazetak']) ? (string)$_POST['sazetak'] : '');
    $v['cta']       = trim(isset($_POST['cta'])     ? (string)$_POST['cta']     : '');
    $v['slika_alt'] = trim(isset($_POST['slika_alt']) ? (string)$_POST['slika_alt'] : '');
    $v['tekst']     = ak_sanitize_html(isset($_POST['tekst']) ? (string)$_POST['tekst'] : '');
    // ako nijedan gumb nije poslan (npr. Enter u polju), zadrži zatečeno stanje
    if (isset($_POST['objava'])) {
        $v['objavljeno'] = ((string)$_POST['objava'] !== 'skica');
    }

    $oznaka = isset($_POST['oznaka']) ? (string)$_POST['oznaka'] : '';
    $v['oznaka'] = in_array($oznaka, ak_tags(), true) ? $oznaka : 'Iz kluba';

    $v['slika']   = ak_asset(isset($_POST['slika']) ? (string)$_POST['slika'] : '');
    $v['slika_w'] = isset($_POST['slika_w']) ? (int)$_POST['slika_w'] : 0;
    $v['slika_h'] = isset($_POST['slika_h']) ? (int)$_POST['slika_h'] : 0;

    if (!ak_csrf_ok()) {
        $greska = 'Obrazac je istekao. Provjeri tekst ispod i klikni Objavi još jednom.';
    } else {
        if (!empty($_POST['makni_sliku'])) {
            $v['slika'] = ''; $v['slika_w'] = 0; $v['slika_h'] = 0;
        }
        // nova naslovna fotografija
        if (isset($_FILES['naslovna']) && is_array($_FILES['naslovna'])
            && (int)$_FILES['naslovna']['error'] !== UPLOAD_ERR_NO_FILE) {
            $up = ak_upload_image($_FILES['naslovna']);
            if (!$up['ok']) {
                $greska = $up['greska'];
            } else {
                $v['slika']   = $up['put'];
                $v['slika_w'] = $up['w'];
                $v['slika_h'] = $up['h'];
                if ($up['napomena'] !== '') $napomena = $up['napomena'];
            }
        }

        if ($greska === '' && $v['naslov'] === '') {
            $greska = 'Naslov je obavezan - bez njega vijest ne može na stranicu.';
        }
        if ($greska === '' && $v['tekst'] === '') {
            $greska = 'Tekst vijesti je prazan. Napiši barem jedan odlomak.';
        }

        if ($greska === '') {
            // slug se određuje samo jednom, kod prve objave, da se adresa ne mijenja
            if ($postojeca !== null) {
                $v['slug'] = $postojeca['slug'];
            } else {
                $v['slug'] = ak_slug_unique($v['naslov']);
            }
            $v['izmijenjeno'] = date('c');

            $items = ak_news_all();
            $nadjeno = false;
            foreach ($items as $i => $n) {
                if ($n['slug'] === $v['slug']) { $items[$i] = $v; $nadjeno = true; break; }
            }
            if (!$nadjeno) $items[] = $v;

            $greska = ak_news_save($items);
            if ($greska === '') {
                $p = $v['objavljeno'] ? 'objavljeno' : 'skica';
                header('Location: index.php?p=' . $p . '&s=' . rawurlencode($v['slug']));
                exit;
            }
        }
    }

    $akcija = 'uredi';      // nešto nije prošlo: vrati obrazac s upisanim tekstom
}

/* ================================================================== */
/* 6. Obrazac: nova vijest ili uređivanje                              */
/* ================================================================== */
if ($akcija === 'nova' || $akcija === 'uredi') {
    if ($v === null) {
        if ($akcija === 'uredi') {
            $v = ak_news_find(isset($_GET['s']) ? (string)$_GET['s'] : '');
            if ($v === null) {
                header('Location: index.php?p=nepostoji');
                exit;
            }
        } else {
            $v = ak_news_normalize(array('slug' => '', 'datum' => date('Y-m-d'), 'objavljeno' => true));
        }
    }
    $nova = ($v['slug'] === '' || $v['slug'] === 'novo');

    ak_head($nova ? 'Nova vijest' : 'Uredi vijest', true);
    ?>
    <div class="bar">
      <a href="index.php">← Sve vijesti</a>
      <form method="post" class="odjava-form">
        <input type="hidden" name="op" value="odjava">
        <input type="hidden" name="csrf" value="<?= ak_esc(ak_csrf()) ?>">
        <button type="submit" class="link-btn">Odjava</button>
      </form>
    </div>

    <?php if ($greska !== ''): ?><p class="err"><?= ak_esc($greska) ?></p><?php endif; ?>
    <?php if ($napomena !== ''): ?><p class="ok"><?= ak_esc($napomena) ?></p><?php endif; ?>

    <form method="post" class="card" enctype="multipart/form-data">
      <input type="hidden" name="op" value="spremi">
      <input type="hidden" name="csrf" value="<?= ak_esc(ak_csrf()) ?>">
      <input type="hidden" name="slug_old" value="<?= ak_esc($nova ? '' : $v['slug']) ?>">

      <h1><?= $nova ? 'Nova vijest' : 'Uredi vijest' ?></h1>

      <div class="dvoje">
        <label>Datum vijesti
          <input type="date" name="datum" value="<?= ak_esc($v['datum']) ?>" required></label>
        <label>Oznaka
          <select name="oznaka">
            <?php foreach (ak_tags() as $t): ?>
              <option<?= $t === $v['oznaka'] ? ' selected' : '' ?>><?= ak_esc($t) ?></option>
            <?php endforeach; ?>
          </select></label>
      </div>

      <label>Naslov
        <input type="text" name="naslov" value="<?= ak_esc($v['naslov']) ?>" required
               placeholder="npr. Tri postolja na utrci u Dugom Selu"></label>

      <label>Kratki opis <span class="muted">(1-2 rečenice; vidi se na popisu vijesti i u Googleu)</span>
        <textarea name="sazetak" rows="2" class="kratko"><?= ak_esc($v['sazetak']) ?></textarea></label>

      <label>Tekst vijesti
        <textarea id="tekst" name="tekst"><?= ak_esc($v['tekst']) ?></textarea></label>
      <p class="muted" id="bezEditora" hidden>
        Uređivač teksta se nije učitao (vjerojatno nema interneta ili ga blokira mreža).
        Možeš pisati i ovako, svaki odlomak u svoj red, ali bez podebljavanja.
      </p>

      <fieldset class="slika-box">
        <legend>Naslovna fotografija</legend>
        <?php if ($v['slika'] !== ''): ?>
          <div class="pregled">
            <img src="<?= ak_esc('../' . $v['slika']) ?>" alt="">
            <div>
              <p class="muted"><?= ak_esc($v['slika']) ?><?php
                 if ($v['slika_w'] > 0) echo ' (' . $v['slika_w'] . '×' . $v['slika_h'] . ')'; ?></p>
              <label class="inline"><input type="checkbox" name="makni_sliku" value="1"> Makni ovu fotografiju</label>
            </div>
          </div>
        <?php endif; ?>
        <input type="hidden" name="slika"   value="<?= ak_esc($v['slika']) ?>">
        <input type="hidden" name="slika_w" value="<?= (int)$v['slika_w'] ?>">
        <input type="hidden" name="slika_h" value="<?= (int)$v['slika_h'] ?>">
        <label><?= $v['slika'] !== '' ? 'Zamijeni drugom fotografijom' : 'Odaberi fotografiju s računala ili mobitela' ?>
          <input type="file" name="naslovna" accept="image/jpeg,image/png,image/webp,image/gif"></label>
        <label>Opis fotografije <span class="muted">(za slijepe osobe i Google; npr. „Djeca trče na stazi Zelenjak”)</span>
          <input type="text" name="slika_alt" value="<?= ak_esc($v['slika_alt']) ?>"></label>
        <p class="muted">Dopušteni su JPG, PNG, WEBP i GIF do 8 MB. Prevelike fotografije se same smanjuju.</p>
      </fieldset>

      <label>Tekst poveznice na popisu <span class="muted">(neobavezno)</span>
        <input type="text" name="cta" value="<?= ak_esc($v['cta']) ?>"
               placeholder="Pročitaj cijelu vijest →"></label>

      <div class="gumbi">
        <button class="btn" type="submit" name="objava" value="objavi">Objavi</button>
        <button class="btn ghost" type="submit" name="objava" value="skica">Spremi kao skicu</button>
        <?php if (!$nova): ?>
          <a class="btn ghost" href="<?= ak_esc('../' . ak_news_link($v)) ?>" target="_blank" rel="noopener">Pogledaj na stranici</a>
        <?php endif; ?>
      </div>
      <p class="muted">„Objavi” odmah stavlja vijest na stranicu. „Skica” je sprema, ali je nitko ne vidi dok je ne objaviš.</p>
    </form>
    <?php
    ak_foot();
    exit;
}

/* ================================================================== */
/* 7. Popis vijesti                                                    */
/* ================================================================== */
ak_head('Vijesti');
?>
<div class="bar">
  <strong>Vijesti kluba</strong>
  <form method="post" class="odjava-form">
    <input type="hidden" name="op" value="odjava">
    <input type="hidden" name="csrf" value="<?= ak_esc(ak_csrf()) ?>">
    <button type="submit" class="link-btn">Odjava</button>
  </form>
</div>

<?php
$p = isset($_GET['p']) ? (string)$_GET['p'] : '';
if ($p === 'objavljeno') echo '<p class="ok">Vijest je objavljena i vidi se na stranici.</p>';
if ($p === 'skica')      echo '<p class="ok">Vijest je spremljena kao skica. Nije javno vidljiva.</p>';
if ($p === 'obrisano')   echo '<p class="ok">Vijest je obrisana.</p>';
if ($p === 'nepostoji')  echo '<p class="err">Ta vijest ne postoji.</p>';
if ($greska !== '')      echo '<p class="err">' . ak_esc($greska) . '</p>';
?>

<p class="gumbi">
  <a class="btn" href="index.php?a=nova">+ Nova vijest</a>
  <a class="btn ghost" href="../vijesti.html" target="_blank" rel="noopener">Pogledaj stranicu</a>
</p>

<?php
$sve = ak_news_all();
if (!$sve) {
    echo '<p class="muted">Još nema nijedne vijesti. Klikni „Nova vijest”.</p>';
}
foreach ($sve as $n):
?>
  <div class="red">
    <div class="red-txt">
      <span class="tag"><?= ak_esc($n['oznaka']) ?></span>
      <?php if (!$n['objavljeno']): ?><span class="skica">Skica</span><?php endif; ?>
      <b><?= ak_esc($n['naslov']) ?></b>
      <span class="muted"><?= ak_esc(ak_date_long($n['datum'])) ?></span>
    </div>
    <div class="akcije">
      <a href="index.php?a=uredi&amp;s=<?= ak_esc(rawurlencode($n['slug'])) ?>">Uredi</a>
      <form method="post" onsubmit="return confirm('Sigurno obrisati vijest „<?= ak_esc(str_replace(array("'", '"'), '', $n['naslov'])) ?>”? Ovo se ne može poništiti.');">
        <input type="hidden" name="op" value="obrisi">
        <input type="hidden" name="csrf" value="<?= ak_esc(ak_csrf()) ?>">
        <input type="hidden" name="slug" value="<?= ak_esc($n['slug']) ?>">
        <button type="submit" class="link-btn obrisi">Obriši</button>
      </form>
    </div>
  </div>
<?php
endforeach;
ak_foot();


/* ================================================================== */
/* Izgled                                                              */
/* ================================================================== */

function ak_head($naslov, $editor = false) {
?><!doctype html>
<html lang="hr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= ak_esc($naslov) ?> · Admin AK Ivanić-Grad</title>
<link rel="icon" href="../favicon.svg" type="image/svg+xml">
<style>
:root{--green:#6CBB3C;--orange:#E2622C;--forest:#233B2C;--ink:#131613;--soft:#5A635A;--line:#DDE3D8;--bg:#F5F7F2}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;padding:24px 16px 60px}
.wrap{max-width:860px;margin:0 auto}
h1{font-size:1.5rem;margin:0 0 16px}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:clamp(18px,3vw,28px);margin-bottom:18px}
label{display:block;font-weight:600;font-size:.92rem;margin-bottom:16px}
label.inline{display:inline-flex;align-items:center;gap:8px;font-weight:400;font-size:.9rem;margin:6px 0 0}
input,select,textarea{width:100%;font:inherit;margin-top:6px;padding:11px 12px;border:1px solid var(--line);border-radius:8px;background:#fff;color:inherit}
input[type=file]{border:1px dashed var(--line);padding:14px 12px;background:#FAFCF8}
input[type=checkbox]{width:auto;margin:0}
textarea{min-height:240px;resize:vertical}
textarea.kratko{min-height:0}
.dvoje{display:grid;grid-template-columns:1fr 1fr;gap:16px}
fieldset{border:1px solid var(--line);border-radius:12px;padding:16px 18px;margin:0 0 18px}
legend{font-weight:700;font-size:.92rem;padding:0 6px}
.btn{display:inline-block;background:linear-gradient(90deg,#5DA636,#E2622C);color:#fff;border:0;border-radius:10px;padding:13px 22px;font:700 1rem/1.2 inherit;cursor:pointer;text-decoration:none}
.btn:disabled{opacity:.5;cursor:not-allowed}
.btn.ghost{background:#fff;color:var(--ink);border:1px solid var(--line)}
.gumbi{display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin:0 0 10px}
.bar{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:18px}
.bar a{color:var(--orange);text-decoration:none;font-weight:600}
.odjava-form{margin:0}
.red{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px 18px;margin-bottom:10px;display:flex;justify-content:space-between;gap:16px;align-items:center;flex-wrap:wrap}
.red-txt b{display:block;margin:2px 0}
.tag{font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;color:var(--green);font-weight:700}
.skica{font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700;color:#fff;background:var(--orange);border-radius:20px;padding:2px 9px;margin-left:8px}
.akcije{display:flex;gap:16px;align-items:center}
.akcije form{margin:0}
.akcije a,.link-btn{color:var(--soft);font:inherit;font-size:.92rem;text-decoration:none;background:0;border:0;cursor:pointer;padding:0}
.akcije a:hover{color:var(--orange)}
.obrisi:hover{color:#B3341A;text-decoration:underline}
.muted{color:var(--soft);font-size:.88rem;font-weight:400}
.err{background:#FDECE6;border:1px solid #F0C3AC;padding:12px 14px;border-radius:10px}
.ok{background:#EAF3E2;border:1px solid #C6DFB4;padding:12px 14px;border-radius:10px}
.pregled{display:flex;gap:14px;align-items:flex-start;margin-bottom:14px}
.pregled img{width:140px;height:100px;object-fit:cover;border-radius:10px;border:1px solid var(--line)}
.pregled p{margin:0}
@media(max-width:620px){.dvoje{grid-template-columns:1fr}.pregled{flex-direction:column}}
</style>
<?php if ($editor): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.5/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://cdn.jsdelivr.net/npm/tinymce-i18n@26.12.15/langs6/hr.js" onerror="window.akNemaHrvatski=1"></script>
<?php endif; ?>
</head>
<body>
<div class="wrap">
<?php
}

function ak_foot() {
?>
</div>
<script>
(function () {
  var polje = document.getElementById('tekst');
  if (!polje) return;

  if (!window.tinymce) {                       // uređivač se nije učitao
    var nota = document.getElementById('bezEditora');
    if (nota) nota.hidden = false;
    return;
  }

  tinymce.init({
    selector: '#tekst',
    height: 480,
    menubar: false,
    branding: false,
    promotion: false,
    language: window.akNemaHrvatski ? 'en' : 'hr',
    plugins: 'lists link image table autolink',
    toolbar: 'undo redo | blocks | bold italic | bullist numlist | link image table | removeformat',
    block_formats: 'Odlomak=p; Podnaslov=h2; Manji podnaslov=h3',
    content_style: 'body{font-family:system-ui,-apple-system,"Segoe UI",sans-serif;font-size:16px;line-height:1.6}',
    convert_urls: false,
    valid_elements: 'p[class],br,strong/b,em/i,u,s,ul[class],ol[class],li,h2,h3,h4,'
      + 'a[href|title|target|rel],blockquote,img[src|alt|width|height|class|loading|decoding],'
      + 'figure,figcaption,table[class],thead,tbody,tfoot,tr[class],'
      + 'th[colspan|rowspan|class],td[colspan|rowspan|class],hr,div[class],span[class]',
    images_upload_handler: function (blobInfo) {
      return new Promise(function (uspjeh, greska) {
        var podaci = new FormData();
        podaci.append('slika', blobInfo.blob(), blobInfo.filename());
        podaci.append('csrf', document.querySelector('input[name=csrf]').value);
        fetch('upload.php', { method: 'POST', body: podaci, credentials: 'same-origin' })
          .then(function (o) { return o.json(); })
          .then(function (d) {
            if (d && d.url) { uspjeh('/' + d.url); }
            else { greska({ message: (d && d.greska) ? d.greska : 'Slanje fotografije nije uspjelo.', remove: true }); }
          })
          .catch(function () {
            greska({ message: 'Slanje fotografije nije uspjelo. Provjeri vezu.', remove: true });
          });
      });
    }
  });
})();
</script>
</body>
</html>
<?php
}
