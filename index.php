<?php
/* Naslovnica. Dvije najnovije vijesti dolaze iz data/vijesti.json. */
require __DIR__ . '/inc/bootstrap.php';
$najnovije = array_slice(ak_news_public(), 0, 2);
?>
<!doctype html>
<html lang="hr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#8CC06B">
<link rel="canonical" href="https://ak-ivanic-grad.hr/">
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" href="favicon.svg" type="image/svg+xml">
<link rel="icon" href="favicon-32.png" type="image/png" sizes="32x32">
<link rel="icon" href="favicon.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="apple-touch-icon.png">

<!-- Prikaz pri dijeljenju na društvenim mrežama -->
<meta property="og:type" content="website">
<meta property="og:locale" content="hr_HR">
<meta property="og:site_name" content="Atletski klub Ivanić-Grad">
<meta property="og:title" content="Atletski klub Ivanić-Grad">
<meta property="og:description" content="Treninzi atletike za djecu, mlade i odrasle na SP Zelenjak. Upisi su otvoreni.">
<meta property="og:url" content="https://ak-ivanic-grad.hr/">
<meta property="og:image" content="https://ak-ivanic-grad.hr/slike/og-slika.jpg">
<meta name="twitter:card" content="summary_large_image">

<title>AK Ivanić-Grad</title>
<meta name="description" content="Atletski klub Ivanić-Grad: treninzi atletike za djecu, mlade i odrasle na SP Zelenjak.">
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
.news-list{display:grid;gap:18px}
.news-card{display:grid;grid-template-columns:300px 1fr;gap:clamp(20px,3vw,36px);align-items:center;background:var(--ground);border:1px solid var(--line);border-radius:20px;overflow:hidden;text-decoration:none;transition:transform .15s ease,box-shadow .15s ease}
.news-card:hover{transform:translateY(-2px);box-shadow:0 18px 30px -24px rgba(35,59,44,.6)}
.news-card img{width:100%;height:100%;min-height:240px;object-fit:cover;display:block}
.news-card .txt{padding:24px 28px 24px 0}
.news-card.bez-slike{grid-template-columns:1fr}
.news-card.bez-slike .txt{padding:24px 28px}
.news-card.bez-slike{border-left:5px solid var(--orange)}
.news-card .when{font:700 italic .76rem/1 var(--f);letter-spacing:.06em;text-transform:uppercase;color:var(--orange)}
.news-card .tag{font:700 italic .72rem/1 var(--f);letter-spacing:.1em;text-transform:uppercase;color:var(--green-text);margin-left:10px}
.news-card h3{font-size:clamp(1.2rem,2.2vw,1.6rem);margin:10px 0}
.news-card p{color:var(--ink-soft);font-size:.96rem;max-width:58ch}
.news-sve{margin-top:22px;text-align:right}
.news-sve a{font:700 italic .95rem/1 var(--f);text-transform:uppercase;color:var(--orange);text-decoration:none}
.news-sve a:hover{text-decoration:underline}
@media (max-width:620px){.news-sve{text-align:left}}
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
.res-naslov{font:700 italic .78rem/1 var(--f);letter-spacing:.08em;text-transform:uppercase;color:var(--green);margin:18px 0 -4px}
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
</style>

<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"SportsClub",
  "name":"Atletski klub Ivanić-Grad",
  "sport":"Atletika",
  "email":"atletski.klub.ivanic@gmail.com",
  "telephone":"+385989684016",
  "url":"https://ak-ivanic-grad.hr/",
  "address":{"@type":"PostalAddress","addressLocality":"Ivanić-Grad","addressCountry":"HR"},
  "location":{"@type":"Place","name":"Sportski park Zelenjak","address":{"@type":"PostalAddress","addressLocality":"Ivanić-Grad","addressCountry":"HR"}},
  "sameAs":["https://www.instagram.com/ak_ivanic_grad/","https://www.facebook.com/people/Atletski-klub-Ivani%C4%87-Grad/61577517543701/"]
}
</script>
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
    <a class="brand" href="#top" aria-label="Atletski klub Ivanić-Grad, početna">
      <svg><use href="#logo"/></svg>
      <span class="brand-txt"><b>Atletski klub</b><span>Ivanić-Grad</span></span>
    </a>
    <button class="nav-toggle" type="button" id="navToggle" aria-expanded="false" aria-controls="navMenu" aria-label="Izbornik"><span></span></button>
    <ul id="navMenu">
      <li><a href="#programi">Programi</a></li>
      <li><a href="#upis">Upis</a></li>
      <li><a href="#rezultati">Rezultati</a></li>
      <li><a href="vijesti.html">Vijesti</a></li>
      <li><a href="#blog">Blog</a></li>
      <li><a href="#klub">O klubu</a></li>
    </ul>
    <a class="btn btn-primary" href="#upis">Pridruži se</a>
  </div>
