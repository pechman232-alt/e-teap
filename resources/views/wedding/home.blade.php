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
            --ivory: #f8f4ed;
            --cream: #fffdf9;
            --gold: #b58a4b;
            --gold-light: #d9c29b;
            --brown: #514438;
            --muted: #8b7d6d;
            --line: #e8ddcc;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--ivory);
            color: var(--brown);
            font-family: 'Noto Sans Khmer', sans-serif;
            font-weight: 300;
        }

        a { color: inherit; text-decoration: none; }

        .english {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        .topbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 5;
            display: flex;
            justify-content: center;
            padding: 25px 16px;
            color: white;
        }

        .topbar-inner {
            width: min(1100px, 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 25px;
            letter-spacing: 3px;
        }

        .nav {
            display: flex;
            gap: 25px;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .nav a { opacity: .9; }
        .nav a:hover { color: #f0d8ad; }

        .hero {
            min-height: 760px;
            height: 100vh;
            max-height: 1000px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(25,20,16,.45), rgba(25,20,16,.30)),
                @if($coverPhoto)
                    url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}')
                @else
                    linear-gradient(135deg, #8d7963, #c9b69a)
                @endif
                center/cover no-repeat;
        }

        .hero::after {
            content: '';
            position: absolute;
            inset: 18px;
            border: 1px solid rgba(255,255,255,.45);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            color: white;
            padding: 35px 20px;
            max-width: 850px;
        }

        .eyebrow {
            font-size: 11px;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 400;
            font-size: clamp(55px, 10vw, 105px);
            line-height: .95;
            margin: 35px 0 15px;
        }

        .hero .ampersand {
            color: #ead5ae;
            font-family: 'Cormorant Garamond', serif;
            font-size: 45px;
            font-style: italic;
        }

        .hero .date {
            margin-top: 35px;
            font-size: 13px;
            letter-spacing: 3px;
        }

        .outline-button {
            display: inline-block;
            margin-top: 35px;
            border: 1px solid rgba(255,255,255,.8);
            padding: 13px 28px;
            font-size: 11px;
            letter-spacing: 2px;
            transition: .25s;
        }

        .outline-button:hover {
            background: white;
            color: var(--brown);
        }

        .section {
            padding: 100px 22px;
        }

        .container {
            width: min(1080px, 100%);
            margin: auto;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-heading .overline {
            color: var(--gold);
            letter-spacing: 4px;
            font-size: 10px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(38px, 6vw, 55px);
            font-weight: 400;
            margin: 12px 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
        }

        .intro {
            background: var(--cream);
            text-align: center;
        }

        .intro-message {
            max-width: 650px;
            margin: auto;
            line-height: 2.2;
            color: var(--muted);
            font-size: 14px;
        }

        .couple-names {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 35px;
            margin: 35px 0;
            flex-wrap: wrap;
        }

        .couple-name {
            min-width: 180px;
        }

        .couple-name h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 37px;
            font-weight: 400;
            margin: 8px 0;
            color: var(--brown);
        }

        .couple-name p {
            color: var(--muted);
            font-size: 13px;
        }

        .couple-and {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            font-size: 48px;
            font-style: italic;
        }

        .countdown {
            background: #eee5d8;
            text-align: center;
        }

        .countdown-grid {
            display: flex;
            justify-content: center;
            gap: clamp(18px, 6vw, 65px);
            flex-wrap: wrap;
        }

        .count-item strong {
            display: block;
            font-family: 'Cormorant Garamond', serif;
            font-size: 55px;
            font-weight: 400;
            color: var(--gold);
        }

        .count-item span {
            font-size: 11px;
            color: var(--muted);
            letter-spacing: 2px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .gallery-item {
            overflow: hidden;
            background: #e9dfd1;
            aspect-ratio: 4 / 5;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .5s;
        }

        .gallery-item:hover img { transform: scale(1.05); }

        .empty-gallery {
            grid-column: 1 / -1;
            padding: 55px 20px;
            border: 1px dashed var(--gold-light);
            text-align: center;
            color: var(--muted);
            line-height: 2;
        }

        .events {
            background: var(--cream);
        }

        .event-list {
            max-width: 750px;
            margin: auto;
        }

        .event-card {
            display: grid;
            grid-template-columns: 125px 1fr;
            gap: 25px;
            padding: 25px 0;
            border-bottom: 1px solid var(--line);
        }

        .event-time {
            color: var(--gold);
            font-family: 'Cormorant Garamond', serif;
            font-size: 25px;
        }

        .event-card h3 {
            margin: 0 0 8px;
            font-size: 17px;
            font-weight: 500;
        }

        .event-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            margin: 4px 0;
        }

        .venue {
            text-align: center;
        }

        .venue-box {
            max-width: 700px;
            margin: auto;
            padding: 45px 25px;
            border: 1px solid var(--gold-light);
            background: var(--cream);
        }

        .venue-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 35px;
            margin: 12px 0;
        }

        .gold-button {
            display: inline-block;
            background: var(--gold);
            color: white;
            padding: 13px 27px;
            margin-top: 20px;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .gold-button:hover { background: #96703b; }

        .rsvp {
            text-align: center;
            background: #eee5d8;
        }

        .rsvp p {
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
        }

        .rsvp-form {
            max-width: 620px;
            margin: 35px auto 0;
            padding: 35px;
            background: var(--cream);
            border: 1px solid var(--line);
            text-align: left;
        }

        .form-group { margin-bottom: 22px; }

        .form-group > label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 500;
        }

        .form-group input:not([type="radio"]),
        .form-group select {
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 2px;
            background: white;
            color: var(--brown);
            font: inherit;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: 2px solid var(--gold-light);
            border-color: var(--gold);
        }

        .attendance-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .attendance-option {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 14px;
            background: white;
            border: 1px solid var(--line);
            font-size: 12px;
            cursor: pointer;
        }

        .attendance-option input { accent-color: var(--gold); }

        .rsvp-submit {
            width: 100%;
            border: 0;
            cursor: pointer;
            font-family: inherit;
        }

        .rsvp-success, .rsvp-error {
            max-width: 620px;
            margin: 20px auto;
            padding: 18px;
            line-height: 2;
            font-size: 13px;
            text-align: center;
        }

        .rsvp-success {
            background: #edf5ec;
            color: #315d37;
            border: 1px solid #c8dfc7;
        }

        .rsvp-error {
            background: #fff0ed;
            color: #a13b2d;
            border: 1px solid #efc9c2;
        }

        .form-error {
            display: block;
            margin-top: 6px;
            color: #b33b30;
            font-size: 11px;
        }

        .honeypot {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }

        footer {
            background: #40362d;
            color: #e9dcc9;
            padding: 45px 20px;
            text-align: center;
        }

        footer .footer-names {
            font-family: 'Cormorant Garamond', serif;
            font-size: 35px;
            letter-spacing: 2px;
        }

        footer p {
            font-size: 11px;
            color: #c4b5a2;
            letter-spacing: 1px;
        }

        @media (max-width: 700px) {
            .topbar { padding: 20px 25px; }
            .nav { gap: 12px; font-size: 10px; }
            .brand { font-size: 20px; }
            .hero { min-height: 650px; height: 90vh; }
            .section { padding: 75px 20px; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
            .event-card { grid-template-columns: 90px 1fr; gap: 15px; }
            .event-time { font-size: 21px; }
        }

        @media (max-width: 430px) {
            .nav a:nth-child(2), .nav a:nth-child(3) { display: none; }
            .couple-names { gap: 12px; }
            .couple-name h3 { font-size: 30px; }
            .couple-and { font-size: 35px; }
        }
    
        
        /* LUXURY SIGNATURE WEDDING DESIGN */

        .container {
            width: min(1240px, 100%);
        }

        /* Premium cinematic hero */
        .hero {
            height: min(94svh, 950px);
            min-height: 720px;
            max-height: 950px;
            background-color: #766451 !important;
            background-image:
                linear-gradient(180deg, rgba(25,20,16,.25), rgba(25,20,16,.32)),
                @if($coverPhoto)
                    url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}')
                @else
                    linear-gradient(135deg, #8d7963, #c9b69a)
                @endif;
            background-size: cover, contain;
            background-position: center, center;
            background-repeat: no-repeat;
            isolation: isolate;
        }

        /* Blurred extension of the original wedding photo */
        .hero::before {
            content: "";
            position: absolute;
            inset: -24px;
            z-index: -1;
            @if($coverPhoto)
                background-image: url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}');
            @else
                background-image: linear-gradient(135deg, #8d7963, #c9b69a);
            @endif
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(22px) brightness(.58);
            transform: scale(1.06);
        }

        .hero::after {
            inset: 18px;
            z-index: 2;
            border-color: rgba(255,255,255,.55);
        }

        .hero-content {
            width: min(100%, 1050px);
            padding: 40px 25px;
            z-index: 1;
            text-shadow: 0 2px 18px rgba(0,0,0,.22);
        }

        .hero h1 {
            font-size: clamp(54px, 7vw, 104px);
            line-height: 1;
            letter-spacing: -1px;
            margin: 30px 0 22px;
        }

        .hero .ampersand {
            color: #ead5ae;
        }

        .eyebrow {
            letter-spacing: 4px;
        }

        .outline-button {
            border-color: rgba(255,255,255,.9);
            transition: background .3s, color .3s, transform .3s;
        }

        .outline-button:hover {
            transform: translateY(-2px);
        }

        /* Spacious editorial sections */
        .section {
            padding: 110px 28px;
        }

        .section-heading {
            margin-bottom: 55px;
        }

        .section-heading h2 {
            letter-spacing: .3px;
        }

        .intro-message {
            max-width: 760px;
        }

        .couple-names {
            gap: 55px;
            margin: 50px 0;
        }

        .couple-name h3 {
            font-size: 43px;
        }

        .gallery-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: start;
            gap: 22px;
        }

        .gallery-item {
            aspect-ratio: auto;
            height: auto;
            overflow: hidden;
            background: #e9dfd1;
        }

        .gallery-item img {
            display: block;
            width: 100%;
            height: auto;
            object-fit: contain;
            transition: transform .5s;
        }

        .gallery-item:hover img {
            transform: scale(1.025);
        }

        .event-list {
            max-width: 850px;
        }

        .venue-box {
            max-width: 820px;
            padding: 60px 30px;
        }

        .rsvp-form {
            max-width: 680px;
            padding: 42px;
        }

        footer {
            padding: 60px 20px;
        }

        /* Tablet */
        @media (max-width: 900px) {
            .section {
                padding: 85px 24px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .couple-names {
                gap: 25px;
            }
        }

        /* Mobile */
        @media (max-width: 700px) {
            .topbar {
                padding: 18px 14px;
            }

            .topbar-inner {
                gap: 10px;
            }

            .brand {
                font-size: 17px;
                letter-spacing: 1px;
            }

            .nav {
                gap: 10px;
                font-size: 9px;
            }

            .hero {
                height: 88svh;
                min-height: 620px;
                max-height: 850px;
                background-size: cover, contain;
            }

            .hero::after {
                inset: 10px;
            }

            .hero-content {
                padding: 30px 20px;
            }

            .hero h1 {
                font-size: clamp(40px, 10.5vw, 65px);
                line-height: 1.02;
                overflow-wrap: anywhere;
                margin: 25px 0 18px;
            }

            .hero .ampersand {
                font-size: .7em;
            }

            .eyebrow {
                font-size: 9px;
                letter-spacing: 2px;
            }

            .hero .date {
                font-size: 12px;
                letter-spacing: 2px;
            }

            .section {
                padding: 70px 18px;
            }

            .section-heading {
                margin-bottom: 35px;
            }

            .section-heading h2 {
                font-size: clamp(34px, 9vw, 45px);
            }

            .couple-names {
                gap: 12px;
                margin: 35px 0;
            }

            .couple-name {
                min-width: 125px;
            }

            .couple-name h3 {
                font-size: 30px;
                overflow-wrap: anywhere;
            }

            .couple-and {
                font-size: 35px;
            }

            .countdown-grid {
                gap: 22px;
            }

            .count-item strong {
                font-size: 42px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .event-card {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .event-time {
                font-size: 22px;
            }

            .venue-box {
                padding: 35px 18px;
            }

            .venue-name {
                font-size: 29px;
                overflow-wrap: anywhere;
            }

            .rsvp-form {
                padding: 22px 16px;
            }

            .attendance-options {
                grid-template-columns: 1fr;
            }

            footer .footer-names {
                font-size: 28px;
            }
        }

        @media (max-width: 430px) {
            .topbar-inner {
                flex-wrap: wrap;
                justify-content: center;
            }

            .brand {
                width: 100%;
                text-align: center;
            }

            .nav {
                justify-content: center;
                flex-wrap: wrap;
            }

            .nav a:nth-child(2),
            .nav a:nth-child(3) {
                display: none;
            }

            .hero {
                min-height: 580px;
            }
        }


        /* LUXURY HERO LAYER FIX */

        .hero {
            isolation: isolate;
            background-image: none !important;
            background-color: #766451 !important;
        }

        /* Layer 1: blurred full-screen background */
        .hero::before {
            content: "";
            position: absolute;
            inset: -25px;
            z-index: 0;
            @if($coverPhoto)
                background-image: url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}');
            @else
                background-image: linear-gradient(135deg, #8d7963, #c9b69a);
            @endif
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(22px) brightness(.58);
            transform: scale(1.06);
        }

        /* Layer 2: original sharp photo */
        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            @if($coverPhoto)
                background-image: url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}');
            @else
                background-image: linear-gradient(135deg, #8d7963, #c9b69a);
            @endif
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
            outline: 1px solid rgba(255,255,255,.55);
            outline-offset: -18px;
        }

        /* Layer 3: text and buttons */
        .hero-content {
            position: relative;
            z-index: 2;
        }

    
        /* PREMIUM COUPLE GALLERY EVENTS DESIGN */

        /* Section heading */
        .section-heading .overline {
            letter-spacing: 4px;
            font-size: 10px;
        }

        .section-heading h2 {
            color: var(--brown);
            margin: 15px 0;
        }

        .section-heading h2::after {
            content: "";
            display: block;
            width: 48px;
            height: 1px;
            background: var(--gold);
            margin: 18px auto 0;
        }

        /* Couple profile */
        .couple-names {
            align-items: stretch;
            gap: 30px;
            margin: 55px auto;
        }

        .couple-name {
            position: relative;
            min-width: 230px;
            padding: 32px 24px;
            background: #fffdf9;
            border: 1px solid var(--line);
            box-shadow: 0 12px 35px rgba(81,68,56,.045);
        }

        .couple-name::before,
        .couple-name::after {
            content: "";
            position: absolute;
            width: 25px;
            height: 25px;
            border-color: var(--gold-light);
            border-style: solid;
        }

        .couple-name::before {
            top: 8px;
            left: 8px;
            border-width: 1px 0 0 1px;
        }

        .couple-name::after {
            right: 8px;
            bottom: 8px;
            border-width: 0 1px 1px 0;
        }

        .couple-name h3 {
            color: var(--brown);
            margin: 8px 0 12px;
        }

        .couple-name p {
            color: var(--gold);
            letter-spacing: .5px;
        }

        .couple-and {
            align-self: center;
            color: var(--gold);
        }


        /* Family information */
        .family-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            max-width: 760px;
            margin: 35px auto;
        }

        .family-card {
            padding: 25px 20px;
            background: #fffdf9;
            border: 1px solid var(--line);
            box-shadow: 0 8px 25px rgba(81,68,56,.045);
            text-align: center;
        }

        .family-card h3 {
            color: var(--gold);
            font-size: 17px;
            margin: 0 0 15px;
        }

        .family-card p {
            color: var(--brown);
            line-height: 1.9;
            margin: 5px 0;
        }

        .contact-details {
            margin: 18px auto;
            line-height: 2;
            text-align: center;
        }

        .contact-details a {
            color: var(--gold);
            text-decoration: none;
            margin: 0 8px;
        }

        @media (max-width: 600px) {
            .family-details {
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }

        /* Editorial photo gallery */
        .gallery-grid {
            gap: 24px;
            align-items: start;
        }

        .gallery-item {
            position: relative;
            padding: 9px;
            background: #fffdf9;
            border: 1px solid var(--line);
            box-shadow: 0 12px 35px rgba(81,68,56,.07);
            transition: transform .35s, box-shadow .35s;
        }

        .gallery-item img {
            width: 100%;
            height: auto;
            object-fit: contain;
            background: #eee5d8;
            transition: transform .45s;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 42px rgba(81,68,56,.12);
        }

        .gallery-item:hover img {
            transform: scale(1.015);
        }

        /* Wedding event timeline */
        .event-list {
            max-width: 850px;
        }

        .event-card {
            position: relative;
            grid-template-columns: 145px minmax(0, 1fr);
            gap: 28px;
            align-items: center;
            margin-bottom: 18px;
            padding: 25px 28px;
            border: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            background: #fffdf9;
            box-shadow: 0 8px 25px rgba(81,68,56,.035);
            transition: transform .3s, box-shadow .3s;
        }

        .event-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(81,68,56,.08);
        }

        .event-time {
            padding: 14px 10px;
            text-align: center;
            background: #f5eee3;
            border: 1px solid #e9dcc8;
            font-size: 25px;
        }

        .event-card h3 {
            color: var(--brown);
            line-height: 1.8;
        }

        .event-card p {
            line-height: 2;
        }

        .event-card .english {
            color: var(--gold);
        }

        /* Mobile adjustments */
        @media (max-width: 700px) {
            .couple-names {
                gap: 12px;
                margin: 35px auto;
            }

            .couple-name {
                min-width: 0;
                flex: 1 1 40%;
                padding: 25px 12px;
            }

            .couple-name h3 {
                font-size: 27px;
            }

            .gallery-grid {
                gap: 12px;
            }

            .gallery-item {
                padding: 5px;
            }

            .event-card {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 18px;
            }

            .event-time {
                justify-self: start;
                min-width: 115px;
                padding: 9px 14px;
                font-size: 21px;
            }
        }

        @media (max-width: 380px) {
            .couple-name {
                padding: 20px 8px;
            }

            .couple-name h3 {
                font-size: 23px;
            }

            .gallery-grid {
                gap: 8px;
            }
        }

    


    /* MOBILE HERO BORDER ADJUSTMENT */
    @media (max-width: 768px) {
        .hero::after {
            inset: 10px !important;
        }
    }



        /* ===== Luxury Khmer Emerald & Champagne redesign ===== */
        :root {
            --ivory: #f5f8f5;
            --cream: #fffefa;
            --gold: #c89d4c;
            --gold-light: #e5d1a6;
            --brown: #1e342b;
            --muted: #6f7e75;
            --line: rgba(200,157,76,.30);
            --emerald: #1e4d3e;
            --emerald-deep: #0d261e;
        }
        body {
            background-color: var(--ivory);
            background-image: radial-gradient(circle at 12% 8%,rgba(200,157,76,.09),transparent 34%),
                radial-gradient(circle at 90% 42%,rgba(30,77,62,.06),transparent 38%);
            color: var(--brown);
            font-family: 'Noto Sans Khmer',sans-serif;
            line-height: 1.85;
        }
        .topbar {
            position: absolute; padding: 22px 20px;
            background: linear-gradient(180deg,rgba(8,28,21,.56),transparent);
        }
        .brand { color:#f5e8c9; font-size:24px; letter-spacing:2px; }
        .nav { gap:clamp(10px,2vw,25px); font-size:11px; }
        .nav a { color:#fffdf6; letter-spacing:1.2px; transition:.2s; }
        .nav a:hover { color:#e5c987; }
        .hero {
            min-height:700px; height:min(100vh,900px); max-height:900px;
            background-color:var(--emerald-deep);
            background-image: linear-gradient(180deg,rgba(8,31,23,.36),rgba(8,31,23,.58) 48%,rgba(8,31,23,.88)),
                var(--hero-photo, none);
            border-bottom:5px solid var(--gold);
        }
        .hero::before { content:''; position:absolute; inset:16px; border:1px solid rgba(229,209,166,.72); pointer-events:none; z-index:1; }
        .hero::after { inset:25px; border:1px solid rgba(255,255,255,.22); }
        .hero-content { max-width:950px; padding:90px 28px 55px; }
        .eyebrow { color:#e6d2a6; letter-spacing:3px; font-size:11px; }
        .hero h1 { color:#fffdf6; font-size:clamp(46px,8vw,92px); line-height:1.08; margin:25px 0 20px; text-shadow:0 5px 30px rgba(0,0,0,.35); }
        .hero .ampersand { color:#e6c98b; font-size:48px; }
        .hero .date { display:inline-block; margin-top:28px; padding:9px 22px; border:1px solid rgba(229,209,166,.8); border-radius:999px; color:#fff8e9; background:rgba(255,255,255,.09); backdrop-filter:blur(8px); }
        .outline-button { border:1px solid #e5d1a6; border-radius:999px; padding:14px 30px; color:#fffdf7; background:rgba(30,77,62,.45); letter-spacing:1.5px; }
        .outline-button:hover { background:#e5d1a6; color:#17372b; }
        .section { padding:clamp(65px,8vw,105px) 22px; }
        .section-heading { margin-bottom:42px; }
        .section-heading .overline { color:#a9823c; letter-spacing:3px; }
        .section-heading h2 { color:#1e4d3e; font-size:clamp(36px,5vw,54px); }
        .section-heading p { color:#758078; }
        .intro,.events { background:rgba(255,254,250,.94); }
        .intro-message { color:#68776e; }
        .couple-name h3 { color:#1e4d3e; font-size:clamp(30px,4vw,42px); }
        .couple-and { color:#bd9147; }
        .family-card { border:1px solid var(--line); border-radius:18px; background:#fffefa; box-shadow:0 14px 36px rgba(20,55,40,.06); }
        .countdown { background:linear-gradient(135deg,#123529,#1e4d3e); color:#fff; position:relative; }
        .countdown .section-heading h2,.countdown .section-heading p { color:#fff8e9; }
        .count-item { min-width:105px; padding:16px 20px; border:1px solid rgba(229,209,166,.38); border-radius:16px; background:rgba(255,255,255,.07); }
        .count-item strong { color:#e5c987; font-size:clamp(42px,6vw,58px); }
        .count-item span { color:#f3e8d1; }
        .gallery-grid { gap:16px; }
        .gallery-item { border:4px solid #fffefa; outline:1px solid rgba(200,157,76,.45); border-radius:14px; box-shadow:0 12px 30px rgba(20,55,40,.10); }
        .event-card { border-bottom:1px solid var(--line); }
        .event-time { color:#a9823c; }
        .event-card h3 { color:#1e4d3e; }
        .venue { background:#edf3ef; }
        .venue-box { max-width:760px; margin:auto; padding:45px 25px; text-align:center; background:#fffefa; border:1px solid var(--gold-light); border-radius:22px; box-shadow:0 18px 48px rgba(20,55,40,.08); }
        .venue-name { color:#1e4d3e; font-family:'Cormorant Garamond',serif; font-size:clamp(30px,5vw,44px); }
        .gold-button { display:inline-flex; align-items:center; justify-content:center; border:1px solid #d8bd82; border-radius:999px; padding:13px 25px; background:linear-gradient(135deg,#1e4d3e,#123529); color:#fffdf6; font-family:inherit; font-size:12px; letter-spacing:1px; text-decoration:none; transition:.2s; }
        .gold-button:hover { transform:translateY(-2px); box-shadow:0 9px 22px rgba(30,77,62,.2); }
        .rsvp { background:#fffefa; }
        .rsvp-form { max-width:680px; margin:auto; padding:clamp(22px,4vw,42px); background:#f8faf7; border:1px solid var(--line); border-radius:22px; box-shadow:0 15px 42px rgba(20,55,40,.06); }
        .form-group label { color:#405b4d; font-weight:500; }
        .rsvp-form input,.rsvp-form select { border:1px solid #dce5dd; border-radius:11px; background:#fff; padding:13px 14px; font:inherit; }
        .rsvp-form input:focus,.rsvp-form select:focus { outline:2px solid rgba(200,157,76,.22); border-color:#c89d4c; }
        .attendance-option { border:1px solid var(--line); border-radius:12px; padding:12px 15px; background:#fff; }
        .rsvp-success { max-width:680px; margin:0 auto 20px; padding:18px; border-radius:14px; background:#eaf4ed; color:#1e4d3e; border:1px solid #b9d5c1; }
        footer { background:#0d261e; color:#e9e2d1; padding:42px 20px; text-align:center; }
        footer .footer-names { color:#e5c987; font-family:'Cormorant Garamond',serif; font-size:30px; }
        footer a { color:#e5c987; }
        @media(max-width:700px) {
            .topbar { padding:14px 18px; }
            .topbar-inner { justify-content:center; }
            .brand { font-size:21px; }
            .nav { display:none; }
            .hero { min-height:650px; height:88vh; }
            .hero::before { inset:11px; }
            .hero::after { inset:18px; }
            .hero h1 { font-size:clamp(40px,11vw,62px); }
            .gallery-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px; }
            .event-card { grid-template-columns:90px 1fr; gap:14px; }
            .count-item { min-width:calc(50% - 12px); }
        }



        /* MODERN EDITORIAL WEDDING INVITATION COVER */
        body.invitation-locked { overflow:hidden; }
        .welcome-gate {
            position:fixed; inset:0; z-index:99999;
            display:flex; align-items:center; justify-content:center;
            padding:24px 16px; overflow-y:auto;
            background:
                radial-gradient(ellipse at 50% 18%, rgba(210,178,130,.20), transparent 48%),
                linear-gradient(135deg,#263b35 0%,#172b28 52%,#101e1c 100%);
            isolation:isolate;
            transition:opacity .75s ease, visibility .75s ease;
        }
        .welcome-gate::before {
            content:""; position:absolute; inset:-24px; z-index:-2;
            @if($coverPhoto)
                background-image:url('{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}');
            @else
                background-image:linear-gradient(135deg,#52685b,#263b35);
            @endif
            background-size:cover; background-position:center 35%;
            filter:blur(20px) brightness(.27) saturate(.72);
            transform:scale(1.08);
        }
        .welcome-gate::after {
            content:""; position:absolute; inset:0; z-index:-1;
            background:linear-gradient(120deg,rgba(10,24,21,.42),rgba(10,24,21,.72));
            pointer-events:none;
        }
        .welcome-card {
            position:relative; z-index:2;
            width:min(100%,520px); margin:auto; overflow:hidden;
            text-align:center; color:#34332f;
            background:#fffdf9;
            border:1px solid rgba(218,188,133,.95);
            border-radius:5px;
            box-shadow:0 34px 100px rgba(0,0,0,.48),0 0 0 7px rgba(218,188,133,.10);
            animation:welcomeRise .85s cubic-bezier(.2,.7,.2,1) both;
        }
        .welcome-card::before {
            content:""; position:absolute; inset:9px; z-index:5;
            border:1px solid rgba(194,155,91,.52); pointer-events:none;
        }
        @keyframes welcomeRise {
            from {opacity:0;transform:translateY(22px) scale(.975)}
            to {opacity:1;transform:translateY(0) scale(1)}
        }
        .welcome-kicker {
            position:relative; z-index:2;
            padding:24px 20px 9px;
            color:#9c7846; font-family:'Cormorant Garamond',serif;
            font-size:19px; font-style:italic; letter-spacing:2.8px;
            text-transform:uppercase;
        }
        .welcome-title {
            position:relative; z-index:2;
            color:#34483e; font-size:17px; font-weight:700;
            line-height:1.8; letter-spacing:.3px;
            margin:0 18px 14px;
        }
        .welcome-photos {
            position:relative;
            width:100%;
            height:clamp(360px,58vw,680px);
            max-height:72svh;
            min-height:340px;
            margin:0;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            background:#eee8dd;
            border-bottom:5px solid #d5b77d;
            /* Keep the portrait fully visible on every screen size. */
            clip-path:none;
        }
        .welcome-photo {
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            padding:0;
            border:0;
            background:#eee8dd;
            overflow:hidden;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .welcome-photo img {
            display:block;
            width:100%;
            height:100%;
            max-width:100%;
            object-fit:contain;
            object-position:center center;
            background:#eee8dd;
            filter:saturate(.96);
            transition:none;
        }
        .welcome-photo img:hover { transform:none; }
        .welcome-photo + .welcome-photo { display:none; }
        .welcome-names-km {
            position:relative; z-index:2;
            color:#354c40; font-size:17px; line-height:1.9;
            font-weight:700; margin:15px 20px 0;
        }
        .welcome-names-en {
            color:#282c29; font-family:'Cormorant Garamond',serif;
            font-size:clamp(29px,5vw,39px); font-weight:600;
            line-height:1.08; margin:4px 18px 12px;
        }
        .welcome-names-en .welcome-amp {
            color:#d77f78; font-size:1.2em; font-style:italic;
            padding:0 5px;
        }
        .welcome-divider {
            display:flex; align-items:center; justify-content:center;
            gap:12px; width:min(78%,330px); margin:10px auto;
            color:#b18c55; font-size:12px;
        }
        .welcome-divider::before,.welcome-divider::after {
            content:""; height:1px; flex:1;
            background:linear-gradient(90deg,transparent,#c9a66d);
        }
        .welcome-divider::after { transform:scaleX(-1); }
        .welcome-date {
            margin:0 auto; padding:4px 18px 9px;
            color:#6c6d64; font-family:'Cormorant Garamond',serif;
            font-size:20px; font-style:italic; line-height:1.45;
        }
        .welcome-message {
            max-width:390px; margin:0 auto 18px; padding:0 22px;
            color:#77746c; font-size:12px; line-height:1.9;
        }
        .welcome-message .english { color:#8a8175; font-size:11px; }
        .open-invitation {
            position:relative; z-index:6;
            display:flex; align-items:center; justify-content:center; gap:12px;
            width:calc(100% - 64px); min-height:54px; margin:0 auto 28px;
            padding:12px 18px; border:1px solid #c6a66d; border-radius:3px;
            color:#fffdf8;
            background:linear-gradient(110deg,#344d40,#516b59 55%,#344d40);
            font-family:'Noto Sans Khmer',sans-serif; font-size:14px; font-weight:700;
            cursor:pointer; box-shadow:0 8px 20px rgba(43,66,53,.18);
            transition:transform .25s ease,background .25s ease,box-shadow .25s ease;
        }
        .open-invitation:hover {
            transform:translateY(-2px);
            background:linear-gradient(110deg,#263d32,#657c68 55%,#263d32);
            box-shadow:0 12px 26px rgba(43,66,53,.26);
        }
        .open-invitation:focus-visible { outline:3px solid #d8b978; outline-offset:4px; }
        .welcome-gate.is-opening { opacity:0; visibility:hidden; pointer-events:none; }
        @media(max-width:520px) {
            .welcome-gate { padding:14px 12px; }
            .welcome-card { width:min(100%,420px); }
            .welcome-kicker { padding-top:20px; font-size:17px; }
            .welcome-title { font-size:15px; margin-bottom:10px; }
            .welcome-photos {
                height:clamp(360px,112vw,560px);
                max-height:68svh;
                min-height:320px;
            }
            .welcome-names-km { font-size:15px; margin-top:12px; }
            .welcome-names-en { font-size:clamp(23px,7vw,29px); line-height:1.15; overflow-wrap:anywhere; }
            .welcome-date { font-size:18px; }
            .welcome-message { font-size:11px; margin-bottom:14px; }
            .open-invitation { width:calc(100% - 44px); min-height:50px; margin-bottom:22px; font-size:12px; }
        }
        @media(max-height:700px) {
            .welcome-gate { align-items:flex-start; }
            .welcome-card { margin:auto; }
            .welcome-photos {
                height:clamp(300px,54svh,440px);
                max-height:58svh;
                min-height:280px;
            }
            .welcome-kicker { padding-top:16px; }
            .welcome-title { margin-bottom:8px; }
            .welcome-message { margin-bottom:10px; }
            .open-invitation { margin-bottom:18px; }
        }
        @media(prefers-reduced-motion:reduce) {
            .welcome-card { animation:none; }
            .welcome-gate,.open-invitation,.welcome-photo img { transition:none; }
        }


        /* ===== Premium Home + Wedding Music Player ===== */
        .hero {
            min-height: 680px;
            height: min(92svh, 940px);
            max-height: 940px;
            border-bottom: 4px solid var(--gold);
        }
        .hero-content {
            width: min(100%, 1000px);
            padding: 100px 28px 65px;
        }
        .hero-content .eyebrow {
            display: inline-block;
            color: #f0dfb8;
            font-size: 11px;
            letter-spacing: 3px;
            line-height: 2;
        }
        .hero h1 {
            margin: 28px auto 22px;
            max-width: 950px;
            text-wrap: balance;
            text-shadow: 0 8px 35px rgba(0,0,0,.38);
        }
        .hero .date {
            box-shadow: 0 8px 28px rgba(0,0,0,.12);
        }
        .hero .outline-button {
            margin-top: 38px;
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .music-toggle {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 9998;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 54px;
            min-height: 54px;
            padding: 0 17px;
            border: 1px solid rgba(229,209,166,.9);
            border-radius: 999px;
            color: #fffdf6;
            background: linear-gradient(135deg,#1e4d3e,#0d261e);
            box-shadow: 0 10px 30px rgba(13,38,30,.28);
            font: 500 12px 'Noto Sans Khmer',sans-serif;
            cursor: pointer;
            transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
        }
        .music-toggle:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 34px rgba(13,38,30,.36);
        }
        .music-toggle:focus-visible {
            outline: 3px solid #d9bd80;
            outline-offset: 4px;
        }
        .music-toggle .music-icon {
            width: 20px;
            height: 20px;
            display: grid;
            place-items: center;
            font-size: 17px;
        }
        .music-toggle.is-playing .music-icon {
            animation: musicPulse 1.5s ease-in-out infinite;
        }
        @keyframes musicPulse {
            0%,100% { transform: scale(1); }
            50% { transform: scale(1.18); }
        }
        @media(max-width:700px) {
            .hero {
                min-height: 620px;
                height: 88svh;
            }
            .hero-content { padding: 88px 20px 48px; }
            .hero h1 { font-size: clamp(39px,10vw,64px); }
            .music-toggle {
                right: 14px;
                bottom: 14px;
                min-height: 48px;
                min-width: 48px;
                padding: 0 14px;
                font-size: 11px;
            }
        }
        @media(prefers-reduced-motion:reduce) {
            .music-toggle, .music-toggle .music-icon { animation:none; transition:none; }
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
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($couplePhotos->get(0)->file_path) }}" alt="Wedding couple portrait">
                </div>
            @elseif($coverPhoto)
                <div class="welcome-photo">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($coverPhoto->file_path) }}" alt="Wedding couple portrait">
                </div>
            @else
                <div class="welcome-photo">
                    <div style="width:100%;height:100%;display:grid;place-items:center;color:#7b806f;font-family:'Cormorant Garamond',serif;font-size:24px;">A Beautiful Beginning</div>
                </div>
            @endif
        </div>

        <div class="welcome-names-km">
            {{ $settings->get('groom_name_km', 'កូនកំលោះ') }}
            <span style="color:#d77f78;"> &amp; </span>
            {{ $settings->get('bride_name_km', 'កូនក្រមុំ') }}
        </div>
        <div class="welcome-names-en">
            {{ $settings->get('groom_name_en', 'Groom') }}
            <span class="welcome-amp">&amp;</span>
            {{ $settings->get('bride_name_en', 'Bride') }}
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
                margin:18px auto 10px;
                padding:14px clamp(12px,3vw,22px);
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
            <br><span class="english">You are joyfully invited to celebrate our special day.</span>
        </p>

        <button type="button" class="open-invitation" id="openInvitationBtn">
            <span aria-hidden="true">✦</span>
            បើកធៀបអាពាហ៍ពិពាហ៍ · OPEN INVITATION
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

    <section class="hero" id="home">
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
            <div class="section-heading">
                <div class="overline">A beautiful beginning</div>
                <h2 class="english">Two Hearts, One Love</h2>
                <p>សេចក្តីស្រឡាញ់ និងការចាប់ផ្ដើមនៃជីវិតថ្មី</p>
            </div>

            <p class="intro-message">
                {{ $settings->get('welcome_message_km', 'ដោយក្តីសោមនស្សរីករាយ យើងខ្ញុំសូមគោរពអញ្ជើញលោកអ្នកចូលរួមជាអធិបតីក្នុងពិធីមង្គលការរបស់យើងខ្ញុំ។') }}
            </p>

            <div class="couple-names">
                <div class="couple-name">
                    <h3>{{ $settings->get('groom_name_en', 'Groom') }}</h3>
                    <p>{{ $settings->get('groom_name_km', 'កូនកំលោះ') }}</p>
                </div>

                <div class="couple-and">&</div>

                <div class="couple-name">
                    <h3>{{ $settings->get('bride_name_en', 'Bride') }}</h3>
                    <p>{{ $settings->get('bride_name_km', 'កូនក្រមុំ') }}</p>
                </div>
            </div>

            <p class="intro-message english">
                {{ $settings->get('welcome_message_en', 'Together with our families, we joyfully invite you to celebrate our special day.') }}
            </p>

            @if($settings->get('groom_father_name') || $settings->get('groom_mother_name') || $settings->get('bride_father_name') || $settings->get('bride_mother_name'))
                <div class="family-details">
                    @if($settings->get('groom_father_name') || $settings->get('groom_mother_name'))
                        <div class="family-card">
                            <h3>Groom's Parents</h3>
                            @if($settings->get('groom_father_name'))
                                <p>Father: {{ $settings->get('groom_father_name') }}</p>
                            @endif
                            @if($settings->get('groom_mother_name'))
                                <p>Mother: {{ $settings->get('groom_mother_name') }}</p>
                            @endif
                        </div>
                    @endif

                    @if($settings->get('bride_father_name') || $settings->get('bride_mother_name'))
                        <div class="family-card">
                            <h3>Bride's Parents</h3>
                            @if($settings->get('bride_father_name'))
                                <p>Father: {{ $settings->get('bride_father_name') }}</p>
                            @endif
                            @if($settings->get('bride_mother_name'))
                                <p>Mother: {{ $settings->get('bride_mother_name') }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endif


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
                <div class="overline">Where to celebrate</div>
                <h2 class="english">The Wedding Venue</h2>
                <p>ទីតាំងប្រារព្ធពិធីមង្គលការ</p>
            </div>

            <div class="venue-box">
                <div class="overline">OUR SPECIAL PLACE</div>
                <div class="venue-name">
                    {{ $settings->get('wedding_venue', 'Wedding Venue') }}
                </div>

                @if($settings->get('wedding_date'))
                    <p>
                        {{ \Illuminate\Support\Carbon::parse($settings->get('wedding_date'))->format('l, d F Y') }}
                    </p>
                @endif

                @if($settings->get('google_maps_url'))
                    <a class="gold-button"
                       href="{{ $settings->get('google_maps_url') }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        OPEN GOOGLE MAPS
                    </a>
                @endif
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
