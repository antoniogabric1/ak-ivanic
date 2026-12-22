<?php
/* Pojedinačna vijest. Poziva se preko vijest-<slug>.html (vidi .htaccess). */
require __DIR__ . '/inc/bootstrap.php';

$slug = isset($_GET['slug']) ? (string)$_GET['slug'] : '';
$slug = preg_replace('~[^a-z0-9\-]~', '', strtolower($slug));

$v = ($slug !== '') ? ak_news_find($slug) : null;
$skica = false;
if ($v !== null && !$v['objavljeno']) {
    if (ak_is_admin()) { $skica = true; }   // prijavljeni urednik smije vidjeti skicu
    else { $v = null; }
}

if ($v === null) {
    http_response_code(404);
    $naslov   = 'Vijest nije pronađena';
    $opis     = 'Tražena vijest ne postoji ili je uklonjena.';
    $kanonski = ak_url('vijesti.html');
    $og_slika = ak_url('slike/og-slika.jpg');
    $og_opis  = $opis;
    $noindex  = true;
} else {
    $naslov   = $v['naslov'];
    $opis     = ak_opis($v);
    $kanonski = ak_url(ak_news_link($v));
    $og_opis  = trim((string)$v['og_opis']) !== '' ? $v['og_opis'] : $opis;
    if ($v['slika_share'] !== '')   { $og_slika = ak_url($v['slika_share']); }
    elseif ($v['slika'] !== '')     { $og_slika = ak_url($v['slika']); }
    else                            { $og_slika = ak_url('slike/og-slika.jpg'); }
    $noindex  = $skica;
}
?>
<!doctype html>
<html lang="hr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#8CC06B">
<title><?= ak_esc($naslov) ?> · AK Ivanić-Grad</title>
<?php if ($noindex): ?><meta name="robots" content="noindex,nofollow">
<?php endif; ?>
<meta name="description" content="<?= ak_esc($opis) ?>">
<link rel="canonical" href="<?= ak_esc($kanonski) ?>">
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" href="favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<meta property="og:type" content="article">
<meta property="og:locale" content="hr_HR">
<meta property="og:title" content="<?= ak_esc($naslov) ?>">
<meta property="og:description" content="<?= ak_esc($og_opis) ?>">
<meta property="og:url" content="<?= ak_esc($kanonski) ?>">
<meta property="og:image" content="<?= ak_esc($og_slika) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,600;1,700;1,800;1,900&display=swap">
<style>
/* Boje i font preuzeti iz službenih grafika kluba. Svjetla tema je namjerna (kao na plakatima). */
:root{
  color-scheme:light;
  --green:#8CC06B;        /* svijetlozelena traka */
  --green-bright:#6CBB3C; /* početak gradijenta */
  --green-text:#3F7A22;   /* zelene riječi u naslovima */
  --orange:#E2622C;
  --forest:#233B2C;       /* tamnozelena crta */
  --lemon:#E6EDB4;        /* žuta crtica u logu */
  --ink:#131613;
  --ink-soft:#4C554C;
  --ground:#F5F7F2;
  --surface:#FFFFFF;
  --line:#DCE3D5;
  --tartan:#E9C6B9;       /* izblijedjela atletska staza s fotografija */
  --grad:linear-gradient(90deg,#5DA636 0%,#9A9A34 50%,#E2622C 100%);
  --f:"Poppins",system-ui,-apple-system,"Segoe UI",sans-serif;
  --wrap:1180px;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:76px}
@media (prefers-reduced-motion: reduce){html{scroll-behavior:auto}*{animation:none!important;transition:none!important}}
body{margin:0;background:var(--ground);color:var(--ink);font:400 16.5px/1.65 var(--f);-webkit-font-smoothing:antialiased;overflow-x:hidden}
a{color:inherit}
:focus-visible{outline:3px solid var(--orange);outline-offset:3px;border-radius:3px}
p{margin:0}
h1,h2,h3{margin:0;font-style:italic;font-weight:800;text-transform:uppercase;line-height:1.08;letter-spacing:-.01em;text-wrap:balance}
h2{font-size:clamp(1.9rem,4.2vw,3rem)}
h3{font-size:1.25rem}
.g{color:var(--green-text);font-style:inherit}
.o{color:var(--orange);font-style:inherit}
.wrap{max-width:var(--wrap);margin:0 auto;padding:0 clamp(18px,4vw,40px)}
.eyebrow{font:700 italic .8rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--orange)}
section{padding:clamp(64px,9vw,108px) 0;position:relative}
.sec-head{display:grid;gap:12px;margin-bottom:clamp(30px,5vw,48px);max-width:760px}
.sec-head > p:not(.eyebrow){color:var(--ink-soft);max-width:60ch}