</nav>

<header class="hero" id="top">
  <div class="stripes" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="wrap hero-grid">
    <div class="hero-lead">
      <h1>Tvoj atletski početak <span class="g">kreće ovdje!</span></h1>
      <div class="hero-banners" aria-hidden="true">
        <span class="banner grad">Pridruži se</span>
        <span class="banner grad" style="margin-left:34px">treninzima atletike!</span>
      </div>
      <p><b style="color:var(--ink)">Mjesto gdje počinju prve pobjede!</b> Novi atletski klub za djecu, mlade i rekreativce, s treninzima na atletskoj stazi Sportskog parka Zelenjak. Upisi su otvoreni.</p>
      <div class="row">
        <a class="btn btn-primary" href="#upis">Prijavi se na probni trening</a>
        <a class="btn btn-ghost" href="#programi">Programi</a>
      </div>
    </div>

    <aside class="venue" aria-labelledby="venueTitle">
      <span class="banner" id="venueTitle"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>SP Zelenjak</span>
      <div class="venue-cols">
        <div>
          <h3>Za djecu i mlade</h3>
          <div class="slot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>Pon i sri, 19:00</div>
          <div class="slot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Sub, 9:00</div>
        </div>
        <div>
          <h3>Za odrasle (škola trčanja)</h3>
          <div class="slot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>Uto i čet, 19:00</div>
          <div class="slot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Sub, 8:30</div>
        </div>
      </div>
      <p class="venue-foot">Sportski park Zelenjak, Ivanić-Grad · promjene termina objavljujemo na <a href="https://www.instagram.com/ak_ivanic_grad/">@ak_ivanic_grad</a></p>
    </aside>
  </div>
  <div class="track" aria-hidden="true"><span class="banner">Dođi. Probaj. Pokreni se!</span></div>
</header>

<section class="facts" aria-label="Klub u brojkama">
  <div class="wrap">
    <div class="fact"><b>4</b><span>trake na novoj atletskoj stazi SP Zelenjak</span></div>
    <div class="fact"><b>6</b><span>termina treninga svaki tjedan</span></div>
    <div class="fact"><b>6</b><span>postolja na dvije utrke u 2026. godini</span></div>
    <div class="fact"><b>20+</b><span>godina trenerova iskustva u atletici</span></div>
  </div>
</section>

<main>
<section id="programi">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Programi</p>
      <h2>Staza za <span class="g">svaku</span> <span class="o">dob</span></h2>
      <p>Djeca uče osnovne oblike kretanja kroz igru, mladi grade temelje za natjecanja, a odrasli dobivaju plan i društvo za trčanje.</p>
    </div>
    <div class="programs">
      <article class="prog">
        <div class="age-band"><b>7–12</b><span>godina</span></div>
        <h3>Atletska škola</h3>
        <p>Trčanje, skakanje i bacanje kroz igru. Temelj za atletiku i za svaki drugi sport kojim se dijete kasnije bavi.</p>
        <ul class="checks"><li>Koordinacija, brzina i ravnoteža</li><li>Rad u manjim grupama</li><li>Dječja i školska natjecanja</li></ul>
        <p class="when">Pon i sri 19:00 · Sub 9:00</p>
      </article>
      <article class="prog">
        <div class="age-band"><b>12–18</b><span>godina</span></div>
        <h3>Atletski program</h3>
        <p>Sustavni trening i prve specijalizacije: sprint, skokovi, bacanja, srednje i duge pruge te sportsko hodanje.</p>
        <ul class="checks"><li>Tehnička i kondicijska priprema</li><li>Nastupi na prvenstvima</li><li>Praćenje napretka kroz sezonu</li></ul>
        <p class="when">Pon i sri 19:00 · Sub 9:00</p>
      </article>
      <article class="prog">
        <div class="age-band"><b>16+</b><span>godina</span></div>
        <h3>Škola trčanja</h3>
        <p>Za one koji žele početi trčati pametno ili se pripremiti za prvu utrku.</p>
        <ul class="checks"><li>Tehnika trčanja i disanja</li><li>Plan treninga prema cilju</li><li>Zajednički odlasci na utrke</li></ul>
        <p class="when">Uto i čet 19:00 · Sub 8:30</p>
      </article>
    </div>
  </div>
</section>

