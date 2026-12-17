<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f4ed">

    <title>
        {{ $settings->get('groom_name_en', 'Groom') }}
        & {{ $settings->get('bride_name_en', 'Bride') }} | Wedding Invitation
    </title>

    <meta name="description" content="You are warmly invited to celebrate our wedding.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Noto+Sans+Khmer:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

:root {
    --ivory: #f5f8f5;
    --cream: #fffefa;
    --gold: #c89d4c;
    --gold-light: #e5d1a6;
    --emerald: #1e4d3e;
    --emerald-deep: #0d261e;
    --brown: #263b32;
    --muted: #718078;
    --line: rgba(200,157,76,.30);
    --shadow: 0 16px 42px rgba(20,55,40,.08);
}
* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
    margin: 0;
    color: var(--brown);
    background: var(--ivory);
    background-image:
        radial-gradient(circle at 12% 8%, rgba(200,157,76,.08), transparent 34%),
        radial-gradient(circle at 90% 42%, rgba(30,77,62,.05), transparent 38%);
    font-family: 'Noto Sans Khmer', sans-serif;
    font-weight: 400;
    line-height: 1.85;
}
body.invitation-locked { overflow: hidden; }
a { color: inherit; text-decoration: none; }
button, input, select { font: inherit; }
.english { font-family: 'Cormorant Garamond', Georgia, serif; }

