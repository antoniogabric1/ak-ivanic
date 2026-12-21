# ak-ivanic-grad.hr

Statična stranica Atletskog kluba Ivanić-Grad. Push na `main` automatski objavljuje promjene na živu stranicu.

## Kako objaviti promjenu

```bash
git add .
git commit -m "Nova vijest: ..."
git push
```

GitHub Action pošalje promijenjene datoteke FTP-om na hosting. Traje oko 20 sekundi.
Tijek se prati na kartici **Actions** u repozitoriju.

## Što je gdje

| Datoteka | Sadržaj |
|---|---|
| `index.html` | naslovnica: hero, programi, rezultati, upis, dvije najnovije vijesti, blog, o klubu, FAQ |
| `vijesti.html` | arhiva svih vijesti |
| `vijest-*.html` | pojedinačne vijesti |
| `izjava-o-privatnosti.html` | GDPR izjava |
| `slike/` | fotografije uz vijesti |
| `favicon*`, `apple-touch-icon.png` | ikone |

## Nova vijest, korak po korak

1. Kopiraj zadnju vijest pod novim imenom, npr. `vijest-ime-dogadaja-2027.html`.
2. Promijeni naslov, datum, oznaku, tekst i fotografiju (`<img class="foto">`).
3. Promijeni i `<title>`, `description`, `canonical` i `og:` oznake u zaglavlju.
4. Fotografiju stavi u `slike/`.
5. U `index.html` dodaj karticu na vrh popisa `news-list` i makni najstariju (na naslovnici stoje dvije).
6. U `vijesti.html` dodaj istu karticu na vrh popisa.
7. `git push`.

## Postavke deploya

Workflow: `.github/workflows/deploy.yml`. Čita četiri GitHub Secreta:

| Secret | Značenje |
|---|---|
| `FTP_SERVER` | FTP poslužitelj, npr. `cp081.mydataknox.com` |
| `FTP_USERNAME` | korisničko ime FTP računa |
| `FTP_PASSWORD` | lozinka FTP računa |
| `FTP_SERVER_DIR` | ciljna mapa, npr. `public_html/` ili `./` ako je FTP račun već zaključan na `public_html` |

Postavljaju se u **Settings → Secrets and variables → Actions → New repository secret**.

Prvi deploy šalje sve datoteke i na server zapisuje `.ftp-deploy-sync-state.json`.
Svaki sljedeći šalje samo ono što se promijenilo.