<section class="why">
  <div class="stripes" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="wrap why-grid">
    <div class="sec-head" style="margin:0">
      <p class="eyebrow">Zašto atletika</p>
      <h2><span class="g">Samopouzdanje</span> i <span class="o">disciplina</span></h2>
      <p>Na stazi se ne uče samo tehnika i brzina. Svaki trening je mala lekcija koju djeca i odrasli nose i izvan sporta.</p>
    </div>
    <div>
      <ul class="why-list">
        <li>kako postaviti cilj</li>
        <li>kako raditi na sebi korak po korak</li>
        <li>kako se nositi s uspjehom i neuspjehom</li>
        <li>kako ne odustati kad postane teško</li>
      </ul>
      <p class="banner grad"><b>Rezultat:</b> svaki trening gradi karakter, ne samo mišiće</p>
    </div>
  </div>
</section>

<section class="results-sec" id="rezultati">
  <div class="stripes" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="wrap results-grid">
    <div>
      <div class="sec-head">
        <p class="eyebrow">Rezultati · sezona 2026.</p>
        <h2>Šest postolja u <span class="g">prvoj</span> godini</h2>
        <p>Klub je u prvoj sezoni nastupio na dvije utrke. Za mnoge naše mlade atletičare bila je to prva utrka, prvi startni broj i prvi prolazak kroz cilj.</p>
      </div>
      <p class="res-naslov">Black Gold Night Run · 25. listopada</p>
      <div class="podium" aria-label="Postolja na Black Gold Night Runu">
        <div class="step p2"><span class="who">Tihomir Golner</span><span class="ev">10 km</span><div class="block">2</div></div>
        <div class="step p1"><span class="who">Bruno Erent</span><span class="ev">10 km · 33:17</span><div class="block">1</div></div>
        <div class="step p3"><span class="who">Tihana Golner Stričko</span><span class="ev">10 km Ž</span><div class="block">3</div></div>
      </div>
    </div>
    <div>
      <div class="res-scroll">
        <table class="res-table">
          <caption class="eyebrow" style="text-align:left;padding-bottom:12px;color:#CFDDD2">5 za Petrovo · 28. lipnja</caption>
          <thead><tr><th scope="col">Atletičar/ka</th><th scope="col">Disciplina</th><th scope="col">Plasman</th></tr></thead>
          <tbody>
            <tr class="top"><td>Pavel Bačun</td><td>200 m M</td><td>1.</td></tr>
            <tr><td>Lana Eva Erent</td><td>200 m Ž</td><td>9.</td></tr>
            <tr><td>Jana Matković</td><td>200 m Ž</td><td>14.</td></tr>
            <tr><td>Annie Budinski</td><td>400 m Ž</td><td>9.</td></tr>
            <tr><td>Julija Bradić</td><td>600 m Ž</td><td>4.</td></tr>
            <tr><td>Tena Matković</td><td>600 m Ž</td><td>5.</td></tr>
            <tr class="top"><td>Petar Pavelić</td><td>600 m M</td><td>2.</td></tr>
            <tr><td>Ian Ferinović</td><td>600 m M</td><td>6.</td></tr>
            <tr class="top"><td>Vid Njegovec</td><td>800 m M</td><td>3.</td></tr>
          </tbody>
        </table>
      </div>
      <div class="res-scroll" style="margin-top:26px">
        <table class="res-table">
          <caption class="eyebrow" style="text-align:left;padding-bottom:12px;color:#CFDDD2">Black Gold Night Run · 25. listopada</caption>
          <thead><tr><th scope="col">Atletičar/ka</th><th scope="col">Disciplina</th><th scope="col">Plasman</th></tr></thead>
          <tbody>
            <tr class="top"><td>Bruno Erent</td><td>10 km · 33:17</td><td>1.</td></tr>
            <tr class="top"><td>Tihomir Golner</td><td>10 km · 41:27</td><td>2.</td></tr>
            <tr class="top"><td>Tihana Golner Stričko</td><td>10 km Ž · 48:16</td><td>3.</td></tr>
            <tr><td>Benjamin Bartolić</td><td>5 km · 20:46</td><td>6.</td></tr>
          </tbody>
        </table>
      </div>
      <p class="res-note">Rezultati su sjajni, ali još važnije: naši članovi pokazali su hrabrost, veselje, zajedništvo i pravi sportski duh. <a href="vijesti.html" style="color:var(--green);font-weight:600">Svi izvještaji s utrka →</a></p>
    </div>
  </div>
</section>

