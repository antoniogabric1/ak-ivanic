<?php
/**
 * Primanje i smanjivanje fotografija. Koristi samo GD, koji dolazi uz PHP na
 * cPanel hostingu. Ako GD slučajno nije uključen, slika se sprema u izvornoj
 * veličini umjesto da upload pukne.
 */

/** Poruka na hrvatskom za svaku grešku iz $_FILES. */
function ak_upload_error_text($kod) {
    switch ((int)$kod) {
        case UPLOAD_ERR_OK:         return '';
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:  return 'Fotografija je prevelika za poslužitelj. Najveća dopuštena je ' . ini_get('upload_max_filesize') . '. Pošalji manju.';
        case UPLOAD_ERR_PARTIAL:    return 'Slanje fotografije je prekinuto. Pokušaj ponovno.';
        case UPLOAD_ERR_NO_FILE:    return 'Nije odabrana nijedna fotografija.';
        case UPLOAD_ERR_NO_TMP_DIR: return 'Poslužitelj nema mapu za privremene datoteke. Javi se Antoniju.';
        case UPLOAD_ERR_CANT_WRITE: return 'Poslužitelj ne može zapisati fotografiju. Javi se Antoniju.';
        case UPLOAD_ERR_EXTENSION:  return 'Poslužitelj je odbio fotografiju. Javi se Antoniju.';
    }
    return 'Fotografija nije primljena. Pokušaj ponovno.';
}

/** Dopušteni oblici slika -> nastavak datoteke. */
function ak_image_types() {
    return array(
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    );
}

/**
 * Primi jednu fotografiju iz $_FILES i spremi je u /slike/vijesti.
 * Vraća polje: ok, greska, put, w, h, napomena.
 */
function ak_upload_image($file) {
    $r = array('ok' => false, 'greska' => '', 'put' => '', 'w' => 0, 'h' => 0, 'napomena' => '');

    if (!is_array($file) || !isset($file['error'])) {
        $r['greska'] = 'Fotografija nije primljena. Pokušaj ponovno.';
        return $r;
    }
    if ((int)$file['error'] !== UPLOAD_ERR_OK) {
        $r['greska'] = ak_upload_error_text($file['error']);
        return $r;
    }
    $tmp = isset($file['tmp_name']) ? (string)$file['tmp_name'] : '';
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        $r['greska'] = 'Fotografija nije primljena. Pokušaj ponovno.';
        return $r;
    }
    if ((int)$file['size'] > AK_MAX_UPLOAD) {
        $r['greska'] = 'Fotografija je veća od 8 MB. Smanji je ili pošalji drugu.';
        return $r;
    }

    $info = @getimagesize($tmp);
    if (!is_array($info) || empty($info[0]) || empty($info[1])) {
        $r['greska'] = 'Ta datoteka nije fotografija. Dopušteni su JPG, PNG, WEBP i GIF.';
        return $r;
    }
    $tipovi = ak_image_types();
    $tip = isset($info[2]) ? (int)$info[2] : 0;
    if (!isset($tipovi[$tip])) {
        $r['greska'] = 'Dopušteni su samo JPG, PNG, WEBP i GIF.';
        return $r;
    }
    $sirina  = (int)$info[0];
    $visina  = (int)$info[1];
    $nastavak = $tipovi[$tip];

    if ($sirina * $visina > 50000000) {
        $r['greska'] = 'Fotografija ima previše točaka (preko 50 megapiksela). Pošalji manju.';
        return $r;
    }

    if (!is_dir(AK_UPLOAD_DIR)) @mkdir(AK_UPLOAD_DIR, 0755, true);
    if (!is_dir(AK_UPLOAD_DIR) || !is_writable(AK_UPLOAD_DIR)) {
        $r['greska'] = 'Mapa /slike/vijesti nije dostupna za pisanje. U cPanelu joj postavi dozvolu 755.';
        return $r;
    }

    $nasumicno = function_exists('random_bytes') ? bin2hex(random_bytes(5)) : substr(md5(uniqid('', true)), 0, 10);
    $ime  = date('Y-m-d') . '-' . $nasumicno . '.' . $nastavak;
    $cilj = AK_UPLOAD_DIR . '/' . $ime;

    $smanjeno = false;
    if ($tip !== IMAGETYPE_GIF && $sirina > AK_MAX_WIDTH && ak_gd_ok($tip)) {
        $smanjeno = ak_resize_image($tmp, $cilj, $tip, $sirina, $visina);
        if (!$smanjeno) {
            $r['napomena'] = 'Fotografija je spremljena u izvornoj veličini (smanjivanje nije uspjelo).';
        }
    }

    if (!$smanjeno) {
        if (!@move_uploaded_file($tmp, $cilj)) {
            $r['greska'] = 'Spremanje fotografije nije uspjelo. Provjeri dozvole mape /slike/vijesti.';
            return $r;
        }
        if ($tip !== IMAGETYPE_GIF && $sirina > AK_MAX_WIDTH && $r['napomena'] === '') {
            $r['napomena'] = 'Fotografija je spremljena u izvornoj veličini jer poslužitelj nema GD knjižnicu.';
        }
    }

    @chmod($cilj, 0644);

    $konacno = @getimagesize($cilj);
    $r['ok'] = true;
    $r['put'] = AK_UPLOAD_REL . '/' . $ime;
    $r['w'] = is_array($konacno) ? (int)$konacno[0] : $sirina;
    $r['h'] = is_array($konacno) ? (int)$konacno[1] : $visina;
    return $r;
}