/* Kosi baner (kao na grafikama) */
.banner{position:relative;isolation:isolate;display:inline-block;padding:.5em 1.4em;color:#fff;font:800 italic 1rem/1.15 var(--f);text-transform:uppercase}
.banner::before{content:"";position:absolute;inset:0;background:var(--green);border-radius:14px;transform:skewX(-20deg);z-index:-1}
.banner.grad::before{background:var(--grad)}
.banner.dark{color:var(--forest)}

/* Tri kose crte */
.stripes{position:absolute;width:260px;height:260px;pointer-events:none}
.stripes i{position:absolute;width:30px;height:340px;border-radius:30px;transform:rotate(45deg);transform-origin:center}
.stripes i:nth-child(1){background:var(--green);left:10px;top:-90px}
.stripes i:nth-child(2){background:var(--orange);left:80px;top:-70px}
.stripes i:nth-child(3){background:var(--forest);left:150px;top:-110px}

.btn{display:inline-flex;align-items:center;gap:.55em;font:700 italic .98rem/1 var(--f);text-transform:uppercase;letter-spacing:.01em;padding:1em 1.5em;border-radius:12px;text-decoration:none;border:2px solid transparent;cursor:pointer;transition:transform .15s ease,box-shadow .15s ease}
.btn:hover{transform:translateY(-2px);box-shadow:0 10px 22px -12px rgba(35,59,44,.55)}
.btn-primary{background:var(--grad);color:#fff}
.btn-ghost{border-color:var(--forest);color:var(--forest);background:transparent}

/* ===== NAV ===== */
.nav{position:sticky;top:0;z-index:30;background:rgba(245,247,242,.9);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
.nav .wrap{display:flex;align-items:center;justify-content:space-between;height:68px;gap:20px}
.brand{display:flex;align-items:center;gap:8px;text-decoration:none}
.brand svg{width:38px;height:48px;flex:none}
.brand-txt{display:grid;line-height:1;font-style:italic;font-weight:800;text-transform:uppercase}
.brand-txt b{font-size:1.02rem;color:var(--ink)}
.brand-txt span{font-size:.92rem;color:var(--orange)}
.nav ul{display:flex;gap:26px;list-style:none;margin:0;padding:0}
.nav ul a{text-decoration:none;font-weight:600;font-size:.93rem;color:var(--ink-soft)}
.nav ul a:hover{color:var(--green-text)}
.nav .btn{padding:.75em 1.1em;font-size:.85rem}
.nav-toggle{display:none;align-items:center;justify-content:center;width:44px;height:44px;border:1px solid var(--line);border-radius:12px;background:var(--surface);cursor:pointer;padding:0}
.nav-toggle span{display:block;width:20px;height:2px;background:var(--ink);position:relative}
.nav-toggle span::before,.nav-toggle span::after{content:"";position:absolute;left:0;width:20px;height:2px;background:var(--ink);transition:transform .2s,top .2s}
.nav-toggle span::before{top:-6px}.nav-toggle span::after{top:6px}
.nav[data-open="true"] .nav-toggle span{background:transparent}
.nav[data-open="true"] .nav-toggle span::before{top:0;transform:rotate(45deg)}
.nav[data-open="true"] .nav-toggle span::after{top:0;transform:rotate(-45deg)}
@media (max-width:920px){
  .nav .wrap{height:60px;gap:10px}
  .nav-toggle{display:flex}
  .nav ul{position:absolute;left:0;right:0;top:100%;flex-direction:column;gap:0;background:var(--surface);border-bottom:1px solid var(--line);box-shadow:0 20px 30px -24px rgba(35,59,44,.6);padding:6px 0}
  .nav:not([data-open="true"]) ul{display:none}
  .nav ul li{border-top:1px solid var(--line)}
  .nav ul li:first-child{border-top:0}
  .nav ul a{display:block;padding:14px clamp(18px,4vw,40px);font-size:1rem;color:var(--ink)}
  .nav .btn{padding:.7em .9em;font-size:.78rem}
  .brand svg{width:32px;height:40px}
  .brand-txt b{font-size:.92rem}.brand-txt span{font-size:.82rem}
}
@media (max-width:380px){.brand-txt{display:none}}

/* ===== HERO ===== */
.hero{padding:clamp(56px,8vw,96px) 0 0;overflow:hidden;background:linear-gradient(180deg,#EEF3EA 0%,var(--ground) 62%)}
.hero > .stripes{left:-60px;top:-40px}
.hero-grid{display:grid;grid-template-columns:1.2fr 1fr;gap:clamp(32px,5vw,64px);align-items:center;position:relative;z-index:2}
.hero h1{font-size:clamp(2.5rem,6.2vw,4.7rem);font-weight:900;line-height:1.02}
.hero-lead{display:grid;gap:26px}
.hero-lead > p{font-size:1.1rem;color:var(--ink-soft);max-width:44ch}
.hero-banners{display:grid;gap:12px;justify-items:start;padding-left:14px}
.hero-banners .banner{font-size:clamp(1.25rem,2.6vw,1.9rem);padding:.42em 1.2em}
.hero .row{display:flex;gap:12px;flex-wrap:wrap}

.venue{background:var(--surface);border:2px solid var(--orange);border-radius:22px;padding:52px clamp(20px,3vw,30px) 26px;position:relative;box-shadow:0 30px 50px -36px rgba(35,59,44,.5)}
.venue .banner{position:absolute;top:-24px;left:24px;font-size:1.5rem;padding:.35em 1.1em}
.venue .banner svg{width:.8em;height:.8em;vertical-align:-.05em;margin-right:.35em}
.venue-cols{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.venue h3{color:var(--orange);font-size:.98rem;margin-bottom:12px}
.slot{display:flex;gap:10px;align-items:center;font:700 italic 1rem/1.3 var(--f);text-transform:uppercase;color:var(--forest);padding:6px 0;font-variant-numeric:tabular-nums}
.slot svg{width:18px;height:18px;flex:none;color:var(--forest)}
.venue-foot{margin-top:18px;padding-top:14px;border-top:1px dashed var(--line);font-size:.88rem;color:var(--ink-soft)}
@media (max-width:900px){.hero-grid{grid-template-columns:1fr}}
@media (max-width:620px){
  .hero{padding-top:34px}
  .hero-lead{gap:20px}
  .hero-banners{padding-left:0}
  .hero-banners .banner{font-size:1.15rem;padding:.42em 1em}
  .hero-banners .banner:nth-child(2){margin-left:18px!important}
  .hero .row{flex-direction:column;align-items:stretch}
  .hero .row .btn{justify-content:center}
  .track{margin-top:30px}
}
@media (max-width:620px){.venue-cols{grid-template-columns:1fr;gap:16px}.venue{padding-top:46px}.venue .banner{font-size:1.25rem}}

/* perspektivna staza */
.track{position:relative;height:clamp(150px,20vw,230px);margin-top:clamp(40px,6vw,70px);perspective:520px;overflow:hidden}
.track::before{content:"";position:absolute;left:-40%;right:-40%;top:0;height:260%;background:
  repeating-linear-gradient(90deg,transparent 0 calc(16.66% - 5px),rgba(255,255,255,.95) calc(16.66% - 5px) 16.66%),
  var(--tartan);transform:rotateX(62deg);transform-origin:top center}
.track::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,var(--ground) 0%,transparent 45%)}
.track .banner{position:absolute;z-index:2;left:50%;bottom:clamp(26px,4vw,44px);transform:translateX(-50%);font-size:clamp(1.1rem,2.6vw,1.8rem);white-space:nowrap;padding:.5em 1.6em}

/* ===== BROJKE ===== */
.facts{padding:0;background:var(--forest);color:#fff}
.facts .wrap{display:grid;grid-template-columns:repeat(4,1fr)}
.fact{padding:26px 22px;border-left:1px solid rgba(255,255,255,.16);display:grid;gap:4px}
.fact:first-child{border-left:0;padding-left:0}
.fact b{font:800 italic 2.1rem/1 var(--f);color:var(--green);font-variant-numeric:tabular-nums}
.fact span{font-size:.9rem;line-height:1.4;color:#D5E1D6}
@media (max-width:760px){.facts .wrap{grid-template-columns:1fr 1fr}.fact{border-left:0;padding-left:0;border-top:1px solid rgba(255,255,255,.16)}}

/* ===== PROGRAMI ===== */
.programs{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.prog{background:var(--surface);border:1px solid var(--line);border-radius:18px;padding:0 26px 28px;display:grid;gap:14px;align-content:start;overflow:hidden}
.prog .age-band{margin:0 -26px 6px;padding:20px 26px 18px;display:flex;align-items:baseline;justify-content:space-between;gap:10px;color:#fff}
.prog:nth-child(1) .age-band{background:var(--green-bright)}
.prog:nth-child(2) .age-band{background:linear-gradient(90deg,#8FAE35,#C87A2E)}
.prog:nth-child(3) .age-band{background:var(--orange)}
.age-band b{font:900 italic 2.5rem/1 var(--f)}
.age-band span{font:700 italic .8rem/1 var(--f);text-transform:uppercase;letter-spacing:.08em;opacity:.92}
.prog p{color:var(--ink-soft);font-size:.96rem}
.checks{margin:0;padding:0;list-style:none;display:grid;gap:8px;font-size:.96rem}
.checks li{display:grid;grid-template-columns:24px 1fr;align-items:start}
.checks li::before{content:"✓";color:var(--orange);font-weight:700;font-size:1.15em;line-height:1.45}
.prog .when{font:700 italic .82rem/1.3 var(--f);text-transform:uppercase;color:var(--forest);padding-top:12px;border-top:1px solid var(--line)}
@media (max-width:900px){.programs{grid-template-columns:1fr}}

/* ===== ZAŠTO ATLETIKA ===== */
.why{background:var(--surface);border-top:1px solid var(--line);border-bottom:1px solid var(--line);overflow:hidden}
.why > .stripes{right:-80px;bottom:-60px;top:auto;transform:scaleX(-1)}
.why-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(32px,6vw,80px);align-items:center;position:relative;z-index:1}
.why-list{list-style:none;margin:0;padding:0;display:grid;gap:14px;font-size:clamp(1.1rem,1.8vw,1.35rem)}
.why-list li{display:grid;grid-template-columns:36px 1fr}
.why-list li::before{content:"✓";color:var(--orange);font-weight:700;font-size:1.3em;line-height:1.2}
.why .banner{font-size:clamp(1rem,2vw,1.3rem);text-transform:none;padding:.8em 2em;line-height:1.35;margin-top:32px;margin-left:14px}
.why .banner b{text-transform:uppercase}
@media (max-width:860px){.why-grid{grid-template-columns:1fr}}

/* ===== UPIS ===== */
.join{display:grid;grid-template-columns:1fr 1.1fr;gap:clamp(32px,6vw,72px);align-items:start}
.steps{list-style:none;margin:28px 0 0;padding:0;display:grid;counter-reset:s}
.steps li{display:grid;grid-template-columns:56px 1fr;gap:12px;padding:18px 0;border-top:1px solid var(--line);counter-increment:s}
.steps li::before{content:counter(s);width:40px;height:40px;display:grid;place-items:center;color:#fff;font:800 italic 1.1rem/1 var(--f);background:var(--green-bright);border-radius:10px;transform:skewX(-14deg)}
.steps li:nth-child(2)::before{background:#9A9A34}
.steps li:nth-child(3)::before{background:#C27A2F}
.steps li:nth-child(4)::before{background:var(--orange)}
.steps b{display:block;font-weight:700}
.steps p{color:var(--ink-soft);font-size:.95rem}
form{background:var(--surface);border:2px solid var(--orange);border-radius:22px;padding:clamp(22px,3.5vw,34px);display:grid;gap:17px}
form h3{font-size:1.6rem}
.field{display:grid;gap:6px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media (max-width:560px){.two{grid-template-columns:1fr}}
label{font-weight:600;font-size:.88rem}
input,select,textarea{font:inherit;font-size:.98rem;color:var(--ink);background:var(--ground);border:1px solid var(--line);border-radius:10px;padding:.72em .85em;width:100%}
textarea{min-height:90px;resize:vertical}
input:focus,select:focus,textarea:focus{outline:2px solid var(--green-bright);outline-offset:0;border-color:transparent}
.check{display:flex;gap:10px;align-items:flex-start;font-weight:400;font-size:.86rem;color:var(--ink-soft)}
.check input{width:auto;margin-top:5px;accent-color:var(--orange)}
.form-ok{background:#EAF3E2;border-radius:10px;padding:14px 16px;font-weight:600;color:var(--forest)}
.privacy-note{font-size:.78rem;line-height:1.55;color:var(--ink-soft);margin-top:-4px}
.privacy-note a{color:var(--green-text);font-weight:600}
@media (max-width:900px){.join{grid-template-columns:1fr}}


/* ===== VIJESTI ===== */
.news-sec{background:var(--surface);border-top:1px solid var(--line)}
.news-head{display:flex;justify-content:space-between;align-items:end;gap:20px;flex-wrap:wrap;margin-bottom:30px}
.news-head .sec-head{margin:0}
.news-card{display:grid;grid-template-columns:300px 1fr;gap:clamp(20px,3vw,36px);align-items:center;background:var(--ground);border:1px solid var(--line);border-radius:20px;overflow:hidden;text-decoration:none;transition:transform .15s ease,box-shadow .15s ease}
.news-card:hover{transform:translateY(-2px);box-shadow:0 18px 30px -24px rgba(35,59,44,.6)}
.news-card img{width:100%;height:100%;min-height:240px;object-fit:cover;display:block}
.news-card .txt{padding:24px 28px 24px 0}
.news-card .when{font:700 italic .76rem/1 var(--f);letter-spacing:.06em;text-transform:uppercase;color:var(--orange)}
.news-card .tag{font:700 italic .72rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--green-text);margin-left:10px}
.news-card h3{font-size:clamp(1.2rem,2.2vw,1.6rem);margin:10px 0}
.news-card p{color:var(--ink-soft);font-size:.96rem;max-width:58ch}
.news-card .more{display:inline-block;margin-top:14px;font:700 italic .88rem/1 var(--f);text-transform:uppercase;color:var(--orange)}
.news-card:hover .more{text-decoration:underline}
@media (max-width:760px){
  .news-card{grid-template-columns:1fr}
  .news-card img{min-height:0;aspect-ratio:4/3}
  .news-card .txt{padding:0 22px 24px}
}

/* ===== BLOG ===== */
.blog-sec{background:var(--surface);border-top:1px solid var(--line)}
.blog{display:grid;grid-template-columns:1.3fr 1fr;gap:clamp(28px,4vw,48px)}
.featured{all:unset;box-sizing:border-box;cursor:pointer;border-radius:22px;background:var(--forest);color:#fff;padding:clamp(26px,4vw,42px);display:flex;flex-direction:column;justify-content:space-between;gap:36px;position:relative;overflow:hidden;min-height:420px}
.featured .stripes{right:-70px;bottom:-70px;transform:scaleX(-1)}
.featured .tag{font:700 italic .76rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--green)}
.featured h3{font-size:clamp(1.8rem,3.4vw,2.6rem);font-weight:900;margin-top:14px;max-width:16ch;position:relative}
.featured h3 .g{color:var(--green)}
.featured p{max-width:40ch;color:#D5E1D6;position:relative}
.featured .more{font:700 italic .95rem/1 var(--f);text-transform:uppercase;color:var(--orange);position:relative}
.featured:hover .more{text-decoration:underline}
.blog-list{display:grid;align-content:start}
.article-card{all:unset;box-sizing:border-box;cursor:pointer;display:grid;gap:6px;padding:20px 0;border-top:1px solid var(--line)}
.article-card:last-child{border-bottom:1px solid var(--line)}
.article-card .tag{font:700 italic .72rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--green-text)}
.article-card h3{font-size:1.12rem;transition:color .15s}
.article-card p{color:var(--ink-soft);font-size:.93rem}
.article-card:hover h3{color:var(--orange)}
.article-card:focus-visible,.featured:focus-visible{outline:3px solid var(--orange);outline-offset:6px}
@media (max-width:900px){.blog{grid-template-columns:1fr}.featured{min-height:340px}}

dialog{border:0;padding:0;max-width:720px;width:calc(100% - 28px);max-height:86vh;overflow:auto;background:var(--surface);color:var(--ink);border-radius:20px;-webkit-overflow-scrolling:touch}
dialog::backdrop{background:rgba(19,22,19,.6)}
.dlg{padding:clamp(24px,5vw,46px);display:grid;gap:16px}
.dlg h3{font-size:clamp(1.6rem,4vw,2.3rem)}
.dlg p,.dlg li{color:var(--ink-soft);max-width:64ch}
.dlg ul{margin:0;padding-left:1.1em;display:grid;gap:6px}
.dlg h4{margin:6px 0 0;font:700 italic 1rem/1.3 var(--f);text-transform:uppercase;color:var(--forest)}
.dlg-bar{display:flex;justify-content:space-between;align-items:center;gap:12px}
.dlg-bar .btn{padding:.6em 1em;font-size:.8rem}

/* ===== O KLUBU ===== */
.about{display:grid;grid-template-columns:1fr 1.2fr;gap:clamp(28px,5vw,64px);align-items:center}
.about-card{background:var(--tartan);border-radius:22px;aspect-ratio:1/1;position:relative;overflow:hidden;display:grid;place-items:center}
.about-card::before{content:"";position:absolute;inset:-20%;background:repeating-linear-gradient(90deg,transparent 0 calc(20% - 6px),rgba(255,255,255,.9) calc(20% - 6px) 20%);transform:rotate(-24deg)}
.about-card .stamp{position:relative;background:var(--surface);border-radius:18px;padding:24px 28px;display:grid;gap:4px;text-align:center;box-shadow:0 24px 40px -26px rgba(35,59,44,.6)}
.about-card .stamp b{font:900 italic 3.2rem/1 var(--f);color:var(--orange)}
.about-card .stamp span{font:700 italic .8rem/1.2 var(--f);text-transform:uppercase;color:var(--forest)}
.about p{color:var(--ink-soft);max-width:60ch}
.about blockquote{margin:20px 0;font:600 italic clamp(1.2rem,2.2vw,1.55rem)/1.4 var(--f);max-width:34ch;color:var(--ink);text-wrap:balance}
.about blockquote cite{display:block;margin-top:8px;font:500 normal .88rem/1 var(--f);color:var(--ink-soft)}
@media (max-width:760px){.about{grid-template-columns:1fr}.about-card{aspect-ratio:16/10}}

/* ===== REZULTATI ===== */
.results-sec{background:var(--forest);color:#fff;overflow:hidden}
.results-sec > .stripes{right:-70px;top:-50px;transform:scaleX(-1)}
.results-sec .eyebrow{color:var(--green)}
.results-sec .sec-head > p:not(.eyebrow){color:#CFDDD2}
.results-sec h2 .g{color:var(--green)}
.results-grid{display:grid;grid-template-columns:1fr 1.25fr;gap:clamp(28px,5vw,64px);align-items:start;position:relative}
.podium{display:grid;grid-template-columns:repeat(3,1fr);align-items:end;gap:10px;margin-top:8px}
.step{display:grid;justify-items:center;gap:8px;text-align:center}
.step .who{font-weight:700;font-size:.95rem;line-height:1.25}
.step .ev{font-size:.8rem;color:#CFDDD2;font-variant-numeric:tabular-nums}
.step .block{width:100%;border-radius:12px 12px 0 0;display:grid;place-items:start center;padding-top:12px;font:900 italic 2.4rem/1 var(--f)}
.step.p1 .block{height:150px;background:var(--green-bright)}
.step.p2 .block{height:110px;background:#9A9A34}
.step.p3 .block{height:80px;background:var(--orange)}
.res-table{width:100%;border-collapse:collapse;font-variant-numeric:tabular-nums}
.res-table th,.res-table td{text-align:left;padding:11px 10px;border-bottom:1px solid rgba(255,255,255,.16)}
.res-table th{font:700 italic .72rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--green)}
.res-table td:last-child{font-weight:700;text-align:right}
.res-table th:last-child{text-align:right}
.res-table tr.top td:last-child{color:var(--green)}
.res-scroll{overflow-x:auto}
.res-note{margin-top:14px;font-size:.88rem;color:#CFDDD2;max-width:60ch}
@media (max-width:860px){.results-grid{grid-template-columns:1fr}}
@media (max-width:520px){
  .step .who{font-size:.82rem}.step .ev{font-size:.72rem}
  .step .block{font-size:1.9rem}
  .step.p1 .block{height:118px}.step.p2 .block{height:88px}.step.p3 .block{height:64px}
  .res-table th,.res-table td{padding:10px 6px;font-size:.92rem}
  .fact b{font-size:1.8rem}
}

/* ===== TRENER + PRIČA ===== */
.coach{display:grid;grid-template-columns:.9fr 1.1fr;gap:clamp(28px,5vw,64px);align-items:start}
.coach-card{background:var(--surface);border:2px solid var(--orange);border-radius:22px;padding:28px;display:grid;gap:14px;position:relative}
.coach-card .banner{justify-self:start;font-size:1.5rem;margin-left:10px}
.coach-card .role{font:700 italic .8rem/1 var(--f);text-transform:uppercase;letter-spacing:.08em;color:var(--orange)}
.coach-quote{margin:0;padding:54px 24px 22px;border-radius:16px;background:#EEF4E8;font-style:italic;color:var(--ink);line-height:1.6;position:relative}
.coach-quote::before{content:"„";position:absolute;top:14px;left:24px;font:900 3.2rem/.6 var(--f);color:var(--green-bright);pointer-events:none}
.coach-quote cite{display:block;margin-top:10px;font-style:normal;font-weight:600;font-size:.88rem;color:var(--ink-soft)}
.timeline{list-style:none;margin:28px 0 0;padding:0;display:grid;position:relative}
.timeline::before{content:"";position:absolute;left:92px;top:8px;bottom:8px;width:3px;background:linear-gradient(var(--green-bright),var(--orange));border-radius:3px}
.timeline li{display:grid;grid-template-columns:80px 1fr;gap:34px;padding:10px 0;position:relative}
.timeline li::after{content:"";position:absolute;left:87px;top:18px;width:13px;height:13px;border-radius:50%;background:var(--surface);border:3px solid var(--forest)}
.timeline time{font:800 italic .95rem/1.5 var(--f);color:var(--forest);text-align:right;font-variant-numeric:tabular-nums}
.timeline b{display:block;font-weight:700}
.timeline p{color:var(--ink-soft);font-size:.93rem}
.timeline li.next time{color:var(--orange)}
.timeline li.next::after{border-color:var(--orange);background:var(--orange)}
@media (max-width:860px){.coach{grid-template-columns:1fr}}
@media (max-width:560px){
  .coach-card{padding:20px}
  .timeline::before{left:56px}
  .timeline li{grid-template-columns:48px 1fr;gap:26px}
  .timeline li::after{left:51px}
  .timeline time{font-size:.85rem}
}

/* ===== FAQ ===== */
.faq{display:grid;grid-template-columns:1fr 1.6fr;gap:40px}
details{border-top:1px solid var(--line);padding:18px 0}
details:last-child{border-bottom:1px solid var(--line)}
summary{cursor:pointer;font-weight:700;font-size:1.04rem;list-style:none;display:flex;justify-content:space-between;gap:16px}
summary::-webkit-details-marker{display:none}
summary::after{content:"+";font:800 1.6rem/1 var(--f);color:var(--orange);transition:transform .2s}
details[open] summary::after{transform:rotate(45deg)}
details p{margin-top:10px;color:var(--ink-soft);max-width:62ch}
@media (max-width:860px){.faq{grid-template-columns:1fr}}

/* ===== FOOTER ===== */
footer{background:var(--ink);color:#fff;padding:72px 0 28px;position:relative;overflow:hidden}
footer .stripes{display:none}
.foot-cta{display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap;padding-bottom:44px;margin-bottom:44px;border-bottom:1px solid rgba(255,255,255,.14);position:relative}
.foot-cta h2{font-size:clamp(1.8rem,4vw,2.8rem)}
.foot-cta h2 .g{color:var(--green)}
.foot{display:grid;grid-template-columns:repeat(4,1fr);gap:32px;position:relative}
.foot h4{margin:0 0 12px;font:700 italic .76rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--green)}
.foot p,.foot a{font-size:.95rem;line-height:1.8;text-decoration:none}
.foot a:hover{color:var(--orange)}
.foot-bottom{margin-top:48px;padding-top:18px;border-top:1px solid rgba(255,255,255,.12);font-size:.8rem;color:#9AA39A;position:relative;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}
.foot-bottom b{color:#CFD8CF;font-weight:600}
@media (max-width:900px){.foot{grid-template-columns:1fr 1fr}}
@media (max-width:560px){.foot{grid-template-columns:1fr}}
@media (max-width:760px){
  /* ukrasne crte ne smiju smetati tekstu na uskim ekranima */
  .why > .stripes,footer .stripes,.featured .stripes{display:none}
  .hero > .stripes{width:170px;height:170px}
  .hero > .stripes i{width:22px;height:230px}
  /* polja obrasca: 16px da iOS ne zumira pri fokusu */
  input,select,textarea{font-size:16px}
}
@media (max-width:520px){.foot-cta{align-items:stretch}.foot-cta .btn{justify-content:center}}

/* ===== POJEDINAČNA VIJEST ===== */
.clanak{max-width:780px;margin:0 auto;padding:clamp(30px,5vw,60px) clamp(18px,4vw,40px) 70px}
.back{display:inline-flex;align-items:center;gap:8px;font:700 italic .85rem/1 var(--f);text-transform:uppercase;color:var(--orange);text-decoration:none;margin-bottom:24px}
.back:hover{text-decoration:underline}
.clanak .meta{display:flex;gap:14px;align-items:center;flex-wrap:wrap}
.clanak .when{font:700 italic .8rem/1 var(--f);letter-spacing:.06em;text-transform:uppercase;color:var(--orange)}
.clanak .tag{font:700 italic .72rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--green-text)}
.clanak h1{font-size:clamp(1.8rem,4.4vw,2.9rem);font-weight:900;margin:12px 0 0}
.clanak .foto{width:100%;border-radius:18px;margin:26px 0 10px;display:block}
.clanak p{color:var(--ink-soft);margin-top:14px;font-size:1.03rem}
.clanak h2{font-size:1.3rem;margin-top:34px}
.clanak a{color:var(--green-text);font-weight:600}

/* Sadržaj koji dolazi iz uređivača teksta u /admin.
   Oznake bez klase, da se ne pokvari ručno složen izgled starijih vijesti. */
.clanak img{max-width:100%;height:auto;border-radius:14px;margin:20px 0 4px;display:block}
.clanak h3{font-size:1.12rem;margin-top:26px}
.clanak h4{font-size:1rem;margin-top:22px}
.clanak ul:not([class]),.clanak ol:not([class]){color:var(--ink-soft);margin-top:14px;padding-left:22px;font-size:1.03rem}
.clanak ul:not([class]) li,.clanak ol:not([class]) li{margin-top:6px}
.clanak blockquote{margin:22px 0 0;padding:14px 18px;border-left:4px solid var(--green);background:var(--ground);border-radius:0 12px 12px 0;color:var(--ink-soft)}
.clanak figure{margin:22px 0 0}
.clanak figcaption{color:var(--ink-soft);font-size:.88rem;margin-top:8px}
.clanak hr{border:0;border-top:1px solid var(--line);margin:32px 0}
.okvir{background:var(--surface);border:1px solid var(--line);border-left:5px solid var(--orange);border-radius:16px;padding:22px 24px;margin-top:22px;display:grid;gap:6px}
.okvir .r{display:grid;grid-template-columns:120px 1fr;gap:12px;font-size:.98rem}
.okvir .r b{color:var(--forest);font-style:italic;text-transform:uppercase;font-size:.78rem;letter-spacing:.06em;padding-top:3px}
.okvir .r span{color:var(--ink)}
ol.dnevni{margin:14px 0 0;padding:0;list-style:none;counter-reset:t;display:grid;gap:10px}
ol.dnevni li{counter-increment:t;display:grid;grid-template-columns:34px 1fr;gap:12px;color:var(--ink-soft);font-size:1rem}
ol.dnevni li::before{content:counter(t) ".";font:800 italic 1rem/1.5 var(--f);color:var(--orange)}
.potpis{margin-top:30px;padding-top:18px;border-top:1px solid var(--line);font-size:.95rem;color:var(--ink-soft)}
.potpis b{color:var(--ink)}
@media (max-width:560px){.okvir .r{grid-template-columns:1fr;gap:2px}}
table.rez{width:100%;border-collapse:collapse;margin-top:14px;font-variant-numeric:tabular-nums;font-size:.98rem}
table.rez th{text-align:left;padding:10px 8px;border-bottom:2px solid var(--line);font:700 italic .72rem/1.3 var(--f);letter-spacing:.08em;text-transform:uppercase;color:var(--forest)}
table.rez td{padding:11px 8px;border-bottom:1px solid var(--line);color:var(--ink-soft)}
table.rez td:first-child{color:var(--ink);font-weight:600}
table.rez tr.top td:nth-child(3){color:var(--green-text);font-weight:700}
.rez-scroll{overflow-x:auto}
@media (max-width:560px){table.rez{min-width:420px}}
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <!-- Približna rekonstrukcija loga; zamijeniti službenom SVG/PNG datotekom -->
  <symbol id="logo" viewBox="0 0 60 78">
    <path d="M36 8 L41 1" stroke="#8CC06B" stroke-width="4.5" stroke-linecap="round"/>
    <circle cx="25" cy="10" r="6.5" fill="#8CC06B"/>
    <path d="M9 27 L22 30" stroke="#E6EDB4" stroke-width="5" stroke-linecap="round"/>
    <path d="M24 34 L31 28 L37 36" stroke="#E2622C" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
    <path d="M4 44 L11 37" stroke="#131613" stroke-width="5" stroke-linecap="round"/>
    <path d="M20 42 L39 48" stroke="#233B2C" stroke-width="5.5" stroke-linecap="round"/>
    <path d="M22 51 L38 56" stroke="#8CC06B" stroke-width="5" stroke-linecap="round"/>
    <path d="M20 58 L9 75" stroke="#8CC06B" stroke-width="4.5" stroke-linecap="round"/>
  </symbol>
</svg>
<nav class="nav" aria-label="Glavna navigacija">
  <div class="wrap">
    <a class="brand" href="/" aria-label="Atletski klub Ivanić-Grad, početna">
      <svg><use href="#logo"/></svg>
      <span class="brand-txt"><b>Atletski klub</b><span>Ivanić-Grad</span></span>
    </a>
    <a class="btn btn-primary" href="/#upis">Pridruži se</a>
  </div>
</nav>

<main class="clanak">
  <a class="back" href="vijesti.html">← Natrag na sve vijesti</a>
<?php if ($v === null): ?>
  <h1>Vijest nije pronađena</h1>
  <p>Ova vijest ne postoji ili je uklonjena. Sve objave nalaze se u <a href="vijesti.html">arhivi vijesti</a>.</p>
<?php else: ?>
<?php if ($skica): ?>
  <p class="potpis"><b>Ovo je skica.</b> Vijest još nije objavljena i vide je samo prijavljeni urednici.</p>
<?php endif; ?>
  <div class="meta"><span class="when"><?= ak_esc(ak_date_long($v['datum'])) ?></span><span class="tag"><?= ak_esc($v['oznaka']) ?></span></div>
  <h1><?= ak_esc($v['naslov']) ?></h1>
<?php if ($v['slika'] !== ''): ?>

  <img class="foto" src="<?= ak_esc($v['slika']) ?>" alt="<?= ak_esc($v['slika_alt']) ?>"<?php
    if ($v['slika_w'] > 0 && $v['slika_h'] > 0) {
        echo ' width="' . $v['slika_w'] . '" height="' . $v['slika_h'] . '"';
    } ?> decoding="async">
<?php endif; ?>

  <?= $v['tekst'] ?>
<?php endif; ?>
</main>

<footer>
  <div class="wrap">
    <div class="foot">
      <div><h4>Treninzi</h4><p>Sportski park Zelenjak<br>Ivanić-Grad</p></div>
      <div><h4>Kontakt</h4><p><a href="mailto:atletski.klub.ivanic@gmail.com">atletski.klub.ivanic@gmail.com</a><br><a href="tel:+385989684016">+385 98 968 4016</a></p></div>
      <div><h4>Stranica</h4><p><a href="/">Početna</a><br><a href="vijesti.html">Sve vijesti</a><br><a href="izjava-o-privatnosti.html">Izjava o privatnosti</a></p></div>
      <div><h4>Prati nas</h4><p><a href="https://www.instagram.com/ak_ivanic_grad/">Instagram @ak_ivanic_grad</a><br><a href="https://www.facebook.com/people/Atletski-klub-Ivani%C4%87-Grad/61577517543701/">Facebook: Atletski klub Ivanić-Grad</a></p></div>
    </div>
    <div class="foot-bottom"><span>© 2026. Atletski klub Ivanić-Grad</span><span>Izrada stranice: <b>Saaspedia d.o.o.</b></span></div>
  </div>
</footer>
</body>
</html>