<section id="upis">
  <div class="wrap join">
    <div>
      <div class="sec-head" style="margin-bottom:0">
        <p class="eyebrow">Upis</p>
        <h2>Postani dio <span class="g">naše ekipe!</span></h2>
        <p>Upisi traju tijekom cijele godine. Najlakše je doći na probni trening i vidjeti je li atletika za tebe.</p>
      </div>
      <ol class="steps">
        <li><div><b>Pošalji prijavu</b><p>Ispuni obrazac, pošalji mail ili nam se javi na +385 98 968 4016.</p></div></li>
        <li><div><b>Dođi na probni trening</b><p>Sportska odjeća, tenisice i boca vode. Ostalo je na nama.</p></div></li>
        <li><div><b>Sportski liječnički pregled</b><p>Potreban je za registraciju i nastup na natjecanjima.</p></div></li>
        <li><div><b>Pristupnica i članarina</b><p>Članarina iznosi 30 € mjesečno. Za maloljetne polaznike pristupnicu potpisuje roditelj.</p></div></li>
      </ol>
    </div>

    <form id="joinForm" action="https://formsubmit.co/atletski.klub.ivanic@gmail.com" method="POST" novalidate>
      <!-- FormSubmit: prijave stižu na mail kluba. Prvu prijavu klub mora potvrditi klikom na link iz Gmaila. -->
      <input type="hidden" name="_subject" value="Nova prijava za probni trening (web)">
      <input type="hidden" name="_captcha" value="false">
      <input type="hidden" name="_template" value="table">
      <input type="text" name="_honey" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
      <h3>Prijava za <span class="o">probni trening</span></h3>
      <div class="field">
        <label for="program">Program</label>
        <select id="program" name="program">
          <option>Atletska škola (7–12)</option>
          <option selected>Atletski program (12–18)</option>
          <option>Škola trčanja (16+)</option>
        </select>
      </div>
      <div class="two">
        <div class="field"><label for="ime">Ime i prezime polaznika</label><input id="ime" name="ime" autocomplete="name" placeholder="npr. Lana Horvat" required></div>
        <div class="field"><label for="god">Godina rođenja</label><input id="god" name="god" inputmode="numeric" placeholder="npr. 2013" required></div>
      </div>
      <div class="two">
        <div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="email" placeholder="ime@primjer.hr" required></div>
        <div class="field"><label for="tel">Mobitel</label><input id="tel" name="tel" type="tel" autocomplete="tel" placeholder="09x xxx xxxx"></div>
      </div>
      <div class="field"><label for="poruka">Iskustvo ili pitanje (neobavezno)</label><textarea id="poruka" name="poruka" placeholder="npr. Trenira nogomet dvije godine, zanima ga sprint."></textarea></div>
      <label class="check"><input type="checkbox" required id="gdpr"> Suglasan/na sam s obradom podataka radi dogovora o upisu. Za maloljetne daje privolu roditelj.</label>
      <button class="btn btn-primary" type="submit" style="justify-self:start">Pošalji prijavu</button>
      <p class="privacy-note">Podatke koristimo isključivo za kontakt oko upisa. Više u <a href="izjava-o-privatnosti.html">Izjavi o privatnosti</a>.</p>
      <p class="form-ok" id="formOk" hidden role="status">Prijava je poslana. Javit ćemo ti se s terminom probnog treninga.</p>
    </form>
  </div>
</section>

<section class="news-sec" id="vijesti">
  <div class="wrap">
    <div class="news-head">
      <div class="sec-head">
        <p class="eyebrow">Vijesti</p>
        <h2>Što se <span class="g">događa</span> u <span class="o">klubu</span></h2>
      </div>
    </div>
    <div class="news-list">
<?php foreach ($najnovije as $n): ?>
      <?= ak_card($n) ?>
<?php endforeach; ?>
    </div>
    <p class="news-sve"><a href="vijesti.html">Sve vijesti →</a></p>
  </div>
</section>

