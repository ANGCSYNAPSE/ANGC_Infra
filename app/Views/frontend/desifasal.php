<?php
    // Self-contained premium landing page for Desi Fasal — no GSIPL theme chrome.
    // Live data comes from FrontController::buildDesiFasalData().
    $A   = 'assets/frontend/img/projects/desifasal/';
    $M   = $A . 'mushroom/';
    $WA  = '917800178002';                 // Brokrs — single point of contact
    $price   = (int) round($stats['price']);
    $minSqm  = (int) $stats['minSqm'];
    $retMax  = (int) $stats['returnMax'];

    // Honest gallery tiles: cultivation + crop + saffron only. No wild/stock shots.
    $galTiles = [
        ['img' => $shot['racks'],   'cap' => 'Vertical Cultivation Racks', 'cls' => 'g1'],
        ['img' => $shot['harvest'], 'cap' => 'Fresh Harvest',              'cls' => 'g2'],
        ['img' => $shot['saffron'], 'cap' => 'Saffron in Bloom',           'cls' => 'g3'],
        ['img' => $M . 'oyster.jpg','cap' => 'Oyster · Gourmet',           'cls' => 'g4'],
        ['img' => $M . 'gucchi.jpg','cap' => 'Gucchi Morel · Rare',        'cls' => 'g5'],
        ['img' => $shot['button'],  'cap' => 'Climate-Controlled Chamber', 'cls' => 'g6'],
    ];

    // SVG line-icons for the six advantages (this page loads no icon font).
    $advSvg = [
        '<path d="M12 3 l8 4 v5 c0 5 -4 8 -8 9 c-4 -1 -8 -4 -8 -9 V7 z M9 12 l2 2 4 -4"/>',                       // shield-check
        '<circle cx="12" cy="12" r="3"/><path d="M12 3 v3 M12 18 v3 M3 12 h3 M18 12 h3 M5.6 5.6 l2 2 M16.4 16.4 l2 2 M18.4 5.6 l-2 2 M7.6 16.4 l-2 2"/>', // managed / gear
        '<path d="M4 19 h16 M6 19 v-6 M11 19 V8 M16 19 v-9 M6 13 l5 -5 5 2 4 -6"/>',                              // growth chart
        '<path d="M12 21 C12 15 7 14 6 9 C9 10 10 11 11 13 C11 8 12 6 12 3 C12 6 13 8 13 13 C14 11 15 10 18 9 C17 14 12 15 12 21"/>', // leaf
        '<path d="M12 21 s-7 -5 -7 -11 a7 7 0 0 1 14 0 c0 6 -7 11 -7 11 z"/><circle cx="12" cy="10" r="2.5"/>',  // location pin
        '<path d="M10 4 v9 a3 3 0 1 0 4 0 V4 z M8 4 h6 M12 13 v5"/><circle cx="12" cy="17" r="1.4" fill="currentColor" stroke="none"/>', // thermometer
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Desi Fasal — Hybrid Mushroom &amp; Saffron Farming Land, Behror, Rajasthan</title>
<meta name="description" content="Desi Fasal — own farmland on NH-48, Behror, worked as a hybrid vertical farm. High-value mushrooms & saffron grown in stacked, climate-controlled tiers, from ₹11 lakhs (10 sq.mtr). Infrastructure by Grand Sapphire Infratech, operations by Saffroom Agro Elevate.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --ink:#0f1f14;
  --forest:#123320;
  --forest-2:#17492a;
  --green:#5faa32;
  --green-hi:#a5e05f;
  --gold:#c99a2e;
  --gold-hi:#e6c264;
  --saffron:#b06fc4;
  --ivory:#f2efe4;
  --paper:#f8f5ec;
  --paper-2:#fffdf8;
  --line-dark:rgba(201,154,46,.24);
  --line-light:rgba(15,31,20,.13);
  --mut-d:#93a693;
  --mut-l:#5c6b5c;
  --serif:'Fraunces', Georgia, serif;
  --sans:'Jost','Segoe UI',sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:var(--sans);background:var(--ink);color:var(--ivory);font-weight:300;line-height:1.65;-webkit-font-smoothing:antialiased}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
::selection{background:var(--green);color:var(--ink)}

/* ---------- utilities ---------- */
.wrap{max-width:1200px;margin:0 auto;padding:0 6vw}
.eyebrow{font-size:.72rem;letter-spacing:.32em;text-transform:uppercase;color:var(--gold);font-weight:500}
.sec-head{display:flex;align-items:flex-end;justify-content:space-between;gap:2rem;margin-bottom:3.2rem;flex-wrap:wrap}
h1,h2,h3{font-family:var(--serif);font-weight:400;line-height:1.06}
h2{font-size:clamp(2.2rem,4.5vw,3.5rem)}
.sec-head p{max-width:46ch;color:var(--mut-l);font-size:.98rem}
.light{background:var(--paper);color:var(--ink)}
.light .eyebrow{color:#9a7420}
.reveal{opacity:0;transform:translateY(26px);transition:opacity .8s ease,transform .8s ease}
.reveal.in{opacity:1;transform:none}
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  .reveal{opacity:1;transform:none;transition:none}
  .mq-track{animation:none!important}
  *{animation-duration:.01ms!important;transition-duration:.01ms!important}
}