/* Navigation */
.topbar {
    position: absolute; inset: 0 0 auto; z-index: 5;
    display: flex; justify-content: center; padding: 22px 20px;
    color: #fffdf6;
    background: linear-gradient(180deg, rgba(8,28,21,.56), transparent);
}
.topbar-inner {
    width: min(1100px, 100%); display: flex; align-items: center;
    justify-content: space-between; gap: 20px;
}
.brand {
    color: #f5e8c9; font: 600 24px 'Cormorant Garamond', serif;
    letter-spacing: 2px;
}
.nav { display: flex; gap: clamp(10px,2vw,25px); font-size: 11px; }
.nav a { color: #fffdf6; letter-spacing: 1.2px; transition: color .2s; }
.nav a:hover { color: #e5c987; }

/* Home hero */
.hero {
    position: relative; isolation: isolate; overflow: hidden;
    display: flex; align-items: center; justify-content: center;
    min-height: 680px; height: min(92svh,940px); max-height: 940px;
    text-align: center; color: #fffdf6;
    background-color: var(--emerald-deep);
    background-image:
        linear-gradient(180deg, rgba(8,31,23,.30), rgba(8,31,23,.58) 48%, rgba(8,31,23,.82)),
        var(--hero-photo, linear-gradient(135deg,#52685b,#263b35));
    background-size: contain;
    background-position: center center;
    background-repeat: no-repeat;
    border-bottom: 4px solid var(--gold);
}
.hero::before {
    content: "";
    position: absolute;
    inset: 18px;
    z-index: 1;
    border: 1px solid rgba(229,209,166,.72);
    pointer-events: none;
}
.hero::after {
    content: ""; position: absolute; inset: 18px; z-index: 1;
    border: 1px solid rgba(229,209,166,.72); pointer-events: none;
}
.hero-content {
    position: relative; z-index: 2; width: min(100%,1000px);
    padding: 100px 28px 65px; text-shadow: 0 5px 30px rgba(0,0,0,.35);
}
.eyebrow {
    color: #e6d2a6; font-size: 11px; letter-spacing: 3px;
    line-height: 2; text-transform: uppercase;
}
.hero h1 {
    max-width: 950px; margin: 28px auto 22px;
    color: #fffdf6; font: 400 clamp(46px,8vw,92px)/1.08 'Cormorant Garamond',serif;
    text-wrap: balance;
}
.hero .ampersand { color: #e6c98b; font-size: .72em; font-style: italic; }
.hero .date {
    display: inline-block; margin-top: 28px; padding: 9px 22px;
    border: 1px solid rgba(229,209,166,.8); border-radius: 999px;
    color: #fff8e9; background: rgba(255,255,255,.09);
    box-shadow: 0 8px 28px rgba(0,0,0,.12);
}
.outline-button {
    display: inline-flex; align-items: center; justify-content: center;
    min-height: 48px; gap: 10px; margin-top: 38px; padding: 13px 28px;
    border: 1px solid #e5d1a6; border-radius: 999px;
    color: #fffdf7; background: rgba(30,77,62,.45);
    font-size: 11px; letter-spacing: 1.5px; transition: .25s;
}
.outline-button:hover { background: #e5d1a6; color: #17372b; transform: translateY(-2px); }

/* Shared sections */
.section { padding: clamp(65px,8vw,105px) 22px; }
.container { width: min(1240px,100%); margin: auto; }
.section-heading { margin-bottom: 42px; text-align: center; }
.section-heading .overline, .overline {
    color: #a9823c; font-size: 10px; letter-spacing: 3px; text-transform: uppercase;
}
.section-heading h2 {
    margin: 15px 0; color: var(--emerald);
    font: 400 clamp(36px,5vw,54px)/1.2 'Cormorant Garamond',serif;
}
.section-heading h2::after {
    content: ""; display: block; width: 48px; height: 1px;
    margin: 18px auto 0; background: var(--gold);
}
.section-heading p { color: var(--muted); font-size: 13px; line-height: 2; }

/* Formal bilingual invitation */
.intro { background: rgba(255,254,250,.96); text-align: center; }
.invitation-paper {
    position: relative; max-width: 900px; margin: 0 auto; padding: clamp(28px,6vw,64px);
    background: #fffefa; border: 1px solid var(--gold-light);
    outline: 1px solid rgba(200,157,76,.22); outline-offset: 7px;
    box-shadow: var(--shadow);
}
.invitation-heading h2 {
    margin: 8px 0; color: var(--emerald);
    font-size: clamp(23px,4vw,34px); font-weight: 700; line-height: 1.8;
}
.invitation-ornament { color: var(--gold); font-size: 24px; }
.invitation-line, .english-divider {
    width: 70px; height: 1px; margin: 18px auto 28px; background: var(--gold);
}
.invitation-khmer { max-width: 740px; margin: 0 auto 30px; }
.invitation-khmer p, .invitation-meal {
    color: #35483d; font-size: 15px; line-height: 2.25;
}
.invitation-couple {
    display: grid; grid-template-columns: 1fr 1fr; gap: 24px;
    margin: 32px auto; padding: 22px 0;
    border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
}
.invitation-family { color: #303c34; font: 600 16px/1.9 'Cormorant Garamond',serif; }
.invitation-family p { margin: 3px 0; }
.family-label { margin-bottom: 9px; color: #a9823c; font-size: 11px; letter-spacing: 2px; }
.invitation-children {
    display: flex; align-items: center; justify-content: center;
    gap: 22px; margin: 36px auto;
}
.child-name { flex: 1; min-width: 0; }
.child-name span { color: #9c8050; font-size: 14px; }
.child-name h3 {
    margin: 9px 0; color: var(--emerald);
    font-size: clamp(22px,4vw,34px); font-weight: 700; line-height: 1.8;
}
.english-name { color: #7d7568; font-size: 21px; font-style: italic; }
.couple-symbol { color: #bd9147; font: italic 45px 'Cormorant Garamond',serif; }
.invitation-meal { max-width: 740px; margin: 30px auto 18px; }
.invitation-address { font-weight: 600; }
.invitation-thanks { margin: 22px auto 38px; color: #a9823c; font-size: 16px; font-weight: 600; }
.invitation-english { padding-top: 22px; border-top: 1px solid var(--line); color: #37342f; font-family: 'Cormorant Garamond',serif; }
.invitation-english .english-divider { margin: 0 auto 16px; }
.english-title { margin-bottom: 16px; color: var(--emerald); font-size: 30px; font-style: italic; }
.english-parent { margin: 10px auto; font-size: 15px; line-height: 1.8; }
.english-request { margin: 24px auto; font-size: 14px; font-weight: 600; line-height: 2; }
.english-couple { margin: 24px 0; color: var(--emerald); font-size: clamp(29px,5vw,44px); font-style: italic; font-weight: 500; }
.english-couple span { color: var(--gold); }
.english-location { font-size: 13px; font-weight: 600; line-height: 2; }
.english-thanks { margin-top: 14px; color: #9c8050; font-size: 13px; font-style: italic; }

/* Countdown */
.countdown { color: white; text-align: center; background: linear-gradient(135deg,#123529,#1e4d3e); }
.countdown .section-heading h2, .countdown .section-heading p { color: #fff8e9; }
.countdown-grid { display: flex; justify-content: center; gap: 18px; flex-wrap: wrap; }
.count-item {
    min-width: 105px; padding: 16px 20px; border: 1px solid rgba(229,209,166,.38);
    border-radius: 16px; background: rgba(255,255,255,.07);
}
.count-item strong { display: block; color: #e5c987; font: 400 clamp(42px,6vw,58px) 'Cormorant Garamond',serif; }
.count-item span { color: #f3e8d1; font-size: 11px; letter-spacing: 2px; }

/* Gallery */
.gallery-grid { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 18px; align-items: start; }
.gallery-item {
    overflow: hidden; padding: 8px; background: #fffefa;
    border: 1px solid var(--line); border-radius: 13px; box-shadow: var(--shadow);
    transition: transform .3s,box-shadow .3s;
}
.gallery-item img { display: block; width: 100%; height: auto; object-fit: contain; background: #eee5d8; transition: transform .4s; }
.gallery-item:hover { transform: translateY(-4px); box-shadow: 0 18px 42px rgba(20,55,40,.12); }
.gallery-item:hover img { transform: none; }
.empty-gallery { grid-column: 1/-1; padding: 45px 20px; border: 1px dashed var(--gold-light); color: var(--muted); text-align: center; line-height: 2; }

/* Events */
.events { background: rgba(255,254,250,.94); }
.event-list { max-width: 850px; margin: auto; }
.event-card {
    display: grid; grid-template-columns: 145px minmax(0,1fr); gap: 25px; align-items: center;
    margin-bottom: 16px; padding: 23px 26px; background: #fffefa;
    border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 8px 25px rgba(81,68,56,.04);
    transition: transform .25s,box-shadow .25s;
}
.event-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
.event-time { padding: 12px; color: #a9823c; background: #f5eee3; border: 1px solid #e9dcc8; text-align: center; font: 24px 'Cormorant Garamond',serif; }
.event-card h3 { margin: 0 0 8px; color: var(--emerald); font-size: 16px; line-height: 1.8; }
.event-card p { margin: 4px 0; color: var(--muted); font-size: 12px; line-height: 2; }
.event-card .english { color: #a9823c; }

/* Venue, illustrated map and contacts */
.venue { background: #edf3ef; text-align: center; }
.venue-box {
    max-width: 820px; margin: auto; padding: clamp(25px,4vw,48px);
    background: #fffefa; border: 1px solid var(--gold-light);
    border-radius: 22px; box-shadow: var(--shadow);
}
.venue-khmer-title { margin: 14px auto; color: var(--emerald); font-size: clamp(23px,4vw,34px); line-height: 1.8; font-weight: 700; }
.venue-invitation-text { max-width: 650px; margin: 12px auto 26px; color: var(--muted); font-size: 14px; line-height: 2.1; }
.venue-map-frame { max-width: 650px; margin: 24px auto; padding: 10px; background: #fff; border: 1px solid var(--gold-light); border-radius: 18px; box-shadow: 0 12px 34px rgba(30,77,62,.08); }
.venue-map-image { display: block; width: 100%; height: auto; border-radius: 11px; }
.venue-map-frame figcaption { padding: 12px 8px 4px; color: var(--muted); font-size: 11px; line-height: 1.9; }
.venue-address-card, .venue-date-card {
    max-width: 650px; margin: 18px auto; padding: 22px 20px;
    background: #f5f1e7; border: 1px solid var(--gold-light); border-radius: 16px;
}
.venue-info-label { display: block; margin-bottom: 10px; color: var(--gold); font-size: 13px; font-weight: 700; }
.venue-address-km { margin: 0 0 8px; color: var(--emerald); font-weight: 600; line-height: 2; }
.venue-address-en { margin: 0; color: var(--muted); font: 19px/1.6 'Cormorant Garamond',serif; }
.venue-date-card p, .venue-date-card strong { display: block; margin: 5px 0; color: var(--emerald); line-height: 2; }
.gold-button {
    display: inline-flex; align-items: center; justify-content: center; gap: 9px;
    margin-top: 14px; padding: 13px 25px; color: #fffdf6;
    background: linear-gradient(135deg,#1e4d3e,#123529);
    border: 1px solid #d8bd82; border-radius: 999px;
    font-size: 12px; letter-spacing: 1px; transition: .2s; cursor: pointer;
}
.gold-button:hover { transform: translateY(-2px); box-shadow: 0 9px 22px rgba(30,77,62,.2); }
.venue-map-button { margin: 14px auto 25px; font-size: 13px; letter-spacing: 0; }
.venue-contact-block { max-width: 650px; margin: 18px auto 0; padding-top: 26px; border-top: 1px solid var(--line); }
.venue-contact-block h3 { margin: 8px 0; color: var(--emerald); font-size: 21px; }
.venue-contact-block > p { color: var(--muted); font-size: 12px; line-height: 1.9; }
.venue-telegram-links { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 14px; margin-top: 20px; }
.venue-telegram-link {
    display: flex; align-items: center; justify-content: center; gap: 13px;
    min-width: 0; padding: 16px 12px; color: var(--emerald); background: #fffefa;
    border: 1px solid var(--gold-light); border-radius: 14px; text-align: left; transition: .2s;
}
.venue-telegram-link:hover { transform: translateY(-3px); background: #f7faf6; box-shadow: var(--shadow); }
.telegram-symbol { display: grid; place-items: center; flex: 0 0 42px; width: 42px; height: 42px; color: white; background: #269bd8; border-radius: 50%; font-size: 20px; }
.telegram-link-copy { display: flex; flex-direction: column; min-width: 0; line-height: 1.7; }
.telegram-link-copy small { color: var(--muted); font-size: 10px; }
.telegram-link-copy strong { font-size: 14px; overflow-wrap: anywhere; }

/* RSVP form */
.rsvp { text-align: center; background: #fffefa; }
.rsvp > .container > p, .rsvp p { color: var(--muted); font-size: 13px; line-height: 2; }
.rsvp-form {
    max-width: 680px; margin: 35px auto 0; padding: clamp(22px,4vw,42px);
    background: #f8faf7; border: 1px solid var(--line); border-radius: 22px;
    box-shadow: 0 15px 42px rgba(20,55,40,.06); text-align: left;
}
.form-group { margin-bottom: 22px; }
.form-group > label { display: block; margin-bottom: 9px; color: #405b4d; font-size: 13px; font-weight: 600; }
.form-group input:not([type="radio"]), .form-group select {
    width: 100%; min-height: 48px; padding: 12px 14px;
    color: var(--brown); background: white; border: 1px solid #dce5dd;
    border-radius: 10px; font: inherit; font-size: 13px;
}
.form-group input:focus, .form-group select:focus { outline: 2px solid rgba(200,157,76,.22); border-color: var(--gold); }
.attendance-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.attendance-option { display: flex; align-items: center; gap: 9px; padding: 13px; background: white; border: 1px solid var(--line); border-radius: 12px; font-size: 12px; cursor: pointer; }
.attendance-option input { accent-color: var(--gold); }
.rsvp-submit { width: 100%; border: 0; font-family: inherit; }
.rsvp-success, .rsvp-error { max-width: 680px; margin: 20px auto; padding: 18px; border-radius: 14px; line-height: 2; font-size: 13px; text-align: center; }
.rsvp-success { color: var(--emerald); background: #eaf4ed; border: 1px solid #b9d5c1; }
.rsvp-error { color: #a13b2d; background: #fff0ed; border: 1px solid #efc9c2; }
.form-error { display: block; margin-top: 6px; color: #b33b30; font-size: 11px; }
.honeypot { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }

/* ABA KHQR gift */
.aba-gift-section { padding: clamp(58px,8vw,100px) 20px; background: linear-gradient(180deg,#f5f8f5,#fffdf9); border-top: 1px solid var(--line); }
.aba-gift-card { width: min(920px,100%); margin: 0 auto; padding: clamp(22px,4vw,42px); text-align: center; background: #fffefa; border: 1px solid var(--gold-light); border-radius: 22px; box-shadow: var(--shadow); }
.aba-gift-kicker { margin-bottom: 12px; color: var(--gold); font-size: 11px; letter-spacing: 3px; text-transform: uppercase; }
.aba-gift-title { margin: 0 0 12px; color: var(--emerald); font-size: clamp(23px,4vw,34px); font-weight: 600; line-height: 1.6; }
.aba-gift-description { max-width: 680px; margin: 0 auto 25px; color: var(--muted); font-size: 14px; line-height: 2; }
.aba-gift-image-wrap { width: min(760px,100%); margin: 0 auto; padding: 10px; overflow: hidden; background: #fff; border: 1px solid var(--gold-light); border-radius: 16px; box-shadow: 0 12px 34px rgba(30,77,62,.09); }
.aba-gift-image { display: block; width: 100%; height: auto; border-radius: 9px; }
.aba-gift-note { margin: 18px 0 0; color: var(--emerald); font-size: 13px; line-height: 1.9; }

/* Footer */
footer { padding: 55px 20px; color: #e9e2d1; background: var(--emerald-deep); text-align: center; }
footer .footer-names { color: #e5c987; font: 600 32px 'Cormorant Garamond',serif; letter-spacing: 1px; }
footer p { color: #c4b5a2; font-size: 11px; letter-spacing: 1px; }
.contact-details { margin: 18px auto; line-height: 2; }
.contact-details a { margin: 0 8px; color: #e5c987; }

/* Welcome cover — portrait invitation card */
.welcome-gate {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px 12px;
    overflow-y: auto;
    background:
        radial-gradient(ellipse at 50% 12%, rgba(200,157,76,.12), transparent 42%),
        linear-gradient(145deg, #24202d 0%, #17151f 55%, #101d19 100%);
    isolation: isolate;
    transition: opacity .75s ease, visibility .75s ease;
}
.welcome-gate::before {
    content: "";
    position: absolute;
    inset: -24px;
    z-index: -2;
    @if($coverPhoto)
        background-image: url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}');
    @else
        background-image: linear-gradient(135deg,#52685b,#263b35);
    @endif
    background-size: cover;
    background-position: center 35%;
    filter: blur(24px) brightness(.20) saturate(.65);
    transform: scale(1.08);
}
.welcome-gate::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background: rgba(12,17,18,.38);
    pointer-events: none;
}
.welcome-card {
    position: relative;
    z-index: 2;
    width: min(100%, 520px);
    margin: auto;
    overflow: hidden;
    color: #34332f;
    background: #fffefa;
    border: 1px solid rgba(218,188,133,.95);
    border-radius: 7px;
    box-shadow: 0 30px 90px rgba(0,0,0,.52), 0 0 0 7px rgba(218,188,133,.10);
    text-align: center;
    animation: welcomeRise .85s cubic-bezier(.2,.7,.2,1) both;
}
.welcome-card::before {
    content: "";
    position: absolute;
    inset: 9px;
    z-index: 5;
    border: 1px solid rgba(194,155,91,.58);
    pointer-events: none;
}
@keyframes welcomeRise {
    from { opacity: 0; transform: translateY(22px) scale(.975); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.welcome-kicker {
    position: relative;
    z-index: 2;
    padding: 25px 20px 8px;
    color: #9c7846;
    font: italic 19px 'Cormorant Garamond', serif;
    letter-spacing: 3px;
    text-transform: uppercase;
}
.welcome-title {
    position: relative;
    z-index: 2;
    margin: 0 18px 17px;
    color: #34483e;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.8;
}
.welcome-photos {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: clamp(390px, 92vw, 660px);
    max-height: 66svh;
    min-height: 330px;
    overflow: hidden;
    background: #eee8dd;
    border-bottom: 5px solid #d5b77d;
}
.welcome-photo {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    overflow: hidden;
    background: #eee8dd;
}
.welcome-photo img {
    display: block;
    width: 100%;
    height: 100%;
    max-width: 100%;
    object-fit: contain;
    object-position: center center;
    background: #eee8dd;
}
.welcome-names-km {
    position: relative;
    z-index: 2;
    margin: 17px 18px 0;
    color: #354c40;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.9;
}
.welcome-names-en {
    margin: 5px 16px 12px;
    color: #282c29;
    font: 500 clamp(29px, 6vw, 42px)/1.18 'Cormorant Garamond', serif;
    overflow-wrap: anywhere;
}
.welcome-names-en .welcome-amp {
    padding: 0 5px;
    color: #d77f78;
    font-size: 1.12em;
    font-style: italic;
}
.welcome-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: min(78%,330px);
    margin: 12px auto;
    color: #b18c55;
    font-size: 12px;
}
.welcome-divider::before, .welcome-divider::after {
    content: "";
    height: 1px;
    flex: 1;
    background: linear-gradient(90deg,transparent,#c9a66d);
}
.welcome-divider::after { transform: scaleX(-1); }
.welcome-date {
    margin: 0 auto;
    padding: 5px 18px 8px;
    color: #6c6d64;
    font: italic 21px/1.45 'Cormorant Garamond', serif;
}
.welcome-message {
    max-width: 420px;
    margin: 5px auto 18px;
    padding: 0 24px;
    color: #77746c;
    font-size: 12px;
    line-height: 2;
}
.welcome-message .english { color: #8a8175; font-size: 11px; }
.invitee-greeting { position: relative; z-index: 2; }
.open-invitation {
    position: relative;
    z-index: 6;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: calc(100% - 64px);
    min-height: 54px;
    margin: 0 auto 28px;
    padding: 12px 18px;
    color: #fffdf8;
    background: linear-gradient(110deg,#344d40,#516b59 55%,#344d40);
    border: 1px solid #c6a66d;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .7px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(43,66,53,.18);
    transition: .25s;
}
.open-invitation:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(43,66,53,.26); }
.open-invitation:focus-visible { outline: 3px solid #d8b978; outline-offset: 4px; }
.welcome-gate.is-opening { opacity: 0; visibility: hidden; pointer-events: none; }

/* Music player */
.music-toggle {
    position: fixed; right: 22px; bottom: 22px; z-index: 9998;
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    min-width: 54px; min-height: 54px; padding: 0 17px;
    color: #fffdf6; background: linear-gradient(135deg,#1e4d3e,#0d261e);
    border: 1px solid rgba(229,209,166,.9); border-radius: 999px;
    box-shadow: 0 10px 30px rgba(13,38,30,.28); font: 500 12px 'Noto Sans Khmer',sans-serif;
    cursor: pointer; transition: transform .25s,box-shadow .25s;
}
.music-toggle:hover { transform: translateY(-3px); box-shadow: 0 14px 34px rgba(13,38,30,.36); }
.music-toggle:focus-visible { outline: 3px solid #d9bd80; outline-offset: 4px; }
.music-icon { display: grid; place-items: center; width: 20px; height: 20px; font-size: 17px; }
.music-toggle.is-playing .music-icon { animation: musicPulse 1.5s ease-in-out infinite; }
@keyframes musicPulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.18); } }


/* Keep every invitation image within its available frame without cropping. */
img {
    max-width: 100%;
}

/* Responsive */
@media (max-width: 900px) {
    .section { padding: 85px 24px; }
    .gallery-grid { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 15px; }
}
@media (max-width: 700px) {
    .topbar { padding: 14px 18px; }
    .topbar-inner { justify-content: center; }
    .brand { font-size: 21px; }
    .nav { display: none; }
    .hero { min-height: 620px; height: 88svh; }
    .hero::after { inset: 11px; }
    .hero-content { padding: 88px 20px 48px; }
    .hero h1 { font-size: clamp(39px,10vw,64px); }
    .section { padding: 70px 18px; }
    .gallery-grid { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 11px; }
    .event-card { grid-template-columns: 1fr; gap: 12px; padding: 18px; }
    .event-time { justify-self: start; min-width: 115px; padding: 9px 14px; font-size: 21px; }
    .venue-box { padding: 28px 16px; }
    .venue-telegram-links { grid-template-columns: 1fr; }
    .venue-telegram-link { justify-content: flex-start; }
    .venue-address-en { font-size: 17px; }
    .venue-map-frame { padding: 6px; }
    .count-item { min-width: calc(50% - 12px); }
    .attendance-options { grid-template-columns: 1fr; }
    .music-toggle { right: 14px; bottom: 14px; min-height: 48px; min-width: 48px; padding: 0 14px; font-size: 11px; }
    .aba-gift-section { padding: 48px 14px; }
    .aba-gift-card { padding: 20px 13px; border-radius: 16px; }
    .aba-gift-description { font-size: 12px; }
    .aba-gift-image-wrap { padding: 5px; border-radius: 11px; }
    .welcome-gate { padding: 14px 12px; }
    .welcome-card { width: min(100%,420px); }
    .welcome-kicker { padding-top: 20px; font-size: 17px; }
    .welcome-title { font-size: 15px; margin-bottom: 10px; }
    .welcome-photos { height: clamp(360px,112vw,560px); max-height: 68svh; min-height: 320px; }
    .welcome-names-km { font-size: 15px; margin-top: 12px; }
    .welcome-names-en { font-size: clamp(23px,7vw,29px); line-height: 1.15; overflow-wrap: anywhere; }
    .welcome-date { font-size: 18px; }
    .welcome-message { font-size: 11px; margin-bottom: 14px; }
    .open-invitation { width: calc(100% - 44px); min-height: 50px; margin-bottom: 22px; font-size: 12px; }
}
@media (max-width: 600px) {
    .invitation-paper { padding: 28px 16px; outline-offset: 4px; }
    .invitation-khmer p, .invitation-meal { font-size: 13px; line-height: 2.15; }
    .invitation-couple { gap: 10px; padding: 18px 0; }
    .invitation-family { font-size: 13px; }
    .family-label { font-size: 9px; letter-spacing: 1px; }
    .invitation-children { gap: 8px; }
    .child-name h3 { font-size: 20px; }
    .child-name span { font-size: 12px; }
    .english-name { font-size: 17px; }
    .couple-symbol { font-size: 30px; }
    .english-request, .english-location { font-size: 10px; line-height: 2; }
    .english-parent { font-size: 12px; }
    .venue-box-expanded { padding: 25px 13px; }
}
@media (max-width: 380px) {
    .invitation-paper { padding-inline: 12px; }
    .child-name h3 { font-size: 18px; }
    .couple-symbol { font-size: 26px; }
    .gallery-grid { gap: 8px; }
}
@media (max-height: 700px) {
    .welcome-gate { align-items: flex-start; }
    .welcome-card { margin: auto; }
    .welcome-photos { height: clamp(300px,54svh,440px); max-height: 58svh; min-height: 280px; }
    .welcome-kicker { padding-top: 16px; }
    .welcome-title { margin-bottom: 8px; }
    .welcome-message { margin-bottom: 10px; }
    .open-invitation { margin-bottom: 18px; }
}
@media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
}

</style>
</head>

<body class="invitation-locked">

<audio id="weddingMusic" preload="none" loop>
    <source src="{{ asset('audio/wedding-song.mp3') }}" type="audio/mpeg">
</audio>
<button type="button" class="music-toggle" id="musicToggle"
        aria-label="Play wedding music" aria-pressed="false" title="Play / Pause music">
    <span class="music-icon" id="musicIcon" aria-hidden="true">♫</span>
    <span id="musicLabel">បើកតន្ត្រី</span>
</button>


<div class="welcome-gate" id="welcomeGate" role="dialog" aria-modal="true" aria-label="Wedding invitation welcome">
    <div class="welcome-card">
        <div class="welcome-kicker">The Wedding Of</div>
        <div class="welcome-title">សិរីមង្គលអាពាហ៍ពិពាហ៍</div>

        <div class="welcome-photos">
            @if($couplePhotos->count() > 0)
                <div class="welcome-photo">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($couplePhotos->get(0)->file_path) }}"
                         alt="Lun Pech and Choub Sokthyda wedding portrait">
                </div>
            @elseif($coverPhoto)
                <div class="welcome-photo">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}"
                         alt="Lun Pech and Choub Sokthyda wedding portrait">
                </div>
            @else
                <div class="welcome-photo">
                    <div style="width:100%;height:100%;display:grid;place-items:center;color:#7b806f;font-family:'Cormorant Garamond',serif;font-size:24px;">
                        A Beautiful Beginning
                    </div>
                </div>
            @endif
        </div>

        <div class="welcome-names-km">
            {{ $settings->get('groom_name_km', 'ឡុន ពេជ្រ') }}
            <span style="color:#d77f78;">&amp;</span>
            {{ $settings->get('bride_name_km', 'ជួប សុខធីតា') }}
        </div>

        <div class="welcome-names-en">
            {{ $settings->get('groom_name_en', 'Lun Pech') }}
            <span class="welcome-amp">&amp;</span>
            {{ $settings->get('bride_name_en', 'Choub Sokthyda') }}
        </div>

        <div class="welcome-divider"><span>✦</span></div>

        @if($settings->get('wedding_date'))
            <div class="welcome-date">
                {{ \Illuminate\Support\Carbon::parse($settings->get('wedding_date'))->format('l, F d, Y') }}
                @if($settings->get('wedding_time'))
                    <br>{{ $settings->get('wedding_time') }}
                @endif
            </div>
        @endif

        @if(!empty($inviteeName))
            <div class="invitee-greeting" style="
                width:100%;
                max-width:560px;
                margin:14px auto 10px;
                padding:12px clamp(12px,3vw,22px);
                border:1px solid #d9c29b;
                border-radius:8px;
                background:linear-gradient(135deg,#f8f4e9,#fffdf8);
                color:#25483a;
                font-family:'Noto Sans Khmer',sans-serif;
                font-size:clamp(13px,3.6vw,16px);
                font-weight:600;
                line-height:1.9;
                letter-spacing:0;
                text-align:center;
                overflow-wrap:anywhere;
                box-shadow:0 5px 16px rgba(54,65,48,.06);
            ">
                សូមគោរពអញ្ជើញ៖
                <strong style="color:#A47A35;font-weight:800;text-shadow:none;">{{ $inviteeName }}</strong>
                <span aria-hidden="true">💍❤️</span>
            </div>
        @endif

        <p class="welcome-message">
            {{ $settings->get('welcome_message_km', 'ដោយក្តីសោមនស្សរីករាយ សូមគោរពអញ្ជើញលោកអ្នកចូលរួមជាអធិបតីក្នុងពិធីមង្គលការរបស់យើងខ្ញុំ។') }}
            <br><span class="english">Joyfully invite you to celebrate our wedding.</span>
        </p>

        <button type="button" class="open-invitation" id="openInvitationBtn">
            <span aria-hidden="true">✦</span>
            ស្វែងយល់ពីពិធីមង្គលការ · DISCOVER OUR STORY
            <span aria-hidden="true">✦</span>
        </button>
    </div>
</div>


<header class="topbar">
    <div class="topbar-inner">
        <a href="#" class="brand">
            {{ $settings->get('groom_name_en', 'Groom') }}
            & {{ $settings->get('bride_name_en', 'Bride') }}
        </a>

        <nav class="nav">
            <a href="#home">HOME</a>
            <a href="#couple">COUPLE</a>
            <a href="#gallery">GALLERY</a>
            <a href="#events">EVENTS</a>
            <a href="#venue">LOCATION</a>
        </nav>
    </div>
</header>

<main>

    <section class="hero" id="home"
        @if($coverPhoto)
            style="--hero-photo: url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}');"
        @elseif(isset($couplePhotos) && $couplePhotos->isNotEmpty())
            style="--hero-photo: url('{{ \Illuminate\Support\Facades\Storage::url($couplePhotos->first()->file_path) }}');"
        @endif
    >
        <div class="hero-content">
            <div class="eyebrow">Together with our families</div>

            <h1>
                {{ $settings->get('groom_name_en', 'Groom') }}
                <span class="ampersand">&</span>
                {{ $settings->get('bride_name_en', 'Bride') }}
            </h1>

            <div class="eyebrow">Joyfully invite you to celebrate our wedding</div>

            @if($settings->get('wedding_date'))
                <div class="date">
                    {{ \Illuminate\Support\Carbon::parse($settings->get('wedding_date'))->format('d . m . Y') }}
                </div>
            @endif

            <a href="#couple" class="outline-button">DISCOVER OUR STORY</a>
        </div>
    </section>

    <section class="section intro" id="couple">
        <div class="container">
            <div class="invitation-paper">

                <div class="invitation-heading">
                    <span class="invitation-ornament" aria-hidden="true">✦</span>
                    <h2>មានកិត្តិយសសូមគោរពអញ្ជើញ</h2>
                    <div class="invitation-line"></div>
                </div>

                <div class="invitation-khmer">
                    <p>
                        ឯកឧត្តម លោកឧកញ៉ា លោកជំទាវ លោក លោកស្រី
                        អ្នកនាង កញ្ញា និងប្រិយមិត្តទាំងអស់
                        សូមអញ្ជើញចូលរួមជាអធិបតី និងជាភ្ញៀវកិត្តិយស
                        ដើម្បីប្រសិទ្ធពរជ័យសិរីសួស្តី ជ័យមង្គល
                        ក្នុងពិធីរៀបអាពាហ៍ពិពាហ៍ កូនប្រុស-ស្រី
                        របស់យើងខ្ញុំ។
                    </p>
                </div>

                <div class="invitation-couple">
                    <div class="invitation-family">
                        <div class="family-label">GROOM'S PARENTS</div>
                        <p>{{ $settings->get('groom_father_name', 'Mr. DOUNG SIEM') }}</p>
                        <p>{{ $settings->get('groom_mother_name', 'Mrs. DY MOM') }}</p>
                    </div>
                    <div class="invitation-family">
                        <div class="family-label">BRIDE'S PARENTS</div>
                        <p>{{ $settings->get('bride_father_name', 'Mr. KHIEV VANN') }}</p>
                        <p>{{ $settings->get('bride_mother_name', 'Mrs. CHUM SOPHATH') }}</p>
                    </div>
                </div>

                <div class="invitation-children">
                    <div class="child-name">
                        <span>កូនប្រុសនាម</span>
                        <h3>{{ $settings->get('groom_name_km', 'ឡុន ពេជ្រ') }}</h3>
                        <p class="english-name">{{ $settings->get('groom_name_en', 'Lun Pech') }}</p>
                    </div>
                    <div class="couple-symbol" aria-hidden="true">&amp;</div>
                    <div class="child-name">
                        <span>កូនស្រីនាម</span>
                        <h3>{{ $settings->get('bride_name_km', 'ជួប សុខធីតា') }}</h3>
                        <p class="english-name">{{ $settings->get('bride_name_en', 'Choub Sokthyda') }}</p>
                    </div>
                </div>

                <div class="invitation-meal">
                    <p>
                        ពិសារភោជនាហារប្រព្រឹត្តទៅថ្ងៃអាទិត្យ
                        ១០រោច ខែមិគសិរ ឆ្នាំមមី អដ្ឋស័ក
                        ពុទ្ធសករាជ ២៥៧០ ត្រូវនឹងថ្ងៃទី៣ ខែមករា ឆ្នាំ២០២៧
                        វេលាម៉ោង ៤:៣០ ល្ងាច
                    </p>
                    <p class="invitation-address">
                        ស្ថិតនៅភូមិព្រៃទប់ ឃុំបឹងសាលាខាងជើង
                        ស្រុកកំពង់ត្រាច ខេត្តកំពត។
                    </p>
                </div>

                <div class="invitation-thanks">ដោយមេត្រីភាព សូមអរគុណ!</div>

                <div class="invitation-english">
                    <div class="english-divider"></div>
                    <div class="english-title">Invitation</div>

                    <p class="english-parent">
                        <strong>{{ $settings->get('groom_father_name', 'Mr. DOUNG SIEM') }}</strong><br>
                        <strong>{{ $settings->get('groom_mother_name', 'Mrs. DY MOM') }}</strong>
                    </p>
                    <p class="english-parent">
                        <strong>{{ $settings->get('bride_father_name', 'Mr. KHIEV VANN') }}</strong><br>
                        <strong>{{ $settings->get('bride_mother_name', 'Mrs. CHUM SOPHATH') }}</strong>
                    </p>

                    <p class="english-request">
                        CORDIALLY REQUEST THE HONOR OF YOUR PRESENCE<br>
                        ON THE AUSPICIOUS OCCASION OF THE WEDDING CEREMONY<br>
                        OF OUR CHILDREN
                    </p>

                    <h3 class="english-couple">
                        {{ $settings->get('groom_name_en', 'Lun Pech') }}
                        <span>&amp;</span>
                        {{ $settings->get('bride_name_en', 'Choub Sokthyda') }}
                    </h3>

                    <p class="english-location">
                        ON SUNDAY, JANUARY 3, 2027, AT 4:30 PM<br>
                        PREY TUB VILLAGE, BEUNG SALA KHANG CHEUNG COMMUNE,<br>
                        KAMPONG TRACH DISTRICT, KAMPOT PROVINCE
                    </p>
                    <p class="english-thanks">(PLEASE SEE MAP) THANK YOU!</p>
                </div>

            </div>
        </div>
    </section>

    @if($settings->get('wedding_date'))
        <section class="section countdown">
            <div class="container">
                <div class="section-heading">
                    <div class="overline">Save the date</div>
                    <h2 class="english">Counting Down to Forever</h2>
                </div>

                <div class="countdown-grid" id="countdown"
                     data-date="{{ \Illuminate\Support\Carbon::parse($settings->get('wedding_date'))->format('Y-m-d') }}">
                    <div class="count-item"><strong id="days">--</strong><span>DAYS</span></div>
                    <div class="count-item"><strong id="hours">--</strong><span>HOURS</span></div>
                    <div class="count-item"><strong id="minutes">--</strong><span>MINUTES</span></div>
                    <div class="count-item"><strong id="seconds">--</strong><span>SECONDS</span></div>
                </div>
            </div>
        </section>
    @endif

    <section class="section" id="gallery">
        <div class="container">
            <div class="section-heading">
                <div class="overline">Our memories</div>
                <h2 class="english">Couple Gallery</h2>
                <p>រូបភាពអនុស្សាវរីយ៍របស់យើងខ្ញុំ</p>
            </div>

            <div class="gallery-grid">
                @forelse($featuredPhotos->take(6) as $photo)
                    <div class="gallery-item">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($photo->file_path) }}"
                             alt="{{ $photo->caption ?: 'Couple photo' }}"
                             loading="lazy">
                    </div>
                @empty
                    @forelse($couplePhotos->take(6) as $photo)
                        <div class="gallery-item">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($photo->file_path) }}"
                                 alt="{{ $photo->caption ?: 'Couple photo' }}"
                                 loading="lazy">
                        </div>
                    @empty
                        <div class="empty-gallery">
                            រូបភាពរបស់គូស្វាមីភរិយានឹងបង្ហាញនៅទីនេះ។<br>
                            Couple photos will appear here.
                        </div>
                    @endforelse
                @endforelse
            </div>
        </div>
    </section>

    <section class="section events" id="events">
        <div class="container">
            <div class="section-heading">
                <div class="overline">Celebrate with us</div>
                <h2 class="english">Wedding Celebration</h2>
                <p>កម្មវិធីពិធីមង្គលការ</p>
            </div>

            <div class="event-list">
                @forelse($events as $event)
                    <article class="event-card">
                        <div class="event-time">
                            @if($event->starts_at)
                                {{ $event->starts_at->format('h:i A') }}
                            @else
                                <span>Event</span>
                            @endif
                        </div>

                        <div>
                            <h3>
                                {{ $event->title_km }}
                                @if($event->title_en)
                                    <span class="english"> / {{ $event->title_en }}</span>
                                @endif
                            </h3>

                            @if($event->description_km)
                                <p>{{ $event->description_km }}</p>
                            @endif

                            @if($event->description_en)
                                <p>{{ $event->description_en }}</p>
                            @endif

                            @if($event->location)
                                <p>⌖ {{ $event->location }}</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="empty-gallery">
                        កម្មវិធីនឹងត្រូវប្រកាសនៅពេលក្រោយ។
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section venue" id="venue">
        <div class="container">
            <div class="section-heading">
                <div class="overline">DIRECTION &amp; VENUE MAP</div>
                <h2 class="english">The Wedding Venue</h2>
                <p>ផែនទី និងទីតាំងប្រារព្ធពិធីអាពាហ៍ពិពាហ៍</p>
            </div>

            <div class="venue-box venue-box-expanded">
                <div class="venue-map-heading">
                    <span class="overline">OUR SPECIAL PLACE</span>
                    <h3 class="venue-khmer-title">
                        {{ $settings->get('wedding_venue', 'ទីតាំងប្រារព្ធពិធីមង្គលការ') }}
                    </h3>
                    <p class="venue-invitation-text">
                        សូមគោរពអញ្ជើញភ្ញៀវកិត្តិយសទាំងអស់
                        អញ្ជើញចូលរួមជាអធិបតី និងជាភ្ញៀវកិត្តិយស
                        ក្នុងពិធីអាពាហ៍ពិពាហ៍របស់យើងខ្ញុំ។
                    </p>
                </div>

                <figure class="venue-map-frame">
                    <img
                        src="{{ asset('images/wedding-venue-map.png') }}"
                        alt="ផែនទីណែនាំផ្លូវទៅកាន់ទីតាំងប្រារព្ធពិធីអាពាហ៍ពិពាហ៍"
                        class="venue-map-image"
                        loading="lazy">
                    <figcaption>
                        ផែនទីគំនូរណែនាំផ្លូវជាទម្រង់រូបភាព។
                        សូមចុច Google Maps ខាងក្រោមសម្រាប់ទិសដៅពិតប្រាកដ។
                    </figcaption>
                </figure>

                <div class="venue-address-card">
                    <span class="venue-info-label">អាសយដ្ឋានទីតាំងប្រារព្ធពិធី</span>
                    <p class="venue-address-km">
                        ភូមិព្រៃទប់ ឃុំបឹងសាលាខាងជើង
                        ស្រុកកំពង់ត្រាច ខេត្តកំពត
                    </p>
                    <p class="venue-address-en">
                        Prey Tub Village, Beung Sala Khang Cheung Commune,
                        Kampong Trach District, Kampot Province
                    </p>
                </div>

                @if($settings->get('wedding_date'))
                    <div class="venue-date-card">
                        <span class="venue-info-label">កាលបរិច្ឆេទ និងពេលវេលា</span>
                        <p>
                            {{ \Illuminate\Support\Carbon::parse($settings->get('wedding_date'))->locale('km')->translatedFormat('l ទី d F ឆ្នាំ Y') }}
                        </p>
                        <strong>វេលាម៉ោង ៤:៣០ នាទីល្ងាច</strong>
                    </div>
                @else
                    <div class="venue-date-card">
                        <span class="venue-info-label">កាលបរិច្ឆេទ និងពេលវេលា</span>
                        <p>ថ្ងៃអាទិត្យ ទី៣ ខែមករា ឆ្នាំ២០២៧</p>
                        <strong>វេលាម៉ោង ៤:៣០ នាទីល្ងាច</strong>
                    </div>
                @endif

                @if($settings->get('google_maps_url'))
                    <a class="gold-button venue-map-button"
                       href="{{ $settings->get('google_maps_url') }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        <span aria-hidden="true">📍</span>
                        មើលផ្លូវតាម Google Maps
                    </a>
                @endif

                <div class="venue-contact-block">
                    <span class="overline">GET IN TOUCH</span>
                    <h3>ព័ត៌មានទំនាក់ទំនង</h3>
                    <p>សម្រាប់ព័ត៌មានបន្ថែម សូមទាក់ទងមកយើងខ្ញុំតាម Telegram</p>

                    <div class="venue-telegram-links">
                        <a class="venue-telegram-link"
                           href="https://t.me/Pechlp"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="ទាក់ទងឡុន ពេជ្រ តាម Telegram">
                            <span class="telegram-symbol" aria-hidden="true">➤</span>
                            <span class="telegram-link-copy">
                                <small>កូនប្រុស</small>
                                <strong>ឡុន ពេជ្រ</strong>
                                <small>@Pechlp</small>
                            </span>
                        </a>

                        <a class="venue-telegram-link"
                           href="https://t.me/ChoupSokthida"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="ទាក់ទងជួប សុខធីតា តាម Telegram">
                            <span class="telegram-symbol" aria-hidden="true">➤</span>
                            <span class="telegram-link-copy">
                                <small>កូនស្រី</small>
                                <strong>ជួប សុខធីតា</strong>
                                <small>@ChoupSokthida</small>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section rsvp" id="rsvp">
        <div class="container">
            <div class="section-heading">
                <div class="overline">We would be honored</div>
                <h2 class="english">Join Our Celebration</h2>
                <p>សូមបញ្ជាក់ការចូលរួមក្នុងពិធីមង្គលការរបស់យើងខ្ញុំ</p>
            </div>

            @if(session('rsvp_success'))
                <div class="rsvp-success">
                    <strong>សូមអរគុណ!</strong><br>
                    ការបញ្ជាក់ការចូលរួមរបស់អ្នកត្រូវបានរក្សាទុកដោយជោគជ័យ។<br>
                    Your RSVP has been submitted successfully.
                </div>
            @endif

            <form class="rsvp-form" action="{{ route('wedding.rsvp') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="full_name">ឈ្មោះពេញ / Full Name *</label>
                    <input type="text" id="full_name" name="full_name"
                           value="{{ old('full_name') }}"
                           placeholder="Enter your full name" maxlength="255" required>
                    @error('full_name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">លេខទូរស័ព្ទ / Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                           value="{{ old('phone') }}"
                           placeholder="e.g. 012 345 678" maxlength="30">
                    @error('phone')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="guest_side">ខាងណា? / Guest Side *</label>
                    <select id="guest_side" name="guest_side" required>
                        <option value="">-- Select / ជ្រើសរើស --</option>
                        <option value="groom" @selected(old('guest_side') === 'groom')>
                            ខាងកូនកំលោះ / Groom's Side
                        </option>
                        <option value="bride" @selected(old('guest_side') === 'bride')>
                            ខាងកូនក្រមុំ / Bride's Side
                        </option>
                    </select>
                    @error('guest_side')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="guest_count">ចំនួនអ្នកចូលរួម / Number of Guests *</label>
                    <select id="guest_count" name="guest_count" required>
                        @for($i = 1; $i <= 20; $i++)
                            <option value="{{ $i }}" @selected((int) old('guest_count', 1) === $i)>
                                {{ $i }} {{ $i === 1 ? 'Person' : 'People' }}
                            </option>
                        @endfor
                    </select>
                    @error('guest_count')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>តើអ្នកនឹងចូលរួមទេ? / Will you attend? *</label>
                    <div class="attendance-options">
                        <label class="attendance-option">
                            <input type="radio" name="attendance" value="yes"
                                   @checked(old('attendance', 'yes') === 'yes') required>
                            <span>ចូលរួម / Attending</span>
                        </label>

                        <label class="attendance-option">
                            <input type="radio" name="attendance" value="no"
                                   @checked(old('attendance') === 'no')>
                            <span>មិនចូលរួម / Unable to attend</span>
                        </label>
                    </div>
                    @error('attendance')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group honeypot" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                @if($errors->any())
                    <div class="rsvp-error">
                        សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូលម្ដងទៀត។ Please check the form fields.
                    </div>
                @endif

                <button type="submit" class="gold-button rsvp-submit">
                    SUBMIT RSVP · បញ្ជាក់ការចូលរួម
                </button>
            </form>
        </div>
    </section>


    <!-- ABA KHQR gift section added; all original Home page sections are retained -->
    <section class="aba-gift-section" id="aba-gift" aria-labelledby="aba-gift-title">
        <div class="aba-gift-card">
            <div class="aba-gift-kicker">Wedding Gift · ABA KHQR</div>
            <h2 class="aba-gift-title" id="aba-gift-title">ចំណងដៃអាពាហ៍ពិពាហ៍</h2>
            <p class="aba-gift-description">
                វត្តមានរបស់លោកអ្នក គឺជាកិត្តិយសដ៏មានតម្លៃបំផុតសម្រាប់យើងខ្ញុំ។
                ប្រសិនបើលោកអ្នកមានបំណងជូនពរតាមរយៈចំណងដៃ សូមស្កេន ABA KHQR ខាងក្រោម។
                សូមអរគុណចំពោះក្តីស្រឡាញ់ និងពរជ័យរបស់លោកអ្នក។
            </p>
            <div class="aba-gift-image-wrap">
                <img class="aba-gift-image"
                     src="{{ asset('images/aba-wedding-qr.webp') }}"
                     alt="ABA KHQR ចំណងដៃអាពាហ៍ពិពាហ៍ សម្រាប់ SOK THYDA CHOUB និង PECH LUN"
                     loading="lazy">
            </div>
            <p class="aba-gift-note">ABA BANK · KHQR · សូមស្កេន QR Code ដើម្បីផ្ញើចំណងដៃ</p>
        </div>
    </section>

</main>

<footer>
    <div class="footer-names">
        {{ $settings->get('groom_name_en', 'Groom') }}
        & {{ $settings->get('bride_name_en', 'Bride') }}
    </div>

    @if($settings->get('contact_phone') || $settings->get('contact_phone_2'))
        <div class="contact-details">
            <strong>Contact Information</strong><br>
            @if($settings->get('contact_phone'))
                <a href="tel:{{ $settings->get('contact_phone') }}">{{ $settings->get('contact_phone') }}</a>
            @endif
            @if($settings->get('contact_phone_2'))
                <a href="tel:{{ $settings->get('contact_phone_2') }}">{{ $settings->get('contact_phone_2') }}</a>
            @endif
        </div>
    @endif

    <p>MADE WITH LOVE · WEDDING INVITATION</p>
</footer>

<script>
    const countdown = document.getElementById('countdown');

    if (countdown) {
        const weddingDate = new Date(countdown.dataset.date + 'T00:00:00');

        function updateCountdown() {
            const now = new Date();
            const distance = weddingDate.getTime() - now.getTime();

            if (distance <= 0) {
                ['days', 'hours', 'minutes', 'seconds'].forEach(id => {
                    document.getElementById(id).textContent = '00';
                });
                return;
            }

            document.getElementById('days').textContent =
                Math.floor(distance / (1000 * 60 * 60 * 24));

            document.getElementById('hours').textContent =
                Math.floor((distance / (1000 * 60 * 60)) % 24);

            document.getElementById('minutes').textContent =
                Math.floor((distance / (1000 * 60)) % 60);

            document.getElementById('seconds').textContent =
                Math.floor((distance / 1000) % 60);
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }


    // Wedding music: browsers require a user gesture before audio can play.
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
        musicToggle.addEventListener('click', () => {
            if (weddingMusic.paused) playWeddingMusic();
            else pauseWeddingMusic();
        });
        weddingMusic.addEventListener('ended', () => updateMusicButton(false));
        weddingMusic.addEventListener('pause', () => updateMusicButton(false));
        weddingMusic.addEventListener('play', () => updateMusicButton(true));
    }

    // Open invitation and start music from this explicit user gesture.
    const welcomeGate = document.getElementById('welcomeGate');
    const openInvitationBtn = document.getElementById('openInvitationBtn');
    if (welcomeGate && openInvitationBtn) {
        openInvitationBtn.addEventListener('click', () => {
            playWeddingMusic();
            welcomeGate.classList.add('is-opening');
            document.body.classList.remove('invitation-locked');
            window.setTimeout(() => {
                welcomeGate.remove();
                document.getElementById('home')?.scrollIntoView({ behavior: 'smooth' });
            }, 760);
        });
    }

</script>

</body>
</html>