<section class="blog-sec" id="blog">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Blog</p>
      <h2>Znanje za <span class="g">roditelje</span> i <span class="o">trkače</span></h2>
      <p>Kratki, praktični tekstovi: od prvih minuta trčanja do toga zašto je atletika dobar izbor za svako dijete.</p>
    </div>
    <div class="blog">
      <button class="featured" data-article="a1">
        <div class="stripes" aria-hidden="true"><i></i><i></i><i></i></div>
        <div><span class="tag">Trčanje · 5 min čitanja</span><h3>Što se događa s <span class="g">tijelom</span> kad počneš trčati?</h3></div>
        <div style="display:grid;gap:14px"><p>Prvih par minuta možda i nije najlakše. Evo što se događa u tijelu nakon prvog treninga, prvog mjeseca i prve sezone.</p><span class="more">Pročitaj →</span></div>
      </button>
      <div class="blog-list">
        <button class="article-card" data-article="a2"><span class="tag">Za roditelje · 4 min</span><h3>3 razloga zašto bi tvoje dijete trebalo trenirati atletiku</h3><p>Motoričke sposobnosti, zdrave navike za cijeli život te samopouzdanje i disciplina.</p></button>
        <button class="article-card" data-article="a3"><span class="tag">Početnici · 5 min</span><h3>Prvih 5 km: plan za 8 tjedana</h3><p>Kako krenuti s trčanjem bez ozljeda, uz izmjenu hodanja i trčanja.</p></button>
        <button class="article-card" data-article="a4"><span class="tag">Upis · 3 min</span><h3>Sportski liječnički pregled: sve što trebate znati</h3><p>Tko ga mora obaviti, gdje i koliko vrijedi.</p></button>
        <button class="article-card" data-article="a5"><span class="tag">Trening · 3 min</span><h3>Što je važnije: brzina, snaga ili izdržljivost?</h3><p>U atletici nema „samo jedno bitno”. Zašto treniramo kompletne sportaše.</p></button>
        <button class="article-card" data-article="a6"><span class="tag">Trening · 2 min</span><h3>Zašto zagrijavanje nikad ne preskačemo</h3><p>Bez zagrijavanja: „auu, teško mi je”. Sa zagrijavanjem: „ajmo još jedan krug!”</p></button>
      </div>
    </div>
  </div>
</section>

<section id="klub">
  <div class="wrap coach">
    <div class="coach-card">
      <span class="role">Trener i osnivač</span>
      <span class="banner">Bruno Erent</span>
      <ul class="checks">
        <li>višestruki prvak Hrvatske</li>
        <li>višestruki hrvatski rekorder u sportskom hodanju i dugoprugaškom trčanju</li>
        <li>magistar kineziologije</li>
        <li>20+ godina u atletici, 30+ godina u sportu</li>
        <li>i dalje aktivan natjecatelj</li>
      </ul>
      <blockquote class="coach-quote">Atletika je bazni sport u kojem učimo osnovne oblike kretanja, te koji njeguje tri glavne karakteristike za razvoj mladih osoba: strpljenje, upornost i disciplinu. Vidimo kako danas djeca puno bolje barataju mobitelima nego se kreću. Nadam se kako ćemo kroz par godina doživjeti da u Ivanić-Gradu i okolici bude normalno vidjeti djecu koja trče, te roditelje koji se kreću s njima. Cilj je stvoriti aktivnu zajednicu, a upravo atletika i atletski klub tu mogu jako puno pomoći.<cite>Bruno Erent</cite></blockquote>
    </div>
    <div>
      <p class="eyebrow">O klubu</p>
      <h2 style="margin-top:12px">Novi atletski klub u <span class="o">Ivanić-Gradu!</span></h2>
      <p style="margin-top:16px;color:var(--ink-soft);max-width:60ch">Povijest Atletskog kluba Ivanić-Grad još se ne čita, ona se upravo piše. Svakim treningom, svakim novim članom i svakim prvim korakom. Jednog dana netko će reći: „Bio sam tu od samih početaka.”</p>
      <ol class="timeline" aria-label="Priča kluba">
        <li><time datetime="2026-03-28">28.3.</time><div><b>Nova sportska priča u Ivanić-Gradu</b><p>Klub predstavljen javnosti, a 30.3. gostovanje na Obiteljskom radiju Ivanić.</p></div></li>
        <li><time datetime="2026-04-04">4.4.</time><div><b>Uskrsni atletski izazov</b><p>Sportska subota na Trgu Vladimira Nazora: dječja utrka, trčanje preko prepona i igra „Uhvati trenera”.</p></div></li>
        <li><time datetime="2026-04-11">11.4.</time><div><b>Otvoreni trening na SP Zelenjak</b><p>Prvi pravi korak na stazi, a od 13.4. kreću redovni treninzi.</p></div></li>
        <li><time datetime="2026-06-28">28.6.</time><div><b>Prvi zajednički nastup</b><p>9 mladih atletičara na utrci 5 za Petrovo i tri mjesta na postolju.</p></div></li>
        <li><time datetime="2026-10-25">25.10.</time><div><b>Black Gold Night Run</b><p>Klub je bio suorganizator noćne utrke kroz Ivanić-Grad.</p></div></li>
      </ol>
    </div>
  </div>
</section>