/** Ima li GD potrebne funkcije za ovaj oblik slike. */
function ak_gd_ok($tip) {
    if (!function_exists('imagecreatetruecolor') || !function_exists('imagecopyresampled')) return false;
    if ($tip === IMAGETYPE_JPEG) return function_exists('imagecreatefromjpeg') && function_exists('imagejpeg');
    if ($tip === IMAGETYPE_PNG)  return function_exists('imagecreatefrompng')  && function_exists('imagepng');
    if ($tip === IMAGETYPE_WEBP) return function_exists('imagecreatefromwebp') && function_exists('imagewebp');
    return false;
}

/**
 * Smanji sliku na najviše AK_MAX_WIDTH piksela širine i spremi je.
 * Usput izbacuje EXIF podatke (lokaciju snimanja i slično).
 */
function ak_resize_image($izvor, $cilj, $tip, $sirina, $visina) {
    // za veće fotografije treba nešto memorije; ako hosting ne da, ostaje kako je
    @ini_set('memory_limit', '256M');

    $slika = null;
    if ($tip === IMAGETYPE_JPEG)      $slika = @imagecreatefromjpeg($izvor);
    elseif ($tip === IMAGETYPE_PNG)   $slika = @imagecreatefrompng($izvor);
    elseif ($tip === IMAGETYPE_WEBP)  $slika = @imagecreatefromwebp($izvor);
    if (!$slika) return false;

    // okreni fotografiju s mobitela prema EXIF zapisu
    if ($tip === IMAGETYPE_JPEG && function_exists('exif_read_data') && function_exists('imagerotate')) {
        $exif = @exif_read_data($izvor);
        if (is_array($exif) && !empty($exif['Orientation'])) {
            $kut = 0;
            if ((int)$exif['Orientation'] === 3) $kut = 180;
            elseif ((int)$exif['Orientation'] === 6) $kut = -90;
            elseif ((int)$exif['Orientation'] === 8) $kut = 90;
            if ($kut !== 0) {
                $okrenuta = @imagerotate($slika, $kut, 0);
                if ($okrenuta) {
                    imagedestroy($slika);
                    $slika = $okrenuta;
                    $sirina = imagesx($slika);
                    $visina = imagesy($slika);
                }
            }
        }
    }

    if ($sirina <= AK_MAX_WIDTH) {
        $nova = $slika;     // nakon okretanja više nije preširoka
        $nw = $sirina; $nh = $visina;
    } else {
        $nw = AK_MAX_WIDTH;
        $nh = (int)round($visina * (AK_MAX_WIDTH / $sirina));
        if ($nh < 1) $nh = 1;
        $nova = @imagecreatetruecolor($nw, $nh);
        if (!$nova) { imagedestroy($slika); return false; }

        if ($tip === IMAGETYPE_PNG || $tip === IMAGETYPE_WEBP) {
            imagealphablending($nova, false);
            imagesavealpha($nova, true);
        }
        if (!@imagecopyresampled($nova, $slika, 0, 0, 0, 0, $nw, $nh, $sirina, $visina)) {
            imagedestroy($slika); imagedestroy($nova); return false;
        }
        imagedestroy($slika);
    }

    $ok = false;
    if ($tip === IMAGETYPE_JPEG)      $ok = @imagejpeg($nova, $cilj, 82);
    elseif ($tip === IMAGETYPE_PNG)   $ok = @imagepng($nova, $cilj, 6);
    elseif ($tip === IMAGETYPE_WEBP)  $ok = @imagewebp($nova, $cilj, 82);
    imagedestroy($nova);

    if (!$ok && is_file($cilj)) @unlink($cilj);
    return (bool)$ok;
}
