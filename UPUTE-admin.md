# Objava vijesti na ak-ivanic-grad.hr

Ove upute su za objavljivanje vijesti kroz administraciju. Ne treba znati HTML.

## Prvi put (radi se jednom)

1. Otvori **ak-ivanic-grad.hr/admin**
2. Upiši lozinku koju želiš koristiti, najmanje 10 znakova, i potvrdi je.
3. Gotovo. Ubuduće se na istoj adresi samo prijaviš.

Lozinka se sprema zaštićeno i više se ne može pročitati, samo zamijeniti.
Zapiši je na sigurno mjesto.

**Napravi ovo odmah nakon postavljanja.** Dok lozinka nije postavljena,
administraciju može otvoriti svatko tko pogodi adresu.

## Objava nove vijesti

1. Prijavi se na **ak-ivanic-grad.hr/admin**
2. Klikni **Nova vijest**
3. Ispuni:
   - **Naslov** — kratko i jasno
   - **Datum** — dan objave ili dan događaja
   - **Oznaka** — Izvještaj s utrke, Najava, Upisi, Obavijest, Iz kluba
   - **Sažetak** — dvije rečenice koje se vide na kartici na naslovnici
   - **Tekst** — piši kao u Wordu: podebljano, kurziv, popisi, podnaslovi,
     linkovi, tablice i slike unutar teksta
   - **Naslovna slika** — fotografija koja se vidi na vrhu vijesti i na kartici
   - **Opis slike** — kratak opis za one koji ne vide sliku (važno i za Google)
4. Klikni **Objavi**

Vijest je odmah vidljiva. Dvije najnovije prikazuju se na naslovnici,
sve ostale u arhivi na **ak-ivanic-grad.hr/vijesti.php**.

## Uređivanje i brisanje

Na popisu u administraciji svaka vijest ima **Uredi** i **Obriši**.
Brisanje traži potvrdu i ne može se poništiti.

## Fotografije

- Dopušteni su JPG, PNG, WEBP i GIF, do 8 MB po datoteci.
- Prevelike fotografije se automatski smanjuju na 1600 piksela širine.
- Slike se spremaju u mapu `slike/vijesti/` na poslužitelju.

## Ako nešto ne radi

| Problem | Rješenje |
|---|---|
| "Previše pokušaja" | Upisana je kriva lozinka 8 puta. Pričekaj 15 minuta. |
| "Obrazac je istekao" | Stranica je predugo stajala otvorena. Osvježi i pokušaj ponovno. |
| Slika se ne uploada | U cPanelu provjeri dozvole mape `slike/vijesti` (755). |
| "Nije moguće spremiti" | Provjeri dozvole mape `data` (755). |
| Zaboravljena lozinka | U cPanel File Manageru obriši `data/auth.php`, pa ponovno otvori `/admin` i postavi novu. |

## Što se ne mijenja kroz administraciju

Termini treninga, cijena članarine, programi, blog, izjava o privatnosti i
izgled stranice. Za to se javi Antoniju.

## Tehnička napomena (za Antonija)

- Vijesti žive u `data/vijesti.json` na poslužitelju, fotografije u `slike/vijesti/`.
  Oboje je u `.gitignore`, pa ih deploy ne može prebrisati ni obrisati.
- Pri prvom pokretanju, ako `data/vijesti.json` ne postoji, sadržaj se uzima iz
  `data/vijesti.pocetna.json` iz repozitorija.
- Stare adrese (`vijest-*.html`, `vijesti.html`, `index.html`) i dalje rade,
  `.htaccess` ih preusmjerava na nove PHP stranice.
- **Backup:** `data/vijesti.json` i mapa `slike/vijesti/` nisu u gitu. Povremeno
  ih preuzmi s poslužitelja ili uključi cPanel backup.