<section style="padding-top:0">
  <div class="wrap faq">
    <div class="sec-head">
      <p class="eyebrow">Česta pitanja</p>
      <h2>Prije <span class="o">prvog</span> treninga</h2>
    </div>
    <div>
      <details open><summary>Treba li dijete imati iskustva u sportu?</summary><p>Ne. Grupe su napravljene upravo za djecu koja tek upoznaju sport i formiraju se prema dobi, a ne prema predznanju.</p></details>
      <details><summary>Što ponijeti na probni trening?</summary><p>Sportsku odjeću prilagođenu vremenu, tenisice i bočicu vode. Šiljci nisu potrebni.</p></details>
      <details><summary>Koliko košta članarina?</summary><p>Članarina iznosi <b>30 € mjesečno</b>. Način plaćanja, popuste i ostale uvjete dogovaramo pri upisu, a sve informacije dobiješ na <a href="mailto:atletski.klub.ivanic@gmail.com">atletski.klub.ivanic@gmail.com</a>.</p></details>
      <details><summary>Mogu li trenirati atletiku uz drugi sport?</summary><p>Da, i to preporučujemo. Opća atletska priprema poboljšava brzinu, koordinaciju i izdržljivost za bilo koji sport.</p></details>
      <details><summary>Moram li biti brz ili talentiran?</summary><p>Ne moraš biti brz. Ne moraš imati iskustva. Talent može pomoći na početku, ali ono što te stvarno vodi naprijed je upornost, rad i to da se pojaviš, iz treninga u trening. Samo trebaš napraviti prvi korak.</p></details>
      <details><summary>Kako se mogu javiti klubu?</summary><p>Pošalji poruku u inbox na Facebooku ili Instagramu, piši na <a href="mailto:atletski.klub.ivanic@gmail.com">atletski.klub.ivanic@gmail.com</a> ili nazovi +385 98 968 4016.</p></details>
      <details><summary>Nikad nisam trčao. Je li škola trčanja za mene?</summary><p>Upravo za tebe. Počinjemo izmjenom hodanja i trčanja i gradimo formu postupno, bez pritiska i u društvu.</p></details>
    </div>
  </div>
</section>
</main>

<footer>
  <div class="stripes" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="wrap">
    <div class="foot-cta">
      <h2>Postani dio <span class="g">naše ekipe!</span></h2>
      <a class="btn btn-primary" href="#upis">Pridruži se</a>
    </div>
    <div class="foot">
      <div><h4>Treninzi</h4><p>Sportski park Zelenjak<br>Ivanić-Grad</p></div>
      <div><h4>Kontakt</h4><p><a href="mailto:atletski.klub.ivanic@gmail.com">atletski.klub.ivanic@gmail.com</a><br><a href="tel:+385989684016">+385 98 968 4016</a></p></div>
      <div><h4>Stranica</h4><p><a href="izjava-o-privatnosti.html">Izjava o privatnosti</a></p></div>
      <div><h4>Prati nas</h4><p><a href="https://www.instagram.com/ak_ivanic_grad/">Instagram @ak_ivanic_grad</a><br><a href="https://www.facebook.com/people/Atletski-klub-Ivani%C4%87-Grad/61577517543701/">Facebook: Atletski klub Ivanić-Grad</a></p></div>
    </div>
    <div class="foot-bottom"><span>© 2026. Atletski klub Ivanić-Grad</span><span>Izrada stranice: <b>Saaspedia d.o.o.</b></span></div>
  </div>
</footer>

<dialog id="reader" aria-labelledby="readerTitle">
  <div class="dlg">
    <div class="dlg-bar"><span class="eyebrow" id="readerTag"></span><button class="btn btn-ghost" type="button" id="readerClose">Zatvori</button></div>
    <h3 id="readerTitle"></h3>
    <div id="readerBody" style="display:grid;gap:14px"></div>
  </div>
</dialog>

