<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b30">
    <title>{{ $settings->get('groom_name_en', 'Groom') }} & {{ $settings->get('bride_name_en', 'Bride') }} | Wedding Invitation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>

:root{
 --forest:#173f32;--forest-deep:#102b22;--forest-soft:#285844;
 --gold:#bd9857;--gold-light:#e8d7ad;--paper:#fffdf8;--cream:#f6f2e9;
 --ink:#263a31;--muted:#758078;--line:#e9e0cf;
 --shadow:0 24px 70px rgba(18,43,33,.13)
}
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:24px}
body{margin:0;padding:0;background:#10251e;color:var(--ink);font-family:'Noto Sans Khmer',sans-serif;font-weight:400}
body.invitation-locked{overflow:hidden}
img{max-width:100%}
.english{font-family:'Cormorant Garamond',Georgia,serif}
.page{width:min(920px,calc(100% - 30px));margin:42px auto;padding:10px;background:linear-gradient(135deg,#d9bd7d,#fff0c9 45%,#b58a43);border-radius:8px;box-shadow:0 30px 90px rgba(0,0,0,.32)}
.paper{position:relative;overflow:hidden;padding:clamp(24px,5.5vw,60px);background:var(--paper);border:1px solid #d4b777;text-align:center}
.paper:before,.paper:after{content:'✦';position:absolute;color:rgba(196,154,82,.55);font-size:22px;pointer-events:none}
.paper:before{top:14px;left:17px}.paper:after{right:17px;bottom:14px}
.topline{display:flex;align-items:center;justify-content:center;gap:13px;color:var(--gold);font-size:10px;letter-spacing:3px;text-transform:uppercase}
.topline:before,.topline:after{content:'';width:42px;height:1px;background:var(--gold-light)}
.seal{width:58px;height:58px;margin:24px auto 16px;display:grid;place-items:center;border:1px solid var(--gold);border-radius:50%;color:var(--gold);font-family:'Cormorant Garamond',serif;font-size:25px;box-shadow:inset 0 0 0 4px rgba(196,154,82,.09)}
.intro{max-width:590px;margin:0 auto 25px;color:var(--muted);font-size:13px;line-height:2.15}
.names{display:flex;flex-direction:column;align-items:center;gap:0;margin:22px 0 17px}
.name{color:var(--forest);font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(42px,8vw,76px);font-weight:500;line-height:1.02;overflow-wrap:anywhere}
.amp{position:relative;margin:9px 0;color:var(--gold);font-family:'Cormorant Garamond',serif;font-size:43px;font-style:italic;line-height:1}
.subline{color:#98753d;font-size:11px;letter-spacing:1.4px;margin:0 0 25px}
.guest-panel{position:relative;max-width:540px;margin:30px auto;padding:22px 18px;background:linear-gradient(135deg,#f3f6f1,#fffdf8);border:1px solid var(--gold-light);outline:4px solid rgba(196,154,82,.08)}
.guest-label{color:#9a783f;font-size:10px;letter-spacing:2px;text-transform:uppercase}
.guest-name{margin:9px 0 5px;color:var(--forest);font-size:clamp(19px,4vw,26px);font-weight:700;line-height:1.7;overflow-wrap:anywhere}
.guest-count{color:var(--muted);font-size:12px}
.date-panel{display:flex;align-items:center;justify-content:center;gap:20px;margin:30px auto;padding:18px 8px;border-top:1px solid var(--gold-light);border-bottom:1px solid var(--gold-light);max-width:560px}
.date-part{min-width:0}.date-day{color:var(--forest);font-family:'Cormorant Garamond',serif;font-size:clamp(34px,7vw,50px);line-height:1}.date-meta{color:var(--muted);font-size:11px;letter-spacing:1px;margin-top:5px}.date-divider{width:1px;height:48px;background:var(--gold-light)}
.section{margin:34px auto 0;padding-top:27px;border-top:1px solid var(--line);max-width:680px}
.section-heading{margin:0 0 20px;color:var(--forest);font-family:'Cormorant Garamond',serif;font-size:31px;font-weight:500}
.section-km{display:block;margin-top:3px;color:#9a783f;font-family:'Noto Sans Khmer',sans-serif;font-size:12px;font-weight:500}
.family-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}
.family-card{padding:18px 12px;background:#faf8f1;border:1px solid var(--line)}
.family-card h3{margin:0 0 10px;color:#9a783f;font-size:13px;font-weight:600}
.family-card p{margin:5px 0;color:var(--ink);font-size:12px;line-height:1.9}
.venue-name{color:var(--forest);font-size:17px;font-weight:600;line-height:1.8}
.venue-link{display:inline-flex;margin-top:12px;padding:10px 17px;border:1px solid var(--gold);border-radius:30px;color:var(--forest);font-size:12px;text-decoration:none;transition:.2s}
.venue-link:hover{background:var(--forest);color:white;border-color:var(--forest)}
.actions{display:flex;flex-wrap:wrap;justify-content:center;gap:9px;margin:20px 0 0}
.button{display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:10px 17px;border:1px solid var(--forest);border-radius:30px;background:var(--forest);color:#fffdf7;font-family:inherit;font-size:11px;text-decoration:none;cursor:pointer;transition:.2s}
.button:hover{background:var(--gold);border-color:var(--gold);transform:translateY(-1px)}
.button.secondary{background:transparent;color:var(--forest);border-color:var(--gold)}
.button.secondary:hover{background:#f5efdf}
.footer{margin-top:38px;padding-top:23px;border-top:1px solid var(--line);color:var(--muted);font-size:11px;line-height:2}
.footer-heart{margin:7px 0;color:var(--gold);font-size:20px}
.contact-details{margin:16px auto 0;color:var(--muted);font-size:11px;line-height:2}
.contact-details a{display:inline-block;margin:0 7px;color:#98753d;text-decoration:none}

/* Main cinematic hero */
.cinematic-hero{position:relative;min-height:100svh;min-height:100dvh;overflow:hidden;display:flex;align-items:center;justify-content:center;padding:88px 18px 54px;background:#17251f;isolation:isolate}
.cinematic-hero:before{content:"";position:absolute;inset:-30px;z-index:-2;background-image:var(--hero-image);background-size:cover;background-position:center 35%;filter:blur(20px) brightness(.42);transform:scale(1.08)}
.cinematic-hero:after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(16,25,20,.48),rgba(16,25,20,.08) 50%,rgba(16,25,20,.48)),linear-gradient(0deg,rgba(8,20,15,.36),transparent 48%)}
.hero-nav{position:absolute;top:0;left:0;right:0;z-index:5;display:flex;align-items:center;justify-content:space-between;gap:14px;padding:18px clamp(14px,4vw,64px);color:#fff8e9}
.hero-brand{font-family:'Cormorant Garamond',serif;font-size:clamp(16px,2vw,26px);letter-spacing:.4px;text-shadow:0 2px 12px #0008;max-width:55%;overflow-wrap:anywhere}
.hero-links{display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:clamp(8px,1.7vw,22px)}
.hero-links a{color:#fff8e9;text-decoration:none;font-size:clamp(8px,.8vw,10px);letter-spacing:1px;text-transform:uppercase;opacity:.95}
.hero-links a:hover{color:#f0d69c}
.hero-frame{position:relative;width:clamp(280px,40vw,500px);height:min(82svh,820px);height:min(82dvh,820px);min-height:540px;max-height:820px;aspect-ratio:3/5;display:flex;align-items:center;justify-content:center;text-align:center;overflow:hidden;background:#d8cfc0;box-shadow:0 28px 90px rgba(0,0,0,.42)}
.hero-frame:before{content:"";position:absolute;inset:0;background-image:var(--hero-image);background-size:cover;background-position:center 32%}
.hero-frame:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(20,24,21,.10),rgba(20,24,21,.02) 38%,rgba(20,24,21,.48));pointer-events:none}
.hero-frame-photo{position:absolute;z-index:0;inset:0;width:100%;height:100%;object-fit:contain;object-position:center;background:rgba(246,240,226,.94)}
.hero-frame-border{position:absolute;inset:clamp(8px,1.4vw,14px);border:1px solid rgba(255,246,220,.68);z-index:2;pointer-events:none}
.hero-copy{position:relative;z-index:3;width:100%;padding:clamp(22px,4vw,48px);color:#fffdf5}
.hero-eyebrow{font-size:clamp(8px,1vw,11px);letter-spacing:clamp(2px,.5vw,5px);text-transform:uppercase;color:#f4e6c6}
.hero-names{margin:clamp(18px,4vh,38px) 0 12px;font-family:'Cormorant Garamond',serif;font-size:clamp(34px,5.2vw,66px);font-weight:400;line-height:1.02;text-wrap:balance;overflow-wrap:anywhere;text-shadow:0 2px 16px #0005}
.hero-amp{color:#e8c77e;font-style:italic}
.hero-subtitle{margin:18px auto;color:#fff8e9;font-size:clamp(9px,1vw,11px);letter-spacing:clamp(1px,.35vw,2px);line-height:1.9;text-transform:uppercase}
.hero-date{margin:18px 0;color:#fff5d9;font-family:'Cormorant Garamond',serif;font-size:clamp(17px,2vw,24px);letter-spacing:3px}
.hero-cta{display:inline-flex;align-items:center;justify-content:center;min-height:42px;margin-top:14px;padding:11px 22px;border:1px solid rgba(255,245,220,.8);border-radius:40px;background:rgba(25,65,51,.55);color:#fffdf5;text-decoration:none;font-size:10px;letter-spacing:1.3px;text-transform:uppercase;backdrop-filter:blur(8px)}
.hero-cta:hover{background:#c49a52;color:#17251f}
.hero-scroll{position:absolute;bottom:17px;left:0;right:0;z-index:3;text-align:center;color:#fff8e9;font-size:9px;letter-spacing:2px;text-transform:uppercase}

/* Opening invitation cover */
.opening-cover{position:fixed;inset:0;z-index:10000;display:grid;place-items:center;padding:22px 16px;background:#13251e;overflow-y:auto;overscroll-behavior:contain;transition:opacity .75s ease,visibility .75s ease}
.opening-cover:before{content:"";position:absolute;inset:-24px;background-image:var(--opening-bg);background-size:cover;background-position:center 35%;filter:blur(18px) brightness(.34);transform:scale(1.08)}
.opening-cover:after{content:"";position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(28,56,43,.15),rgba(5,16,12,.62))}
.opening-card{position:relative;z-index:1;width:min(100%,410px);max-height:calc(100dvh - 36px);overflow:auto;padding:10px;border:1px solid #d5b875;border-radius:5px;background:linear-gradient(145deg,#d7bd80,#fff3d4 35%,#b58a43);box-shadow:0 28px 90px rgba(0,0,0,.48),0 0 0 6px rgba(220,190,125,.12);transform:translateY(0) scale(1);transition:transform .85s cubic-bezier(.2,.75,.2,1),opacity .6s ease}
.opening-card-inner{position:relative;padding:24px 20px 22px;text-align:center;background:#fffdf7;border:1px solid rgba(151,116,54,.55)}
.opening-card-inner:before,.opening-card-inner:after{content:"✦";position:absolute;color:#b28c4e;font-size:17px}
.opening-card-inner:before{top:9px;left:12px}.opening-card-inner:after{right:12px;bottom:8px}
.opening-kicker{color:#9b7a43;font-family:'Cormorant Garamond',serif;font-size:17px;font-style:italic;letter-spacing:2.4px}
.opening-heading{margin:5px 0 15px;color:#244438;font-size:15px;font-weight:600}
.opening-photo{width:100%;display:flex;align-items:center;justify-content:center;padding:4px;background:#f5efe2;border:5px solid #c4a15c;outline:1px solid #e4d3a9;box-shadow:0 8px 22px rgba(54,42,21,.15)}
.opening-photo img{display:block;width:100%;height:auto;max-width:100%;max-height:38svh;object-fit:contain;object-position:center;background:#f5efe2}
.opening-names-km{margin:17px 0 2px;color:#25483a;font-size:13px;font-weight:700;line-height:1.8}
.opening-names{margin:0;color:#76572e;font-family:'Cormorant Garamond',serif;font-size:clamp(23px,6vw,30px);line-height:1.15;overflow-wrap:anywhere}
.opening-rule{display:flex;align-items:center;gap:10px;margin:13px auto;color:#b18a48;font-size:13px}
.opening-rule:before,.opening-rule:after{content:"";height:1px;flex:1;background:#d8c394}
.opening-date{color:#68766c;font-family:'Cormorant Garamond',serif;font-size:16px;font-style:italic}
.opening-recipient{margin:15px 0 16px;padding:12px 10px;background:#f7f5ed;border:1px solid #e4d7b8;border-radius:3px}
.opening-recipient-label{color:#9b7a43;font-size:9px;letter-spacing:2px;text-transform:uppercase}
.opening-recipient-name{margin-top:5px;color:#1c4938;font-size:clamp(16px,4.5vw,20px);font-weight:700;line-height:1.65;overflow-wrap:anywhere}
.opening-recipient-note{color:#8a8579;font-size:9px;letter-spacing:1.4px}
.opening-button{width:100%;min-height:48px;border:1px solid #d4b46e;border-radius:3px;background:linear-gradient(105deg,#173f30,#9c793d,#173f30);color:#fffdf5;font-family:'Noto Sans Khmer',sans-serif;font-size:12px;font-weight:700;letter-spacing:.2px;cursor:pointer;box-shadow:0 8px 18px rgba(28,66,49,.2);transition:transform .2s ease,filter .2s ease}
.opening-button:active{transform:scale(.98);filter:brightness(1.12)}
.opening-hint{margin:10px 0 0;color:#9a907d;font-size:9px;letter-spacing:1.4px}
.opening-cover.is-opening .opening-card{transform:translateY(-18px) scale(1.04);opacity:0}
.opening-cover.is-opening{opacity:0;visibility:hidden;pointer-events:none}

/* Wedding programme */
.programme-section{max-width:760px;margin:42px auto 0;padding:36px 0 4px;border-top:1px solid var(--line)}
.programme-eyebrow{color:#a4874e;font-size:10px;letter-spacing:3px;text-transform:uppercase;margin-bottom:7px}
.programme-title{margin:0;color:var(--forest);font-family:'Cormorant Garamond',serif;font-size:clamp(30px,5vw,42px);font-weight:500}
.programme-intro{margin:8px auto 25px;color:var(--muted);font-size:12px;line-height:1.9}
.event-list{position:relative;display:grid;gap:13px;text-align:left}
.event-list:before{content:"";position:absolute;left:43px;top:20px;bottom:20px;width:1px;background:linear-gradient(#d7bd80,#e9e0cf);pointer-events:none}
.event{position:relative;display:grid;grid-template-columns:86px minmax(0,1fr);gap:16px;align-items:stretch;padding:13px;background:linear-gradient(135deg,#fffefa,#f8f6ef);border:1px solid #e9e0cf;border-radius:10px;box-shadow:0 6px 18px rgba(44,63,51,.045)}
.event-time{position:relative;z-index:1;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:76px;padding:8px 5px;background:var(--forest);border:3px solid #e9d7ad;border-radius:8px;color:#fff9e9;font-family:'Cormorant Garamond',serif;font-size:17px;line-height:1.25;text-align:center}
.event-time small{display:block;margin-top:4px;color:#ead6a7;font-family:'Noto Sans Khmer',sans-serif;font-size:8px;letter-spacing:1px}
.event-content{align-self:center;min-width:0;padding:4px 3px}
.event-title{color:var(--forest);font-size:14px;font-weight:700;line-height:1.8;overflow-wrap:anywhere}
.event-title .english{color:#9a783f;font-size:16px;font-weight:500}
.event-detail{margin-top:5px;color:var(--muted);font-size:11px;line-height:1.85;overflow-wrap:anywhere}
.event-description{margin-top:7px;color:#65736a;font-size:11px;line-height:1.9;overflow-wrap:anywhere}

/* Gallery */
.gallery-section{max-width:100%;margin:42px auto 0;padding:38px 0 8px;border-top:1px solid var(--line)}
.gallery-eyebrow{color:#a4874e;font-size:10px;letter-spacing:3px;text-transform:uppercase;margin-bottom:8px}
.gallery-heading{margin:0;color:var(--forest);font-family:'Cormorant Garamond',serif;font-size:clamp(30px,5vw,42px);font-weight:500}
.gallery-subtitle{margin:8px auto 24px;color:var(--muted);font-size:12px;line-height:1.9}
.gallery-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;align-items:start}
.gallery-card{margin:0;padding:7px;background:#fff;border:1px solid #e5d8b8;border-radius:8px;box-shadow:0 8px 24px rgba(53,65,52,.07);overflow:hidden}
.gallery-card img{display:block;width:100%;height:auto;max-height:520px;object-fit:contain;background:#f3f0e8;border-radius:4px}
.gallery-caption{padding:8px 5px 3px;color:#66766c;font-size:11px;line-height:1.6;text-align:left}
.gallery-empty{grid-column:1/-1;padding:28px 16px;border:1px dashed #d7c69f;border-radius:8px;color:var(--muted);font-size:12px;line-height:2}

/* Wedding gift */
.gift-section{margin:42px auto 0;padding:clamp(28px,6vw,58px) clamp(16px,4vw,34px);text-align:center;background:linear-gradient(180deg,#fffdf7,#f7f1e4);border-top:1px solid var(--line)}
.gift-intro{max-width:560px;margin:0 auto 20px;color:#7b725f;font-size:13px;line-height:1.9}
.gift-qr-frame{max-width:760px;margin:0 auto;padding:clamp(7px,1.5vw,14px);background:#fff;border:1px solid #d7c18e;border-radius:14px;box-shadow:0 14px 38px rgba(75,57,26,.10)}
.gift-qr-image{display:block;width:100%;height:auto;object-fit:contain;border-radius:8px}
.gift-caption{margin:14px auto 0;color:#315342;font-size:12px;line-height:1.8}

@media(max-width:700px){
 .cinematic-hero{padding:76px 12px 48px}
 .hero-nav{padding:13px 14px;align-items:flex-start}
 .hero-brand{font-size:16px;max-width:48%;line-height:1.2}
 .hero-links{gap:7px 11px;max-width:52%}
 .hero-links a{font-size:8px;letter-spacing:.5px}
 .hero-frame{width:min(88vw,430px);height:min(78svh,760px);height:min(78dvh,760px);min-height:0;aspect-ratio:3/5}
 .hero-copy{padding:24px 15px}.hero-names{font-size:clamp(34px,9vw,52px)}.hero-date{font-size:18px}
 .gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
 .gallery-card{padding:5px;border-radius:7px}.gallery-caption{font-size:10px}
 .event-list:before{left:35px}.event{grid-template-columns:70px minmax(0,1fr);gap:11px;padding:9px;border-radius:8px}
 .event-time{min-height:68px;font-size:15px}.event-title{font-size:12px}.event-title .english{font-size:14px}
 .event-detail,.event-description{font-size:10px}
}
@media(max-width:420px){
 .opening-cover{padding:14px 12px}.opening-card{width:min(100%,360px);max-height:calc(100dvh - 28px);padding:7px}
 .opening-card-inner{padding:19px 14px 17px}.opening-photo img{max-height:34svh}
 .opening-recipient{margin:12px 0}.opening-button{min-height:46px;font-size:11px}
 .hero-nav{display:block;text-align:center;padding-top:12px}
 .hero-brand{display:block;max-width:100%;font-size:17px;margin-bottom:8px}
 .hero-links{max-width:100%;justify-content:center;gap:6px 13px}.hero-links a{font-size:8px}
 .hero-frame{width:min(92vw,390px);height:76svh;height:76dvh;max-height:700px}
 .hero-names{font-size:clamp(31px,8.8vw,43px)}.hero-cta{padding:10px 17px;font-size:9px}
 .gift-section{padding:28px 12px}.gift-qr-frame{border-radius:10px}.gift-intro{font-size:12px}
}
@media(max-width:360px){
 .gallery-grid{grid-template-columns:1fr}.gallery-card img{max-height:none}
 .hero-frame{width:94vw;height:72svh;height:72dvh}.hero-copy{padding:18px 12px}
 .hero-names{font-size:30px}.hero-links a{font-size:7px}
}
@media(max-height:650px) and (max-width:700px){
 .cinematic-hero{min-height:650px}.hero-frame{height:520px}
 .opening-card{max-height:calc(100dvh - 18px)}
 .opening-card-inner{padding-top:13px;padding-bottom:12px}
 .opening-heading{margin-bottom:9px}.opening-photo img{max-height:24svh}
 .opening-names-km{margin-top:10px}.opening-recipient{margin:9px 0;padding:8px}
}
@media(prefers-reduced-motion:reduce){
 html{scroll-behavior:auto}.opening-cover,.opening-card{transition:none}
}
@media print{
 body{padding:0;background:#fff}.page{width:100%;margin:0;padding:0;border:0;box-shadow:none}
 .paper{border:0}.actions,.hero-nav,.hero-scroll,.opening-cover{display:none}
 .guest-panel,.family-card,.event,.qr-panel{break-inside:avoid}
}

    
/* Wedding music control */
.music-toggle{
    position:fixed;right:22px;bottom:22px;z-index:10001;
    display:inline-flex;align-items:center;justify-content:center;gap:10px;
    min-width:54px;min-height:54px;padding:0 17px;
    border:1px solid rgba(229,209,166,.9);border-radius:999px;
    color:#fffdf6;background:linear-gradient(135deg,#1e4d3e,#0d261e);
    box-shadow:0 10px 30px rgba(13,38,30,.28);
    font:500 12px 'Noto Sans Khmer',sans-serif;cursor:pointer;
}
.music-toggle .music-icon{width:20px;height:20px;display:grid;place-items:center;font-size:17px}
.music-toggle.is-playing .music-icon{animation:musicPulse 1.5s ease-in-out infinite}
@keyframes musicPulse{0%,100%{transform:scale(1)}50%{transform:scale(1.18)}}
@media(max-width:700px){.music-toggle{right:14px;bottom:14px;min-height:48px;min-width:48px;padding:0 14px;font-size:11px}}
@media(prefers-reduced-motion:reduce){.music-toggle,.music-toggle .music-icon{animation:none;transition:none}}

</style>
</head>
<body>

<audio id="weddingMusic" preload="none" loop>
    <source src="{{ asset('audio/wedding-song.mp3') }}" type="audio/mpeg">
</audio>

<button type="button" class="music-toggle" id="musicToggle"
        aria-label="Play wedding music" aria-pressed="false" title="Play / Pause music">
    <span class="music-icon" id="musicIcon" aria-hidden="true">♫</span>
    <span id="musicLabel">បើកតន្ត្រី</span>
</button>

@php
    $heroImage = isset($coverPhoto) && $coverPhoto ? \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) : (isset($couplePhotos) && $couplePhotos->isNotEmpty() ? \Illuminate\Support\Facades\Storage::url($couplePhotos->first()->file_path) : null);
    $heroImageStyle = $heroImage ? "url('" . $heroImage . "')" : "linear-gradient(135deg,#294b3d,#a58b5c)";
@endphp
<div class="opening-cover" id="openingCover" style="--opening-bg: {{ $heroImageStyle }}">
    <div class="opening-card">
        <div class="opening-card-inner">
            <div class="opening-kicker">Wedding Invitation</div>
            <h2 class="opening-heading">សិរីមង្គលអាពាហ៍ពិពាហ៍</h2>
            <div class="opening-photo">
                @if($heroImage)
                    <img src="{{ $heroImage }}" alt="Wedding couple">
                @else
                    <div style="height:100%;display:grid;place-items:center;color:#315442;font-family:'Cormorant Garamond',serif;font-size:24px">Our Wedding</div>
                @endif
            </div>
            <div class="opening-names-km">កូនប្រុស <span style="color:#b58a43">&amp;</span> កូនស្រី</div>
            <p class="opening-names">{{ $settings->get('groom_name_en', 'Groom') }} <span style="color:#b58a43">&amp;</span> {{ $settings->get('bride_name_en', 'Bride') }}</p>
            <div class="opening-rule">✦</div>
            @if($settings->get('wedding_date'))
                @php($openingDate = \Illuminate\Support\Carbon::parse($settings->get('wedding_date')))
                <div class="opening-date">{{ $openingDate->format('l, d F Y') }}</div>
            @endif
            <div class="opening-recipient">
                <div class="opening-recipient-label">Respectfully invited</div>
                <div class="opening-recipient-name">{{ $guest->full_name }}</div>
                <div class="opening-recipient-note">{{ $guest->guest_count }} GUEST(S)</div>
            </div>
            <button type="button" class="opening-button" id="openInvitationButton">
                ✦ &nbsp; បើកធៀបអាពាហ៍ពិពាហ៍ · OPEN INVITATION &nbsp; ✦
            </button>
            <p class="opening-hint">PLEASE TAP TO OPEN YOUR INVITATION</p>
        </div>
    </div>
</div>
<header class="hero-nav">
    <div class="hero-brand">{{ $settings->get('groom_name_en', 'Groom') }} &amp; {{ $settings->get('bride_name_en', 'Bride') }}</div>
    <nav class="hero-links" aria-label="Invitation navigation">
        <a href="#invitation-content">Home</a><a href="#family">Couple</a><a href="#programme">Events</a><a href="#venue">Location</a>
    </nav>
</header>
<section class="cinematic-hero" style="--hero-image: {{ $heroImageStyle }}">
    <div class="hero-frame">
        @if($heroImage)
            <img class="hero-frame-photo" src="{{ $heroImage }}" alt="Wedding couple portrait">
        @endif
        <div class="hero-frame-border"></div>
        <div class="hero-copy">
            <div class="hero-eyebrow">A celebration of love</div>
            <h1 class="hero-names">{{ $settings->get('groom_name_en', 'Groom') }} <span class="hero-amp">&amp;</span> {{ $settings->get('bride_name_en', 'Bride') }}</h1>
            <p class="hero-subtitle">You are joyfully invited to celebrate with us</p>
            @if($settings->get('wedding_date'))
                @php($heroDate = \Illuminate\Support\Carbon::parse($settings->get('wedding_date')))
                <div class="hero-date">{{ $heroDate->format('d · m · Y') }}</div>
            @endif
            <a class="hero-cta" href="#invitation-content">Discover our story&nbsp; ↗</a>
        </div>
    </div>
    <div class="hero-scroll">Scroll to explore &nbsp; ↓</div>
</section>
<div class="page" id="invitation-content">
    <main class="paper">
        <div class="topline">Wedding Invitation</div>
        <div class="seal">{{ strtoupper(substr($settings->get('groom_name_en', 'G'), 0, 1)) }} <span style="font-style:italic;color:#b58a43">&</span> {{ strtoupper(substr($settings->get('bride_name_en', 'B'), 0, 1)) }}</div>
        <p class="intro">{{ $settings->get('welcome_message_km', 'ដោយក្តីសោមនស្សរីករាយ យើងខ្ញុំសូមគោរពអញ្ជើញលោកអ្នកចូលរួមក្នុងពិធីមង្គលការរបស់យើងខ្ញុំ។') }}</p>

        <div class="subline">THE WEDDING OF</div>
        <div class="names">
            <div class="name">{{ $settings->get('groom_name_en', 'Groom') }}</div>
            <div class="amp">&</div>
            <div class="name">{{ $settings->get('bride_name_en', 'Bride') }}</div>
        </div>
        <div class="subline">សូមគោរពអញ្ជើញចូលរួមជាភ្ញៀវកិត្តិយស</div>

        <div class="guest-panel">
            <div class="guest-label">A Special Invitation For</div>
            <div class="guest-name">{{ $guest->full_name }}</div>
            <div class="guest-count">{{ $guest->guest_count }} Guest(s) · សូមអញ្ជើញចូលរួម</div>
        </div>

        @if($settings->get('wedding_date'))
            @php($weddingDate = \Illuminate\Support\Carbon::parse($settings->get('wedding_date')))
            <div class="date-panel">
                <div class="date-part"><div class="date-day">{{ $weddingDate->format('d') }}</div><div class="date-meta">{{ strtoupper($weddingDate->format('M')) }}</div></div>
                <div class="date-divider"></div>
                <div class="date-part"><div class="date-day">{{ $weddingDate->format('Y') }}</div><div class="date-meta">{{ $weddingDate->format('l') }}</div></div>
            </div>
        @endif

        @if($settings->get('groom_father_name') || $settings->get('groom_mother_name') || $settings->get('bride_father_name') || $settings->get('bride_mother_name'))
            <section class="section" id="family">
                <h2 class="section-heading">Together with our families <span class="section-km">ដោយមានការចូលរួមពីក្រុមគ្រួសារទាំងសងខាង</span></h2>
                <div class="family-grid">
                    @if($settings->get('groom_father_name') || $settings->get('groom_mother_name'))
                        <div class="family-card"><h3>Groom's Family</h3>
                            @if($settings->get('groom_father_name'))<p>{{ $settings->get('groom_father_name') }}</p>@endif
                            @if($settings->get('groom_mother_name'))<p>{{ $settings->get('groom_mother_name') }}</p>@endif
                        </div>
                    @endif
                    @if($settings->get('bride_father_name') || $settings->get('bride_mother_name'))
                        <div class="family-card"><h3>Bride's Family</h3>
                            @if($settings->get('bride_father_name'))<p>{{ $settings->get('bride_father_name') }}</p>@endif
                            @if($settings->get('bride_mother_name'))<p>{{ $settings->get('bride_mother_name') }}</p>@endif
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if($settings->get('wedding_venue'))
            <section class="section" id="venue">
                <h2 class="section-heading">Wedding Venue <span class="section-km">ទីតាំងប្រារព្ធពិធីមង្គលការ</span></h2>
                <div class="venue-name">{{ $settings->get('wedding_venue') }}</div>
                @if($settings->get('google_maps_url'))<a class="venue-link" href="{{ $settings->get('google_maps_url') }}" target="_blank" rel="noopener">⌖ &nbsp; View Location on Google Maps</a>@endif
            </section>
        @endif

        <section class="gallery-section" id="gallery">
            <div class="gallery-eyebrow">Our Memories</div>
            <h2 class="gallery-heading">Couple Gallery</h2>
            <p class="gallery-subtitle">រូបភាពអនុស្សាវរីយ៍ដ៏ស្រស់ស្អាតរបស់យើងខ្ញុំ</p>
            <div class="gallery-grid">
                @forelse((($featuredPhotos ?? collect())->isNotEmpty() ? $featuredPhotos : ($couplePhotos ?? collect()))->take(12) as $photo)
                    <figure class="gallery-card">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($photo->file_path) }}"
                             alt="{{ $photo->caption ?: 'Couple wedding photo' }}"
                             loading="lazy">
                        @if($photo->caption)
                            <figcaption class="gallery-caption">{{ $photo->caption }}</figcaption>
                        @endif
                    </figure>
                @empty
                    <div class="gallery-empty">
                        រូបភាពនឹងបង្ហាញនៅទីនេះ បន្ទាប់ពី Admin Upload និង Approve។<br>
                        Couple photos will appear here after they are uploaded and approved.
                    </div>
                @endforelse
            </div>
        </section>

        @if(isset($events) && $events->isNotEmpty())
            <section class="programme-section" id="programme">
                <div class="programme-eyebrow">The Celebration</div>
                <h2 class="programme-title">Wedding Programme</h2>
                <p class="programme-intro">កម្មវិធីពិធីមង្គលការ និងពេលវេលានៃថ្ងៃដ៏ពិសេសរបស់យើងខ្ញុំ</p>
                <div class="event-list">
                    @foreach($events as $event)
                        <article class="event">
                            <div class="event-time">
                                {{ $event->starts_at ? $event->starts_at->format('h:i') : '—' }}
                                @if($event->starts_at)
                                    <small>{{ $event->starts_at->format('A') }}</small>
                                @else
                                    <small>TIME</small>
                                @endif
                            </div>
                            <div class="event-content">
                                <div class="event-title">
                                    {{ $event->title_km }}
                                    @if($event->title_en)
                                        <span class="english"> · {{ $event->title_en }}</span>
                                    @endif
                                </div>
                                @if($event->starts_at)
                                    <div class="event-detail">
                                        {{ $event->starts_at->format('l, d F Y') }}
                                        @if($event->ends_at)
                                            · Until {{ $event->ends_at->format('h:i A') }}
                                        @endif
                                    </div>
                                @endif
                                @if($event->location)
                                    <div class="event-detail">⌖ &nbsp;{{ $event->location }}</div>
                                @endif
                                @if($event->description_km)
                                    <div class="event-description">{{ $event->description_km }}</div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif


        <section class="gift-section" id="wedding-gift">
            <h2 class="section-heading">Wedding Gift <span class="section-km">ចំណងដៃអាពាហ៍ពិពាហ៍</span></h2>
            <p class="gift-intro">
                Your presence is the greatest gift to us. If you wish to send a wedding gift,
                you may scan either ABA KHQR below. Thank you for your love and blessings.
                <br>ការចូលរួមរបស់លោកអ្នក គឺជាកិត្តិយសដ៏ធំធេងសម្រាប់យើងខ្ញុំ។
            </p>
            <div class="gift-qr-frame">
                <img class="gift-qr-image"
                     src="{{ asset('images/aba-wedding-qr.webp') }}"
                     alt="ABA KHQR for wedding gifts"
                     loading="lazy">
            </div>
            <p class="gift-caption">ABA KHQR · Scan to Pay · PECH LUN & SOK THYDA CHOUB</p>
        </section>

        <footer class="footer">
            With Love & Best Wishes
            <div class="footer-heart">✦</div>
            <span class="english">{{ $settings->get('groom_name_en', 'Groom') }} & {{ $settings->get('bride_name_en', 'Bride') }}</span>
        </footer>
        @if($settings->get('contact_phone') || $settings->get('contact_phone_2'))
            <div class="contact-details"><strong>Contact Information</strong><br>
                @if($settings->get('contact_phone'))<a href="tel:{{ $settings->get('contact_phone') }}">{{ $settings->get('contact_phone') }}</a>@endif
                @if($settings->get('contact_phone_2'))<a href="tel:{{ $settings->get('contact_phone_2') }}">{{ $settings->get('contact_phone_2') }}</a>@endif
            </div>
        @endif
    </main>
</div>



<script>
(function () {
    const cover = document.getElementById('openingCover');
    const openButton = document.getElementById('openInvitationButton');
    const weddingMusic = document.getElementById('weddingMusic');
    const musicToggle = document.getElementById('musicToggle');
    const musicIcon = document.getElementById('musicIcon');
    const musicLabel = document.getElementById('musicLabel');

    function updateMusicButton(isPlaying) {
        if (!musicToggle) return;
        musicToggle.classList.toggle('is-playing', isPlaying);
        musicToggle.setAttribute('aria-pressed', isPlaying ? 'true' : 'false');
        musicToggle.setAttribute('aria-label', isPlaying ? 'Pause wedding music' : 'Play wedding music');
        if (musicIcon) musicIcon.textContent = isPlaying ? 'Ⅱ' : '♫';
        if (musicLabel) musicLabel.textContent = isPlaying ? 'បិទតន្ត្រី' : 'បើកតន្ត្រី';
    }

    async function playWeddingMusic() {
        if (!weddingMusic) return;
        try {
            await weddingMusic.play();
            updateMusicButton(true);
        } catch (error) {
            updateMusicButton(false);
            console.warn('Wedding music could not be played. Check public/audio/wedding-song.mp3.', error);
        }
    }

    function pauseWeddingMusic() {
        if (!weddingMusic) return;
        weddingMusic.pause();
        updateMusicButton(false);
    }

    if (musicToggle && weddingMusic) {
        musicToggle.addEventListener('click', function () {
            if (weddingMusic.paused) playWeddingMusic();
            else pauseWeddingMusic();
        });
        weddingMusic.addEventListener('ended', function () { updateMusicButton(false); });
        weddingMusic.addEventListener('pause', function () { updateMusicButton(false); });
        weddingMusic.addEventListener('play', function () { updateMusicButton(true); });
    }

    if (cover && openButton) {
        document.body.classList.add('invitation-locked');
        openButton.addEventListener('click', function () {
            // Audio play is requested directly from the user's tap.
            playWeddingMusic();
            cover.classList.add('is-opening');
            document.body.classList.remove('invitation-locked');
            window.setTimeout(function () {
                cover.remove();
                window.scrollTo({ top: 0, behavior: 'instant' });
            }, 760);
        });
    }
})();
</script>

</body>
</html>