/* ---------- nav ---------- */
nav{position:fixed;top:1.1rem;left:0;right:0;margin:0 auto;z-index:50;width:min(1260px,94vw);background:var(--paper);border-radius:20px;padding:.5rem .75rem .5rem 1.4rem;box-shadow:0 14px 40px rgba(0,0,0,.3);transition:box-shadow .35s ease,top .35s ease,padding .35s ease}
nav.scrolled{box-shadow:0 18px 55px rgba(0,0,0,.5);top:.7rem;padding-top:.32rem;padding-bottom:.32rem}
nav .wrap{max-width:none;width:100%;padding:0;margin:0}
.nav-in{display:flex;align-items:center;justify-content:space-between;gap:1.4rem}
.nav-logo{flex:0 0 auto;display:flex;align-items:center;gap:1.1rem}
.nav-logo img{height:56px;width:auto;transition:height .35s ease}
nav.scrolled .nav-logo img{height:46px}
.nav-logo::after{content:"";width:1px;align-self:stretch;background:var(--line-light);margin:.35rem 0}
.nav-links{display:flex;gap:clamp(1.1rem,2.2vw,1.9rem);align-items:center;list-style:none;flex:0 1 auto}
.nav-links a{font-size:.74rem;letter-spacing:.14em;text-transform:uppercase;color:var(--ink);opacity:.82;transition:.25s;white-space:nowrap}
.nav-links a:hover,.nav-links a:focus-visible{opacity:1;color:#2f7d32}
.btn{display:inline-flex;align-items:center;gap:.6rem;padding:.85rem 1.9rem;border:1px solid var(--green);color:var(--green-hi);font-size:.78rem;letter-spacing:.22em;text-transform:uppercase;font-weight:500;background:transparent;cursor:pointer;transition:.3s;font-family:var(--sans);white-space:nowrap}
.btn:hover,.btn:focus-visible{background:var(--green);color:var(--ink)}
.btn.solid{background:var(--green);color:var(--ink);border-color:var(--green)}
.btn.solid:hover{background:var(--green-hi);border-color:var(--green-hi)}
.nav-cta{background:var(--green);color:var(--ink);border:none;border-radius:999px;padding:.72rem 1.4rem;font-size:.7rem;letter-spacing:.14em;flex:0 0 auto}
.nav-cta:hover,.nav-cta:focus-visible{background:var(--green-hi);color:var(--ink)}
.burger{display:none;background:none;border:none;cursor:pointer;padding:.4rem}
.burger span{display:block;width:26px;height:2px;background:var(--ink);margin:6px 0;transition:.3s}

/* ---------- hero ---------- */
.hero{position:relative;min-height:100svh;overflow:hidden;display:flex;flex-direction:column}
.hero .bg{position:absolute;inset:0}
.hero .bg img{width:100%;height:100%;object-fit:cover;filter:brightness(.82) saturate(1.05)}
.hero .bg::after{content:"";position:absolute;inset:0;background:
  linear-gradient(rgba(8,20,12,.5),rgba(8,20,12,.22) 32%,rgba(8,20,12,.84)),
  linear-gradient(95deg,rgba(8,20,12,.9) 0%,rgba(8,20,12,.6) 40%,rgba(8,20,12,.12) 72%)}
.hero-body{position:relative;z-index:2;flex:1;display:flex;flex-direction:column;justify-content:center;width:min(1240px,92vw);margin:0 auto;padding:5rem 0 8.5rem}
.hero-body .eyebrow{color:var(--gold-hi);margin-bottom:1.5rem}
.hero-body h1{font-size:clamp(1.9rem,3.8vw,3.2rem);font-weight:500;max-width:24ch;line-height:1.16;color:#fff;text-shadow:0 4px 30px rgba(0,0,0,.4)}
.hero-body h1 em{font-style:italic;color:var(--green-hi)}
.hero-body h1 .hl{color:var(--green-hi)}
.hero-body p{max-width:50ch;margin-top:1.7rem;color:rgba(246,243,234,.96);font-size:1.04rem;text-shadow:0 2px 16px rgba(0,0,0,.65)}
.hero-pill{margin-top:2.6rem;align-self:flex-start;background:var(--green);color:var(--ink);border-radius:999px;padding:1.05rem 2.2rem;font-size:.8rem;letter-spacing:.18em;text-transform:uppercase;font-weight:500;display:inline-flex;align-items:center;gap:.7rem;transition:.3s}
.hero-pill:hover{background:var(--green-hi);transform:translateY(-2px)}
.hero-trust{position:absolute;z-index:3;right:4vw;bottom:2.4rem;background:rgba(10,26,16,.55);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1px solid var(--line-dark);border-radius:16px;padding:1.1rem 1.5rem;display:flex;align-items:center;gap:1rem}
.hero-trust .shield{width:38px;height:38px;border-radius:50%;background:var(--green);color:var(--ink);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex:0 0 auto}
.hero-trust .t1{font-size:.76rem;letter-spacing:.16em;text-transform:uppercase;color:var(--green-hi);font-weight:500}
.hero-trust .t2{font-size:.72rem;color:var(--mut-d);letter-spacing:.06em}
@media (max-width:760px){.hero-trust{position:static;margin:0 auto 2rem;width:fit-content}.hero-body{padding-bottom:2rem}}

/* ---------- marquee ---------- */
.mq{background:var(--gold);color:var(--ink);overflow:hidden;padding:.85rem 0;border-top:1px solid var(--gold-hi)}
.mq-track{display:flex;gap:3.2rem;width:max-content;animation:mq 34s linear infinite}
.mq-track span{font-size:.75rem;letter-spacing:.28em;text-transform:uppercase;font-weight:500;white-space:nowrap;display:flex;align-items:center;gap:3.2rem}
.mq-track span::after{content:"✦";font-size:.66rem}
@keyframes mq{to{transform:translateX(-50%)}}

/* ---------- opportunity ---------- */
.opp{padding:7rem 0}
.opp-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:var(--line-light);border:1px solid var(--line-light)}
.opp-img{position:relative;grid-column:span 2;overflow:hidden;background:var(--ink);min-height:300px}
.opp-img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .8s ease}
.opp-img:hover img{transform:scale(1.04)}
.opp-img figcaption{position:absolute;inset:auto 0 0 0;padding:2.2rem 2.2rem 1.6rem;background:linear-gradient(transparent,rgba(10,26,16,.9));color:var(--ivory);font-family:var(--serif);font-size:1.4rem}
.opp-img figcaption span{display:block;font-family:var(--sans);font-size:.64rem;letter-spacing:.28em;text-transform:uppercase;color:var(--green-hi);margin-bottom:.4rem}
.opp-card{background:var(--paper-2);padding:2.6rem 2.1rem;position:relative;transition:background .35s}
.opp-card:hover{background:#fff}
.opp-card .tag{font-size:.66rem;letter-spacing:.28em;text-transform:uppercase;color:#9a7420;font-weight:500}
.opp-card h3{font-size:1.6rem;margin:1rem 0 .8rem}
.opp-card p{font-size:.92rem;color:var(--mut-l)}
.opp-card .big{font-family:var(--serif);font-size:3rem;color:var(--green);line-height:1;position:absolute;top:1.5rem;right:1.7rem;opacity:.32}
@media (max-width:960px){.opp-grid{grid-template-columns:1fr 1fr}.opp-img{grid-column:span 2}}
@media (max-width:640px){.opp-grid{grid-template-columns:1fr}.opp-img{grid-column:span 1}}
.src-note{margin-top:1.6rem;font-size:.78rem;color:var(--mut-l);opacity:.8}

/* ---------- investment ---------- */
.invest{padding:7rem 0;position:relative;overflow:hidden;background:
  radial-gradient(760px 360px at 82% 4%,rgba(95,170,50,.14),transparent 62%),
  radial-gradient(600px 320px at 8% 96%,rgba(201,154,46,.1),transparent 60%),var(--forest)}
.invest-in{display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center}
.land-stage{aspect-ratio:1/1;position:relative;display:flex;align-items:center;justify-content:center;
  background:
   repeating-linear-gradient(0deg,rgba(165,224,95,.07) 0 1px,transparent 1px 42px),
   repeating-linear-gradient(90deg,rgba(165,224,95,.07) 0 1px,transparent 1px 42px),
   radial-gradient(closest-side,rgba(95,170,50,.12),transparent 74%)}
.land-box{position:relative;border:2px dashed var(--green-hi);transition:width .45s cubic-bezier(.4,0,.2,1),height .45s cubic-bezier(.4,0,.2,1);
  background:linear-gradient(135deg,rgba(95,170,50,.18),rgba(95,170,50,.03))}
.land-box .pin{position:absolute;width:12px;height:12px;background:var(--green-hi);border-radius:50%;box-shadow:0 0 0 4px rgba(95,170,50,.25)}
.pin.tl{top:-7px;left:-7px}.pin.tr{top:-7px;right:-7px}.pin.bl{bottom:-7px;left:-7px}.pin.br{bottom:-7px;right:-7px}
.land-read{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.1rem}
.land-read .v{font-family:var(--serif);font-size:clamp(2.4rem,4.6vw,3.6rem);color:var(--green-hi);line-height:1}
.land-read .u{font-size:.64rem;letter-spacing:.28em;text-transform:uppercase;color:var(--mut-d)}
.invest-ctrl .eyebrow{color:var(--gold-hi)}
.invest-ctrl h2{margin:1rem 0 1.2rem;color:#fff}
.invest-ctrl h2 em{font-style:italic;color:var(--green-hi)}
.invest-ctrl>p{color:var(--mut-d);max-width:46ch;margin-bottom:2.4rem}
input[type=range]{width:100%;appearance:none;-webkit-appearance:none;height:2px;background:linear-gradient(90deg,var(--green) var(--fill,0%),rgba(165,224,95,.22) var(--fill,0%));outline:none;cursor:pointer}
input[type=range]::-webkit-slider-thumb{appearance:none;-webkit-appearance:none;width:22px;height:22px;border-radius:50%;background:var(--forest);border:2px solid var(--green-hi);box-shadow:0 0 0 6px rgba(95,170,50,.18);cursor:grab}
input[type=range]::-moz-range-thumb{width:22px;height:22px;border-radius:50%;background:var(--forest);border:2px solid var(--green-hi);box-shadow:0 0 0 6px rgba(95,170,50,.18);cursor:grab}
.range-lbls{display:flex;justify-content:space-between;font-size:.7rem;letter-spacing:.18em;color:var(--mut-d);text-transform:uppercase;margin-top:.8rem}
.conv{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:var(--line-dark);border:1px solid var(--line-dark);margin-top:2.2rem}
.conv div{background:var(--forest);padding:1.2rem 1rem;text-align:center}
.conv .cv{font-family:var(--serif);font-size:1.5rem;color:var(--ivory)}
.conv .cv.hl{color:var(--green-hi)}
.conv .cl{font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;color:var(--mut-d);margin-top:.3rem}
.invest-ctrl .btn{margin-top:2.2rem}
.invest-note{margin-top:1.4rem;font-size:.76rem;color:var(--mut-d);opacity:.85;line-height:1.7}
.invest-note a{color:var(--green-hi);border-bottom:1px solid var(--line-dark)}

/* ---------- crops ---------- */
.crops{padding:7rem 0}
.crop-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:1.6rem}
.crop{background:var(--paper-2);border:1px solid var(--line-light);overflow:hidden;transition:transform .35s ease,box-shadow .35s ease}
.crop:hover{transform:translateY(-5px);box-shadow:0 20px 44px rgba(15,31,20,.13)}
.crop .ph{aspect-ratio:4/3;overflow:hidden}
.crop .ph img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.crop:hover .ph img{transform:scale(1.06)}
.crop .cb{padding:1.1rem 1.2rem 1.3rem}
.crop h3{font-size:1.3rem;margin-bottom:.15rem}
.crop .pr{font-size:.74rem;letter-spacing:.08em;font-weight:600;color:#2f7d32;text-transform:uppercase}
.crop.saffron .pr{color:#8e44ad}
.crop p{font-size:.85rem;color:var(--mut-l);margin-top:.5rem;line-height:1.6}
.crop-note{margin-top:1.8rem;font-size:.78rem;color:var(--mut-l);opacity:.8;text-align:center}

/* ---------- advantages ---------- */
.adv{padding:7rem 0;background:
  radial-gradient(720px 380px at 88% 6%,rgba(95,170,50,.1),transparent 60%),var(--forest-2);
  border-top:1px solid var(--line-dark);border-bottom:1px solid var(--line-dark)}
.adv .sec-head p{color:var(--mut-d)}
.adv-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:2.6rem 3rem;margin-top:1rem}
.adv-item{border-top:1px solid var(--line-dark);padding-top:1.5rem}
.adv-item svg{width:30px;height:30px;stroke:var(--green-hi);fill:none;stroke-width:1.3;stroke-linecap:round;stroke-linejoin:round;margin-bottom:1rem}
.adv-item h3{font-size:1.35rem;margin-bottom:.5rem;color:#fff}
.adv-item p{font-size:.9rem;color:var(--mut-d)}

/* ---------- gallery ---------- */
.gallery{padding:7rem 0}
.gallery .sec-head p{color:var(--mut-d)}
.gal-grid{display:grid;grid-template-columns:repeat(12,1fr);gap:1.1rem}
.gal-item{position:relative;overflow:hidden;cursor:pointer;border:1px solid var(--line-dark)}
.gal-item img{width:100%;height:100%;object-fit:cover;transition:transform .7s ease,filter .7s ease;filter:saturate(.94)}
.gal-item:hover img{transform:scale(1.05);filter:saturate(1.08)}
.gal-item .cap{position:absolute;inset:auto 0 0 0;padding:1.4rem 1.2rem .9rem;background:linear-gradient(transparent,rgba(10,26,16,.86));font-size:.7rem;letter-spacing:.24em;text-transform:uppercase;color:var(--green-hi)}
.g1{grid-column:span 7;aspect-ratio:16/10}
.g2{grid-column:span 5;aspect-ratio:4/3.43}
.g3{grid-column:span 5;aspect-ratio:4/3}
.g4{grid-column:span 4;aspect-ratio:1/1}
.g5{grid-column:span 3;aspect-ratio:3/4}
.g6{grid-column:span 5;aspect-ratio:16/10}
.lightbox{position:fixed;inset:0;background:rgba(8,18,11,.95);z-index:90;display:none;align-items:center;justify-content:center;padding:4vw}
.lightbox.open{display:flex}
.lightbox img{max-height:86vh;max-width:100%;border:1px solid var(--line-dark)}
.lightbox button{position:absolute;top:1.4rem;right:1.8rem;background:none;border:1px solid var(--green);color:var(--green-hi);width:44px;height:44px;font-size:1.2rem;cursor:pointer}
@media (max-width:960px){.g1,.g2,.g3,.g4,.g5,.g6{grid-column:span 12;aspect-ratio:16/10}}

/* ---------- location ---------- */
.loc{padding:7rem 0}
.loc-in{display:grid;grid-template-columns:1fr 1fr;gap:5rem}
.loc-list{list-style:none;margin-top:2.2rem}
.loc-list li{display:flex;justify-content:space-between;align-items:baseline;gap:1.5rem;padding:1.1rem 0;border-bottom:1px solid var(--line-light);font-size:.95rem}
.loc-list li strong{font-weight:500}
.loc-list li span{font-size:.72rem;letter-spacing:.18em;text-transform:uppercase;color:#9a7420;white-space:nowrap}
.loc-note{margin-top:1.4rem;font-size:.78rem;color:var(--mut-l);opacity:.82}
.loc-visual{border:1px solid var(--line-light);padding:2.6rem;background:#fff;display:flex;flex-direction:column;justify-content:center;gap:1.8rem}
.axis{display:flex;align-items:center;gap:.9rem}
.axis .city{font-family:var(--serif);font-size:1.35rem;white-space:nowrap}
.axis .track{flex:1;height:1px;background:repeating-linear-gradient(90deg,var(--green) 0 8px,transparent 8px 16px);position:relative}
.axis .track::after{content:"";position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:14px;height:14px;background:var(--green);border-radius:50%;box-shadow:0 0 0 5px rgba(95,170,50,.22)}
.axis-cap{text-align:center;font-size:.7rem;letter-spacing:.26em;text-transform:uppercase;color:#9a7420}
.loc-map{margin-top:1.6rem;border:1px solid var(--line-light)}
.loc-map iframe{width:100%;height:260px;border:0;display:block;filter:grayscale(.2)}

/* ---------- partners ---------- */
.partners{padding:7rem 0;background:var(--forest);border-top:1px solid var(--line-dark)}
.partners .sec-head p{color:var(--mut-d)}
.part-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1.4rem}
.part{border:1px solid var(--line-dark);padding:1.8rem 1.6rem;background:rgba(255,255,255,.03);transition:background .3s}
.part:hover{background:rgba(95,170,50,.06)}
.part .role{font-size:.6rem;letter-spacing:.24em;text-transform:uppercase;color:var(--green-hi);font-weight:500}
.part h3{font-size:1.3rem;margin:.6rem 0 .6rem;color:#fff}
.part p{font-size:.86rem;color:var(--mut-d);line-height:1.65}

/* ---------- enquiry ---------- */
.enquiry{padding:7rem 0;background:
  radial-gradient(800px 400px at 85% 0%,rgba(95,170,50,.12),transparent 60%),var(--forest-2)}
.enq-in{display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:start}
.enq-copy .lead{font-family:var(--serif);font-size:1.45rem;font-style:italic;color:var(--green-hi);margin-top:1.5rem;max-width:32ch}
.enq-meta{margin-top:2.6rem;display:grid;gap:1.05rem;font-size:.92rem;color:var(--mut-d)}
.enq-meta b{color:var(--ivory);font-weight:500}
.enq-meta a{color:var(--green-hi)}
form{display:grid;gap:1.5rem}
.field label{display:block;font-size:.68rem;letter-spacing:.26em;text-transform:uppercase;color:var(--gold-hi);margin-bottom:.55rem}
.field input,.field select,.field textarea{width:100%;background:transparent;border:none;border-bottom:1px solid var(--line-dark);padding:.7rem 0;color:var(--ivory);font-family:var(--sans);font-size:1rem;font-weight:300;transition:border-color .3s}
.field select{cursor:pointer}
.field select option{background:var(--forest);color:var(--ivory)}
.field input:focus,.field select:focus,.field textarea:focus{outline:none;border-color:var(--green)}
.field .err{font-size:.75rem;color:#e6a5a5;margin-top:.4rem;display:none}
.field.invalid input{border-color:#e6a5a5}
.field.invalid .err{display:block}
.form-ok{display:none;border:1px solid var(--green);padding:2rem;text-align:center}
.form-ok .t{font-family:var(--serif);font-size:1.5rem;color:var(--green-hi)}
.form-ok p{color:var(--mut-d);font-size:.9rem;margin-top:.5rem}
.form-ok p a{color:var(--green-hi)}

/* ---------- footer ---------- */
footer{padding:4.5rem 0 2.5rem;border-top:1px solid var(--line-dark)}
.foot-top{display:flex;justify-content:space-between;gap:3rem;flex-wrap:wrap;align-items:flex-start}
.foot-top img{height:50px;width:auto}
.foot-dev{margin-top:1rem;font-size:.8rem;color:var(--mut-d);letter-spacing:.05em;max-width:34ch}
.foot-dev b{color:var(--green-hi);font-weight:500}
.foot-links{display:flex;gap:2rem;list-style:none;flex-wrap:wrap}
.foot-links a{font-size:.74rem;letter-spacing:.2em;text-transform:uppercase;color:var(--mut-d);transition:.25s}
.foot-links a:hover{color:var(--green-hi)}
.foot-legal{margin-top:2.4rem;font-size:.72rem;color:var(--mut-d);opacity:.72;line-height:1.85}
.foot-base{margin-top:2.2rem;padding-top:1.6rem;border-top:1px solid var(--line-dark);display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;font-size:.72rem;letter-spacing:.12em;color:var(--mut-d)}

/* ---------- responsive ---------- */
@media (max-width:960px){.invest-in,.loc-in,.enq-in{grid-template-columns:1fr;gap:3.2rem}}
@media (max-width:1080px){
  .nav-links{position:fixed;inset:0;background:rgba(15,31,20,.98);flex-direction:column;justify-content:center;gap:2.4rem;transform:translateX(100%);transition:transform .4s ease}
  .nav-links.open{transform:none}
  .nav-links a{font-size:1rem;color:var(--ivory)}
  .burger{display:block;z-index:60}
}
@media (max-width:760px){.nav-cta{display:none}.land-stage{max-width:340px;margin:0 auto}
  .nav-logo img{height:44px}.nav-logo::after{display:none}nav{border-radius:16px;padding:.4rem .5rem .4rem 1.1rem}}

/* ---------- WhatsApp float ---------- */
.wa-fab{position:fixed;right:1.4rem;bottom:1.4rem;z-index:70;display:inline-flex;align-items:center;gap:.6rem;
  background:#25d366;color:#0b3d24;font-family:var(--sans);font-size:.74rem;letter-spacing:.12em;text-transform:uppercase;
  font-weight:600;padding:.85rem 1.2rem;border-radius:999px;box-shadow:0 12px 30px rgba(11,61,36,.4);
  transition:transform .3s ease,box-shadow .3s ease}
.wa-fab svg{width:1.35rem;height:1.35rem;flex:0 0 auto}
.wa-fab:hover{transform:translateY(-3px);box-shadow:0 18px 40px rgba(11,61,36,.5);color:#0b3d24}
@media(max-width:640px){.wa-fab{right:1rem;bottom:1rem;padding:.85rem}.wa-fab .wa-txt{display:none}}
@media(prefers-reduced-motion:reduce){.wa-fab{transition:none}.wa-fab:hover{transform:none}}
</style>
</head>
<body>

<!-- ============ NAV ============ -->
<nav id="nav">
  <div class="wrap nav-in">
    <a href="#top" class="nav-logo" aria-label="Desi Fasal home"><img src="<?= $A ?>desifasal-logo.png" alt="Desi Fasal"></a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#opportunity">Opportunity</a></li>
      <li><a href="#invest">Invest</a></li>
      <li><a href="#crops">Crops</a></li>
      <li><a href="#advantages">Advantages</a></li>
      <li><a href="#gallery">Gallery</a></li>
      <li><a href="#location">Location</a></li>
      <li><a href="#enquiry">Enquire</a></li>
    </ul>
    <a href="#enquiry" class="btn nav-cta">Book a Site Visit</a>
    <button type="button" class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
  </div>
</nav>

<!-- ============ HERO ============ -->
<header class="hero" id="top">
  <div class="bg"><img src="<?= esc($shot['racks'], 'attr') ?>" alt="Climate-controlled indoor mushroom cultivation racks at Desi Fasal"></div>
  <div class="hero-body">
    <div class="eyebrow">Hybrid Vertical Farming · Mushroom &amp; Saffron · Behror, Rajasthan</div>
    <h1><span class="hl">Smart hybrid</span> <span class="hl">vertical</span> ecosystems engineered for maximum yield, minimal waste, and <em>peak flavor.</em></h1>
    <p>A hybrid vertical farm on the Delhi–Jaipur corridor — high-value mushrooms and saffron grown in stacked, climate-controlled tiers, year-round. You own the ground; experts run the farm. From <?= $inr($stats['minInvest']) ?>.</p>
    <a href="#opportunity" class="hero-pill">Explore the Project →</a>
  </div>
  <div class="hero-trust">
    <div class="shield">✦</div>
    <div>
      <div class="t1">Infrastructure by GSIPL</div>
      <div class="t2">Grand Sapphire Infratech · Est. 2009</div>
    </div>
  </div>
</header>

<!-- ============ MARQUEE ============ -->
<div class="mq" aria-hidden="true">
  <div class="mq-track">
    <span>Hybrid Vertical Farming</span><span>From <?= $inr($stats['minInvest']) ?></span><span>Up to <?= $retMax ?>%* Yearly</span><span>Start With <?= $minSqm ?> Sq.Mtr.</span><span>Land You Own</span><span>Expert-Managed Farm</span><span>9 High-Value Crops</span><span>Stacked &amp; Climate-Controlled</span>
    <span>Hybrid Vertical Farming</span><span>From <?= $inr($stats['minInvest']) ?></span><span>Up to <?= $retMax ?>%* Yearly</span><span>Start With <?= $minSqm ?> Sq.Mtr.</span><span>Land You Own</span><span>Expert-Managed Farm</span><span>9 High-Value Crops</span><span>Stacked &amp; Climate-Controlled</span>
  </div>
</div>

<!-- ============ OPPORTUNITY ============ -->
<section class="light opp" id="opportunity">
  <div class="wrap">
    <div class="sec-head reveal">
      <div>
        <div class="eyebrow">The Opportunity · Why Desi Fasal</div>
        <h2>A farm-grown asset<br>on a rising corridor</h2>
      </div>
      <p>Global demand for medicinal mushrooms, gourmet varieties and premium spices is climbing fast — yet India holds under 2% of an ~$80&nbsp;billion global mushroom market. Desi Fasal turns that gap into owned farmland.</p>
    </div>
    <div class="opp-grid">
      <article class="opp-card reveal">
        <div class="big">01</div>
        <div class="tag">The Market</div>
        <h3>An ~$80B global market</h3>
        <p>Mushrooms are among the fastest-growing agricultural segments worldwide, and India — with under 2% share — has enormous headroom as diets and wellness demand shift.</p>
      </article>
      <article class="opp-card reveal">
        <div class="big">02</div>
        <div class="tag">The Produce</div>
        <h3>Nine high-value crops</h3>
        <p>From the everyday button mushroom to Reishi, Cordyceps, Gucchi morels and saffron — spanning food, gourmet, nutraceutical and medicinal markets.</p>
      </article>
      <article class="opp-card reveal">
        <div class="big">03</div>
        <div class="tag">Red Gold</div>
        <h3>Saffron, grown indoors</h3>
        <p>The world's most expensive spice, cultivated in controlled conditions on the same site — adding a premium, weather-independent crop to the farm.</p>
      </article>
      <article class="opp-card reveal">
        <div class="big">04</div>
        <div class="tag">The Model</div>
        <h3>You own, experts operate</h3>
        <p>You hold documented farmland; Grand Sapphire Infratech builds the infrastructure and Saffroom Agro Elevate runs cultivation through to market — a hands-off agricultural asset.</p>
      </article>
      <figure class="opp-img reveal">
        <img src="<?= esc($shot['button'], 'attr') ?>" alt="Rows of button mushrooms in a climate-controlled indoor farm">
        <figcaption><span>Inside the farm</span>Stacked, climate-controlled cultivation</figcaption>
      </figure>
    </div>
    <p class="src-note reveal">Market figures are indicative, drawn from publicly available industry sources. Crop and return outcomes depend on cultivation, market and operational factors.</p>
  </div>
</section>

<!-- ============ INVESTMENT ============ -->
<section class="invest" id="invest">
  <div class="wrap invest-in">
    <div class="land-stage reveal">
      <div class="land-box" id="landBox">
        <span class="pin tl"></span><span class="pin tr"></span><span class="pin bl"></span><span class="pin br"></span>
        <div class="land-read">
          <div class="v"><span id="sqmVal"><?= $minSqm ?></span></div>
          <div class="u">Sq. Metres</div>
        </div>
      </div>
    </div>
    <div class="invest-ctrl reveal">
      <div class="eyebrow">Your Investment</div>
      <h2>From <?= $inr($stats['minInvest']) ?>,<br><em>you own farmland.</em></h2>
      <p>Start from just <?= $minSqm ?> sq.mtr of farmland, worked in stacked vertical tiers for higher yield per square metre. Slide to size your holding — today's live rate rises periodically, so earlier entries hold the lower cost.</p>
      <input type="range" id="sqmRange" min="<?= $minSqm ?>" max="100" step="5" value="<?= $minSqm ?>" aria-label="Land size in square metres">
      <div class="range-lbls"><span><?= $minSqm ?> Sq.Mtr.</span><span>100 Sq.Mtr.</span></div>
      <div class="conv">
        <div><div class="cv hl" id="cvInvest"><?= $inr($stats['minInvest']) ?></div><div class="cl">Investment</div></div>
        <div><div class="cv" id="cvSqft">108</div><div class="cl">Sq. Feet</div></div>
        <div><div class="cv" id="cvRet">Up to <?= $retMax ?>%</div><div class="cl">Yearly*, After Possession</div></div>
      </div>
      <a href="#enquiry" class="btn solid" id="investCta">Enquire for <?= $minSqm ?> Sq.Mtr.</a>
      <p class="invest-note">
        Price per sq.mtr today: <b style="color:var(--green-hi)"><?= $inr($stats['price']) ?></b> — rises periodically.
        Returns are indicative, not fixed or guaranteed, and payable after possession.
        Existing investors can <a href="<?= site_url('properties/purchase') ?>">proceed to purchase online →</a>
      </p>
    </div>
  </div>
</section>

<!-- ============ CROPS ============ -->
<section class="light crops" id="crops">
  <div class="wrap">
    <div class="sec-head reveal">
      <div>
        <div class="eyebrow">What We Grow</div>
        <h2>Nine crops,<br>one farm</h2>
      </div>
      <p>Cultivated year-round in climate-controlled chambers — spanning everyday food, gourmet kitchens, wellness and medicine.</p>
    </div>
    <div class="crop-grid">
      <?php foreach ($products as $pr): ?>
        <article class="crop reveal <?= $pr['k'] === 'saffron' ? 'saffron' : '' ?>">
          <div class="ph"><img src="<?= esc($M . $pr['k'] . '.jpg', 'attr') ?>" alt="<?= esc($pr['n']) ?> mushroom" loading="lazy"></div>
          <div class="cb">
            <h3><?= esc($pr['n']) ?></h3>
            <div class="pr"><?= esc($pr['p']) ?></div>
            <p><?= esc($pr['d']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="crop-note reveal">Crop prices are indicative market ranges from publicly available sources and are subject to change.</p>
  </div>
</section>

<!-- ============ ADVANTAGES ============ -->
<section class="adv" id="advantages">
  <div class="wrap">
    <div class="sec-head reveal">
      <div>
        <div class="eyebrow">Why It Works</div>
        <h2>Built on land,<br>run by experts</h2>
      </div>
      <p>A land-backed agricultural investment, professionally managed and engineered for year-round yield.</p>
    </div>
    <div class="adv-grid">
      <?php foreach ($usps as $i => $u): ?>
        <div class="adv-item reveal">
          <svg viewBox="0 0 24 24" aria-hidden="true"><?= $advSvg[$i] ?? $advSvg[0] ?></svg>
          <h3><?= esc($u['t']) ?></h3>
          <p><?= esc($u['d']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ GALLERY ============ -->
<section class="gallery" id="gallery">
  <div class="wrap">
    <div class="sec-head reveal">
      <div>
        <div class="eyebrow">The Farm</div>
        <h2>Inside Desi Fasal</h2>
      </div>
      <p>Cultivation, harvest and crop imagery from the Desi Fasal project.</p>
    </div>
    <div class="gal-grid">
      <?php foreach ($galTiles as $t): ?>
        <figure class="gal-item <?= $t['cls'] ?> reveal">
          <img src="<?= esc($t['img'], 'attr') ?>" alt="<?= esc($t['cap']) ?> — Desi Fasal">
          <figcaption class="cap"><?= esc($t['cap']) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-label="Image preview">
  <button type="button" id="lbClose" aria-label="Close preview">✕</button>
  <img src="" alt="" id="lbImg">
</div>

<!-- ============ LOCATION ============ -->
<section class="light loc" id="location">
  <div class="wrap loc-in">
    <div class="reveal">
      <div class="eyebrow">Location</div>
      <h2 style="margin-top:1rem">On the NH-48 corridor</h2>
      <ul class="loc-list">
        <li><strong>Village Jainpurwas, Tehsil Behror</strong><span>Site</span></li>
        <li><strong>NH-48 Delhi–Jaipur Highway frontage</strong><span>Adjoining</span></li>
        <li><strong>Namo Bharat rapid rail (Delhi–Alwar)</strong><span>Announced</span></li>
        <li><strong>Delhi–Mumbai Industrial Corridor</strong><span>Influence zone</span></li>
        <li><strong>District Kotputli-Behror industrial belt</strong><span>Around it</span></li>
        <?php foreach ($location['routes'] as $r): ?>
          <li><strong>From <?= esc($r['from']) ?></strong><span><?= esc($r['km']) ?> · <?= esc($r['time']) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <p class="loc-note"><?= esc($location['address']) ?>. Distances and drive times vary by route and traffic; proposed infrastructure is subject to government execution timelines.</p>
    </div>
    <div class="reveal">
      <div class="loc-visual">
        <div class="axis">
          <div class="city">Gurugram</div>
          <div class="track"></div>
          <div class="city">Jaipur</div>
        </div>
        <div class="axis-cap">Behror sits midway on NH-48</div>
      </div>
      <div class="loc-map">
        <?= $project['map'] ?? '<iframe src="https://www.google.com/maps?q=Behror,+Rajasthan&output=embed" title="Desi Fasal location" loading="lazy"></iframe>' ?>
      </div>
    </div>
  </div>
</section>

<!-- ============ PARTNERS ============ -->
<section class="partners" id="partners">
  <div class="wrap">
    <div class="sec-head reveal">
      <div>
        <div class="eyebrow">Trusted Partners</div>
        <h2>End-to-end<br>project management</h2>
      </div>
      <p>Land, infrastructure, cultivation, sales and support — handled by a chain of specialist companies.</p>
    </div>
    <div class="part-grid">
      <?php foreach ($partners as $pt): ?>
        <article class="part reveal">
          <div class="role"><?= esc($pt['role']) ?></div>
          <h3><?= esc($pt['org']) ?></h3>
          <p><?= esc($pt['d']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ ENQUIRY ============ -->
<section class="enquiry" id="enquiry">
  <div class="wrap enq-in">
    <div class="enq-copy reveal">
      <div class="eyebrow">Book Your Land</div>
      <h2 style="margin-top:1rem;color:#fff">Bookings are open</h2>
      <p class="lead">"Own the ground; let the harvest work for you."</p>
      <div class="enq-meta">
        <div><b>Developer</b> — Grand Sapphire Infratech Pvt. Ltd.</div>
        <div><b>Operations</b> — Saffroom Agro Elevate Pvt. Ltd.</div>
        <div><b>Site</b> — <?= esc($location['address']) ?></div>
        <div><b>Sales Office</b> — <?= esc($salesOffice) ?></div>
        <div><b>Call / WhatsApp</b> — <a href="https://wa.me/<?= $WA ?>" target="_blank" rel="noopener noreferrer">+91 78001 78002</a></div>
        <div><b>Web</b> — <a href="<?= esc($siteUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">desifasal.in</a></div>
      </div>
    </div>
    <div class="reveal">
      <form id="enqForm" novalidate>
        <div class="field" id="fName">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" autocomplete="name" placeholder="Your name">
          <div class="err">Please enter your name.</div>
        </div>
        <div class="field" id="fPhone">
          <label for="phone">Mobile Number</label>
          <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="10-digit mobile" inputmode="numeric">
          <div class="err">Enter a valid 10-digit Indian mobile number.</div>
        </div>
        <div class="field">
          <label for="size">Interested Land Size</label>
          <select id="size" name="size">
            <option><?= $minSqm ?> – 25 Sq.Mtr. (from <?= $inr($stats['minInvest']) ?>)</option>
            <option>30 – 50 Sq.Mtr.</option>
            <option>55 – 100 Sq.Mtr.</option>
            <option>Not sure — advise me</option>
          </select>
        </div>
        <div class="field">
          <label for="msg">Message (optional)</label>
          <textarea id="msg" name="msg" rows="2" placeholder="Preferred visit date, questions…"></textarea>
        </div>
        <button type="submit" class="btn solid" style="justify-self:start">Request a Call Back</button>
      </form>
      <div class="form-ok" id="formOk">
        <div class="t">Almost there — tap send on WhatsApp.</div>
        <p>We've opened WhatsApp with your details ready to send to our team. Tap send and we'll reach you to schedule your site visit at Desi Fasal, Behror. If it didn't open, message us on <a href="https://wa.me/<?= $WA ?>" target="_blank" rel="noopener noreferrer">+91 78001 78002</a>.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer>
  <div class="wrap">
    <div class="foot-top">
      <div>
        <img src="<?= $A ?>desifasal-logo-white.png" alt="Desi Fasal">
        <div class="foot-dev">A project by <a href="/"><b>Grand Sapphire Infratech Pvt. Ltd.</b></a><br><?= esc($location['address']) ?></div>
      </div>
      <ul class="foot-links">
        <li><a href="#opportunity">Opportunity</a></li>
        <li><a href="#crops">Crops</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#location">Location</a></li>
        <li><a href="#enquiry">Enquire</a></li>
        <li><a href="<?= esc($siteUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">desifasal.in ↗</a></li>
      </ul>
    </div>
    <p class="foot-legal">Disclaimer: This webpage is for informational purposes only and does not constitute a legal offer or investment advice. Returns are indicative, not fixed or guaranteed, and are payable after possession. The unit price increases periodically; the price shown is today's live rate. Crop prices and market figures are drawn from publicly available sources and are subject to change. Images include cultivation, harvest and crop photography representative of the produce. Buyers are advised to verify all details independently before purchase.</p>
    <div class="foot-base">
      <span>© <span id="yr"></span> Grand Sapphire Infratech Pvt. Ltd. · Desi Fasal, Behror, Rajasthan</span>
      <span>Own the land. We grow the harvest.</span>
    </div>
  </div>
</footer>

<!-- ============ WHATSAPP FLOAT ============ -->
<a class="wa-fab" href="https://wa.me/<?= $WA ?>?text=Hi%2C%20I%27m%20interested%20in%20the%20Desi%20Fasal%20project%2C%20Behror.%20Please%20share%20details." target="_blank" rel="noopener noreferrer" aria-label="Chat with Desi Fasal on WhatsApp">
  <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16.04 3C9.4 3 4 8.4 4 15.04c0 2.12.56 4.19 1.62 6.02L4 29l8.13-1.58a12 12 0 0 0 3.9.65h.01C22.68 28.07 28 22.67 28 16.04 28 8.4 22.68 3 16.04 3Zm0 21.9h-.01a9.9 9.9 0 0 1-3.79-.74l-.27-.11-4.82.94.96-4.7-.18-.28a9.86 9.86 0 0 1-1.5-5.22c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.47-4.44 9.91-9.9 9.91Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.48-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/></svg>
  <span class="wa-txt">Chat on WhatsApp</span>
</a>

<script>
/* ---------- nav ---------- */
const nav=document.getElementById('nav');
addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>40),{passive:true});
const burger=document.getElementById('burger'),links=document.getElementById('navLinks');
burger.addEventListener('click',()=>links.classList.toggle('open'));
links.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>links.classList.remove('open')));

/* ---------- reveal on scroll ---------- */
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));

/* ---------- investment calculator ---------- */
const UNIT_PRICE=<?= $price ?>, MIN_SQM=<?= $minSqm ?>, RET_MAX=<?= $retMax ?>;
const inr=n=>new Intl.NumberFormat('en-IN',{style:'currency',currency:'INR',maximumFractionDigits:0}).format(n);
const range=document.getElementById('sqmRange'),box=document.getElementById('landBox'),
  sqmVal=document.getElementById('sqmVal'),cvInvest=document.getElementById('cvInvest'),
  cvSqft=document.getElementById('cvSqft'),cvRet=document.getElementById('cvRet'),
  investCta=document.getElementById('investCta');
function drawLand(){
  const sqm=+range.value,min=MIN_SQM,max=100;
  const scale=.5+.44*((sqm-min)/(max-min));
  const stage=box.parentElement.getBoundingClientRect();
  const base=Math.min(stage.width,stage.height)*.92;
  box.style.width=(base*scale)+'px';
  box.style.height=(base*scale*.9)+'px';
  sqmVal.textContent=sqm;
  const invest=sqm*UNIT_PRICE;
  cvInvest.textContent=inr(invest);
  cvSqft.textContent=Math.round(sqm*10.7639).toLocaleString('en-IN');
  cvRet.textContent='Up to '+inr(invest*RET_MAX/100);
  investCta.textContent='Enquire for '+sqm+' Sq.Mtr.';
  range.style.setProperty('--fill',((sqm-min)/(max-min)*100)+'%');
}
range.addEventListener('input',drawLand);
addEventListener('resize',drawLand);
drawLand();
investCta.addEventListener('click',()=>{
  const sel=document.getElementById('size'),sqm=+range.value;
  sel.selectedIndex=sqm<=25?0:sqm<=50?1:2;
});

/* ---------- gallery lightbox ---------- */
const lb=document.getElementById('lightbox'),lbImg=document.getElementById('lbImg');
document.querySelectorAll('.gal-item img').forEach(img=>{
  img.parentElement.addEventListener('click',()=>{lbImg.src=img.src;lbImg.alt=img.alt;lb.classList.add('open')});
});
document.getElementById('lbClose').addEventListener('click',()=>lb.classList.remove('open'));
lb.addEventListener('click',e=>{if(e.target===lb)lb.classList.remove('open')});
addEventListener('keydown',e=>{if(e.key==='Escape')lb.classList.remove('open')});

/* ---------- enquiry form → WhatsApp (no backend) ---------- */
const form=document.getElementById('enqForm');
form.addEventListener('submit',e=>{
  e.preventDefault();
  const fN=document.getElementById('fName'),fP=document.getElementById('fPhone');
  const name=document.getElementById('name').value.trim();
  const phone=document.getElementById('phone').value.replace(/\D/g,'');
  let ok=true;
  fN.classList.toggle('invalid',!name); if(!name)ok=false;
  const badPhone=!/^[6-9]\d{9}$/.test(phone);
  fP.classList.toggle('invalid',badPhone); if(badPhone)ok=false;
  if(!ok)return;
  const WA_NUMBER='<?= $WA ?>';
  const size=document.getElementById('size').value;
  const msg=document.getElementById('msg').value.trim();
  const lines=['New Desi Fasal enquiry','Name: '+name,'Mobile: '+phone,'Interested land: '+size];
  if(msg)lines.push('Message: '+msg);
  window.open('https://wa.me/'+WA_NUMBER+'?text='+encodeURIComponent(lines.join('\n')),'_blank','noopener');
  form.style.display='none';
  document.getElementById('formOk').style.display='block';
});

document.getElementById('yr').textContent=new Date().getFullYear();
</script>
</body>
</html>