<script>
const ARTICLES={
  a1:{tag:"Trčanje",title:"Što se događa s tijelom kad počneš trčati?",body:`
    <p>Prvih par minuta možda i nije najlakše. Dah se ubrza, noge su teške i pitaš se zašto si uopće krenuo. To je normalno: tijelo se tek prebacuje iz mirovanja u rad.</p>
    <h4>Prvih 5 do 10 minuta</h4>
    <p>Srce i pluća ubrzavaju kako bi mišićima dopremili više kisika. Dok se taj sustav ne “uhoda”, mišići kratko rade bez dovoljno kisika i zato je početak najteži. Nakon nekoliko minuta disanje se ustali i trčanje postaje lakše.</p>
    <h4>Nakon treninga</h4>
    <ul><li>Tijelo luči endorfine i osjećaj zadovoljstva može trajati satima.</li><li>San je dublji, a razina stresa niža.</li></ul>
    <h4>Nakon nekoliko tjedana</h4>
    <ul><li>Puls u mirovanju pada jer srce svakim otkucajem izbaci više krvi.</li><li>Mišići stvaraju nove kapilare i bolje koriste kisik.</li><li>Isti tempo koji je bio težak sada ide lakše.</li></ul>
    <h4>Nakon nekoliko mjeseci</h4>
    <ul><li>Kosti i tetive postaju čvršće.</li><li>Poboljšava se koncentracija i raspoloženje.</li><li>Trčanje postaje navika, a ne obveza.</li></ul>
    <p>Zato je najvažniji prvi korak. Dođi na trening škole trčanja utorkom ili četvrtkom u 19:00 na SP Zelenjak.</p>`},
  a2:{tag:"Za roditelje",title:"3 razloga zašto bi tvoje dijete trebalo trenirati atletiku",body:`
    <p>Atletika stvara sportaše, ali još važnije: stvara jake ljude i sigurniju, discipliniraniju i samopouzdaniju djecu. Atletika je puno više od trčanja. To je mjesto gdje djeca uče upornost, razvijaju samopouzdanje i stvaraju zdrave navike koje ostaju za cijeli život.</p>
    <h4>1. Razvoj motoričkih sposobnosti</h4>
    <ul><li>brzina reakcije</li><li>koordinacija ruku i nogu</li><li>ravnoteža i kontrola tijela</li><li>eksplozivnost i agilnost</li></ul>
    <p><b>Rezultat:</b> dijete postaje spretnije i sigurnije u svoje tijelo.</p>
    <h4>2. Zdravlje i navike za cijeli život</h4>
    <ul><li>razvoj jakog i zdravog tijela</li><li>pravilno držanje i mobilnost</li><li>prevencija ozljeda</li><li>stvaranje rutine kretanja</li></ul>
    <p><b>Rezultat:</b> navike koje se izgrade u djetinjstvu ostaju za cijeli život.</p>
    <h4>3. Samopouzdanje i disciplina</h4>
    <ul><li>kako postaviti cilj</li><li>kako raditi na sebi korak po korak</li><li>kako se nositi s uspjehom i neuspjehom</li><li>kako ne odustati kad postane teško</li></ul>
    <p><b>Rezultat:</b> svaki trening gradi karakter, ne samo mišiće.</p>
    <p>Ako želiš da tvoje dijete krene kvalitetno i aktivno, atletika je savršen početak. Javi nam se i dogovori trening!</p>`},
  a3:{tag:"Početnici",title:"Prvih 5 km: plan za 8 tjedana",body:`
    <p>Najčešća greška početnika je prebrzi start. Plan ispod temelji se na izmjeni trčanja i hodanja, tri puta tjedno, s danom odmora između.</p>
    <ul><li><b>Tjedan 1–2:</b> 1 min trčanja + 2 min hodanja, 8 ponavljanja.</li><li><b>Tjedan 3–4:</b> 3 min trčanja + 1,5 min hodanja, 6 ponavljanja.</li><li><b>Tjedan 5–6:</b> 8 min trčanja + 2 min hodanja, 3 ponavljanja.</li><li><b>Tjedan 7:</b> 20 min laganog trčanja.</li><li><b>Tjedan 8:</b> 30 min ili 5 km u tempu u kojem možeš pričati.</li></ul>
    <h4>Tri pravila</h4>
    <ul><li>Trči sporo. Ako ne možeš izgovoriti rečenicu, uspori.</li><li>Ne povećavaj tjednu kilometražu više od 10 %.</li><li>Bol u zglobu nije umor. Stani i odmori.</li></ul>`},
  a4:{tag:"Upis",title:"Sportski liječnički pregled: sve što trebate znati",body:`
    <p>Za registraciju u Hrvatskom atletskom savezu i nastup na službenim natjecanjima potreban je važeći pregled specijalista medicine rada i sporta.</p>
    <ul><li><b>Tko ga treba?</b> Svi registrirani članovi koji se natječu, uključujući djecu.</li><li><b>Gdje?</b> U ordinacijama medicine rada i sporta. Popis najbližih dobit ćete od kluba.</li><li><b>Koliko vrijedi?</b> Najčešće godinu dana.</li><li><b>Što ponijeti?</b> Zdravstvenu iskaznicu i podatke o ranijim bolestima ili ozljedama.</li></ul>
    <p>Na probni trening možete doći i bez pregleda.</p>`},
  a5:{tag:"Trening",title:"Što je važnije: brzina, snaga ili izdržljivost?",body:`
    <p>Brzina te izvuče iz startnog bloka. Snaga ti daje moć u svakom odrazu. Izdržljivost te drži kad svi drugi stanu.</p>
    <p>Ali znaš što je zapravo najvažnije? <b>Balans svega navedenog.</b></p>
    <h4>Zašto balans</h4>
    <ul><li><b>Brzina</b> bez snage nema eksplozivnosti u odrazu i na startu.</li><li><b>Snaga</b> bez izdržljivosti nestaje u zadnjem krugu.</li><li><b>Izdržljivost</b> bez brzine znači da nikad ne možeš ubrzati kad treba.</li></ul>
    <p>U atletici nema „samo jedno bitno”. Pobjednici su oni koji znaju razvijati sve sposobnosti i koristiti ih u pravom trenutku. Zato kod nas ne treniraš samo „brzo” ili „jako”, nego postaješ kompletan sportaš.</p>
    <p>Dođi i saznaj gdje su tvoje granice, i kako ih pomaknuti. Upiši se!</p>`},
  a6:{tag:"Trening",title:"Zašto zagrijavanje nikad ne preskačemo",body:`
    <p>Bez zagrijavanja: „auu, teško mi je”. Sa zagrijavanjem: „ajmo još jedan krug!” Razlika? Ogromna.</p>
    <h4>Što zagrijavanje radi</h4>
    <ul><li>Postupno podiže puls i disanje, pa prvi kilometar nije šok za tijelo.</li><li>Zagrijani mišići i tetive elastičniji su i manje skloni ozljedama.</li><li>Dinamičke vježbe (skipovi, zabacivanja, iskoraci) bude koordinaciju prije brzog rada.</li></ul>
    <h4>Kako izgleda kod nas</h4>
    <ul><li>5 do 10 minuta laganog trčanja</li><li>mobilnost kukova, gležnjeva i ramena</li><li>atletska abeceda i nekoliko kratkih ubrzanja</li></ul>
    <p>Pametan trening počinje prije prvog koraka. Dođi i treniraj kako treba, vidimo se na stazi!</p>`},
  a7:{tag:"Oprema",title:"Kako odabrati tenisice za trčanje",body:`
    <p>Najskuplje tenisice nisu nužno najbolje. Prava tenisica je ona koja odgovara vašem stopalu i podlozi po kojoj trčite.</p>
    <ul><li><b>Gdje trčite?</b> Asfalt i staza traže drugačiji potplat od šumskih staza.</li><li><b>Koliko trčite?</b> Početnicima treba više amortizacije i stabilnosti.</li><li><b>Kako vam stopalo pada?</b> Specijalizirane trgovine mogu snimiti analizu koraka.</li><li><b>Ima li mjesta za prste?</b> Ostavite oko palac širine ispred nožnog palca.</li><li><b>Kupujete li popodne?</b> Stopalo tijekom dana nabubri, pa tada isprobavajte.</li></ul>
    <p>Djeci u atletskoj školi dovoljne su obične, udobne sportske tenisice. Šiljci dolaze kasnije.</p>`}
};
const dlg=document.getElementById('reader');
document.querySelectorAll('[data-article]').forEach(b=>b.addEventListener('click',()=>{
  const a=ARTICLES[b.dataset.article];
  document.getElementById('readerTag').textContent=a.tag;
  document.getElementById('readerTitle').textContent=a.title;
  document.getElementById('readerBody').innerHTML=a.body;
  dlg.showModal();
}));
document.getElementById('readerClose').addEventListener('click',()=>dlg.close());
dlg.addEventListener('click',e=>{if(e.target===dlg)dlg.close()});

const nav=document.querySelector('.nav'),navToggle=document.getElementById('navToggle');
navToggle.addEventListener('click',()=>{
  const open=nav.dataset.open==='true';
  nav.dataset.open=String(!open);
  navToggle.setAttribute('aria-expanded',String(!open));
});
document.getElementById('navMenu').addEventListener('click',e=>{
  if(e.target.closest('a')){nav.dataset.open='false';navToggle.setAttribute('aria-expanded','false');}
});

const form=document.getElementById('joinForm');
form.addEventListener('submit',e=>{
  const missing=[...form.querySelectorAll('[required]')].find(el=>el.type==='checkbox'?!el.checked:!el.value.trim());
  if(missing){
    e.preventDefault();
    missing.setCustomValidity(missing.type==='checkbox'?'Potrebna je privola za obradu podataka.':'Ispuni ovo polje.');
    missing.reportValidity();
    missing.setCustomValidity('');
    return;
  }
  // sve je ispunjeno: obrazac se stvarno šalje na mail kluba
  const btn=form.querySelector('button[type=submit]');
  btn.textContent='Šaljem…';
  btn.disabled=true;
});
</script>
</body>
</html>
