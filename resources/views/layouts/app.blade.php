<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>document.documentElement.classList.add('js');</script>
    @php
    $settings = \App\Models\Setting::query()->first();
    @endphp

    @if($settings?->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings->logo))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings->logo) }}">
    @else
        <link rel="icon" href="data:,">
    @endif

    @php
        
        // Page-specific SEO title
        $pageTitle = trim($__env->yieldContent('title'));

        $seoTitle = $pageTitle
            ?: ($settings?->seo_title
            ?: ($settings?->restaurant_name ?? 'Zaiqa-e-Pakistan | Restaurant & Take Away'));

        // Page-specific meta description
        $pageDescription = trim($__env->yieldContent('meta_description'));

        $seoDescription = $pageDescription
        ?: ($settings?->seo_description
        ?: 'Experience authentic Pakistani cuisine, traditional recipes and freshly prepared dishes at Zaiqa-e-Pakistan.');

        // Open Graph image
        $pageOgImage = trim($__env->yieldContent('og_image'));

        $ogImage = $pageOgImage ?: (
            $settings?->og_image
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($settings->og_image)
                : null
        );
    @endphp
    @include('partials.restaurant-schema')

    {{-- Basic SEO --}}
    <title>{{ $seoTitle }}</title>

    <meta name="description" content="{{ $seoDescription }}">

    <meta name="robots" content="index, follow">

    <meta name="theme-color" content="#171512">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Facebook / WhatsApp --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $settings?->restaurant_name ?? 'Zaiqa-e-Pakistan' }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">

    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">

    @if($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* =========================================================
           DESIGN TOKENS
        ========================================================= */
        :root {
            /* Brand palette */
            --maroon: #6b1d2a;
            --maroon-dark: #4a1119;
            --gold: #c9a24b;
            --gold-light: #dcc27d;
            --gold-text: #8a6a1f;      /* AA-safe gold for text on light backgrounds */
            --cream: #faf6ef;
            --ink: #2a2023;
            --muted: #7a6f6f;
            --line: #eadfce;

            /* Shape + elevation */
            --radius: 14px;
            --radius-sm: 10px;
            --shadow-sm: 0 2px 10px rgba(42, 32, 35, .06);
            --shadow-md: 0 12px 32px rgba(42, 32, 35, .10);
            --shadow-lg: 0 24px 60px rgba(42, 32, 35, .16);

            /* Spacing scale */
            --space-1: .5rem;
            --space-2: 1rem;
            --space-3: 1.5rem;
            --space-4: 2.5rem;
            --space-5: 4rem;
            --section-y: clamp(68px, 9vw, 110px);

            /* Fonts */
            --heading: 'Playfair Display', Georgia, serif;
            --body: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;

            /* Legacy aliases (kept so existing page-level CSS keeps working).
               Old --primary was the gold accent, so it stays gold. */
            --primary: var(--gold);
            --primary-dark: var(--gold-text);
            --dark: var(--maroon-dark);
            --dark-light: var(--ink);
            --text: var(--ink);

            /* Bootstrap theme overrides */
            --bs-primary: #6b1d2a;
            --bs-primary-rgb: 107, 29, 42;
            --bs-link-color: #6b1d2a;
            --bs-link-color-rgb: 107, 29, 42;
            --bs-link-hover-color: #4a1119;
            --bs-link-hover-color-rgb: 74, 17, 25;
            --bs-danger: #b02a37;
            --bs-form-invalid-color: #b02a37;
            --bs-form-invalid-border-color: #b02a37;
        }

        /* =========================================================
           BASE
        ========================================================= */
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: var(--body);
            font-size: 1rem;
            line-height: 1.7;
            color: var(--ink);
            background: var(--cream);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--heading);
            color: var(--maroon-dark);
            font-weight: 600;
            line-height: 1.2;
            text-wrap: balance;
        }

        a {
            text-decoration: none;
            transition: color .25s ease;
        }

        ::selection {
            background: var(--gold);
            color: var(--ink);
        }

        /* Visible focus (maroon on light, gold on dark) */
        :focus-visible {
            outline: 3px solid var(--maroon);
            outline-offset: 3px;
            border-radius: 4px;
        }

        .navbar :focus-visible,
        .hero :focus-visible,
        .hours-section :focus-visible,
        .reservation-banner :focus-visible,
        footer :focus-visible,
        .announcement :focus-visible {
            outline-color: var(--gold);
        }

        /* Skip link */
        .skip-link {
            position: absolute;
            left: 16px;
            top: -60px;
            z-index: 2000;
            background: var(--gold);
            color: var(--ink);
            padding: 10px 20px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 14px;
            transition: top .2s ease;
        }

        .skip-link:focus {
            top: 12px;
            color: var(--ink);
        }

        main:focus {
            outline: none;
        }

        /* =========================================================
           SECTIONS + TITLES
        ========================================================= */
        .section-padding {
            padding: var(--section-y) 0;
        }

        .section-label {
            display: inline-block;
            color: var(--maroon);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
        }

        .section-title {
            font-size: clamp(30px, 4vw, 46px);
            font-weight: 600;
            margin: 12px 0 20px;
        }

        /* Thin gold divider under section titles */
        .section-title::after {
            content: "";
            display: block;
            width: 64px;
            height: 2px;
            background: var(--gold);
            margin-top: 18px;
            border-radius: 2px;
        }

        .text-center .section-title::after,
        .section-title.text-center::after {
            margin-left: auto;
            margin-right: auto;
        }

        .hours-section .section-label,
        .reservation-banner .section-label,
        .hero .section-label {
            color: var(--gold);
        }

        /* =========================================================
           BUTTONS (pill-shaped)
        ========================================================= */
        .btn {
            border-radius: 999px;
            font-weight: 600;
            transition: background-color .3s ease, border-color .3s ease, color .3s ease,
                        transform .3s ease, box-shadow .3s ease;
        }

        .btn-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            background: var(--gold);
            color: var(--ink);
            border: 1px solid var(--gold);
            padding: 13px 30px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            transition: background-color .3s ease, border-color .3s ease, color .3s ease,
                        transform .3s ease, box-shadow .3s ease;
        }

        .btn-gold:hover,
        .btn-gold:focus-visible {
            background: var(--gold-light);
            border-color: var(--gold-light);
            color: var(--ink);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(201, 162, 75, .35);
        }

        .btn-gold:active {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--ink);
            transform: translateY(0);
        }

        .btn-maroon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            background: var(--maroon);
            color: #fff;
            border: 1px solid var(--maroon);
            padding: 13px 30px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .btn-maroon:hover,
        .btn-maroon:focus-visible {
            background: var(--maroon-dark);
            border-color: var(--maroon-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(107, 29, 42, .3);
        }

        .btn-outline-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            background: transparent;
            border: 1.5px solid var(--maroon);
            color: var(--maroon);
            padding: 12px 30px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            transition: background-color .3s ease, border-color .3s ease, color .3s ease,
                        transform .3s ease;
        }

        .btn-outline-gold:hover,
        .btn-outline-gold:focus-visible {
            background: var(--maroon);
            border-color: var(--maroon);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Outline button on dark backgrounds */
        .hero .btn-outline-gold,
        .hours-section .btn-outline-gold,
        .reservation-banner .btn-outline-gold,
        footer .btn-outline-gold {
            border-color: var(--gold);
            color: var(--gold);
        }

        .hero .btn-outline-gold:hover,
        .hours-section .btn-outline-gold:hover,
        .reservation-banner .btn-outline-gold:hover,
        footer .btn-outline-gold:hover,
        .hero .btn-outline-gold:focus-visible,
        .hours-section .btn-outline-gold:focus-visible,
        .reservation-banner .btn-outline-gold:focus-visible,
        footer .btn-outline-gold:focus-visible {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--ink);
        }

        /* Bootstrap default buttons follow the brand */
        .btn-primary {
            --bs-btn-bg: var(--maroon);
            --bs-btn-border-color: var(--maroon);
            --bs-btn-hover-bg: var(--maroon-dark);
            --bs-btn-hover-border-color: var(--maroon-dark);
            --bs-btn-active-bg: var(--maroon-dark);
            --bs-btn-active-border-color: var(--maroon-dark);
            --bs-btn-disabled-bg: var(--maroon);
            --bs-btn-disabled-border-color: var(--maroon);
            --bs-btn-focus-shadow-rgb: 201, 162, 75;
            padding: 12px 28px;
        }

        .btn-outline-primary {
            --bs-btn-color: var(--maroon);
            --bs-btn-border-color: var(--maroon);
            --bs-btn-hover-bg: var(--maroon);
            --bs-btn-hover-border-color: var(--maroon);
            --bs-btn-active-bg: var(--maroon-dark);
            --bs-btn-active-border-color: var(--maroon-dark);
            --bs-btn-disabled-color: var(--maroon);
            --bs-btn-disabled-border-color: var(--maroon);
            --bs-btn-focus-shadow-rgb: 201, 162, 75;
            padding: 12px 28px;
        }

        /* =========================================================
           FORMS, CARDS, BADGES, ALERTS (shared styles)
        ========================================================= */
        .form-label {
            font-size: .875rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: .4rem;
        }

        .form-control,
        .form-select {
            background-color: #fff;
            border: 1px solid #e3d7c4;
            border-radius: var(--radius-sm);
            color: var(--ink);
            padding: .8rem 1rem;
            transition: border-color .25s ease, box-shadow .25s ease;
        }

        .form-control::placeholder {
            color: var(--muted);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 .25rem rgba(201, 162, 75, .30);
            background-color: #fff;
            color: var(--ink);
        }

        .form-check-input:checked {
            background-color: var(--maroon);
            border-color: var(--maroon);
        }

        .form-check-input:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 .25rem rgba(201, 162, 75, .30);
        }

        .card {
            --bs-card-border-color: var(--line);
            --bs-card-border-radius: var(--radius);
            --bs-card-inner-border-radius: calc(var(--radius) - 1px);
            background: #fff;
            box-shadow: var(--shadow-sm);
        }

        .badge {
            border-radius: 999px;
            font-weight: 600;
            letter-spacing: .04em;
            padding: .5em .95em;
        }

        .badge-gold {
            background: var(--gold);
            color: var(--ink);
        }

        .badge-maroon {
            background: var(--maroon);
            color: #fff;
        }

        .alert {
            border-radius: var(--radius);
            border: 1px solid var(--line);
        }

        /* =========================================================
           NAVBAR
        ========================================================= */
        .navbar {
            background: var(--maroon-dark);
            border-bottom: 1px solid rgba(201, 162, 75, .35);
            padding: 18px 0;
            transition: padding .3s ease, box-shadow .3s ease;
        }

        .navbar.is-scrolled {
            padding: 10px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .28);
        }

        .navbar-brand {
            color: #fff !important;
            font-family: var(--heading);
            font-size: 27px;
            font-weight: 700;
            letter-spacing: .01em;
        }

        .navbar-brand span {
            color: var(--gold);
        }

        .navbar .nav-link {
            position: relative;
            color: #f1e8dc;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: 10px 13px !important;
            transition: color .25s ease;
        }

        .navbar .nav-link::after {
            content: "";
            position: absolute;
            left: 13px;
            right: 13px;
            bottom: 4px;
            height: 1px;
            background: var(--gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .3s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus-visible,
        .navbar .nav-link.active {
            color: var(--gold);
        }

        .navbar .nav-link:hover::after,
        .navbar .nav-link.active::after {
            transform: scaleX(1);
        }

        .navbar-toggler {
            border-color: rgba(255, 255, 255, .35);
            border-radius: 10px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 .2rem rgba(201, 162, 75, .45);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* =========================================================
           ANNOUNCEMENT BAR
        ========================================================= */
        .announcement {
            background: var(--gold);
            color: var(--ink);
            text-align: center;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: .04em;
        }

        .announcement a {
            color: var(--ink);
            font-weight: 700;
            text-decoration: underline;
        }

        /* =========================================================
           HERO
        ========================================================= */
        .hero {
            --hero-overlay: linear-gradient(90deg, rgba(42, 16, 22, .90), rgba(42, 16, 22, .35));
            min-height: clamp(560px, 85vh, 820px);
            background:
                var(--hero-overlay),
                url('https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=2000&q=85')
                center/cover no-repeat;
            display: flex;
            align-items: center;
            color: #fff;
        }

        .hero-content {
            max-width: 750px;
            padding: 110px 0;
        }

        .hero h1 {
            color: #fff;
            font-size: clamp(42px, 7vw, 80px);
            line-height: 1.1;
            margin: 20px 0;
        }

        .hero p {
            color: rgba(250, 246, 239, .92);
            font-size: clamp(16px, 1.6vw, 18px);
            line-height: 1.85;
            max-width: 580px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: var(--gold);
            letter-spacing: .3em;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* =========================================================
           IMAGES + STORY
        ========================================================= */
        .welcome-image,
        .welcome-small-image,
        .story-image {
            width: 100%;
            object-fit: cover;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
        }

        .welcome-image {
            height: 430px;
        }

        .welcome-small-image {
            height: 205px;
        }

        .story-section {
            background: #fffdf9;
        }

        .story-image {
            height: 480px;
        }

        /* =========================================================
           DISH CARDS
        ========================================================= */
        .dish-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
            height: 100%;
            box-shadow: var(--shadow-sm);
            transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
        }

        .dish-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: var(--gold);
        }

        .dish-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform .6s ease;
        }

        .dish-card:hover img {
            transform: scale(1.05);
        }

        .dish-card-content {
            padding: 24px;
        }

        .dish-card h4 {
            font-size: 22px;
        }

        .dish-price {
            color: var(--maroon);
            font-weight: 700;
            font-size: 18px;
        }

        /* =========================================================
           OPENING HOURS
        ========================================================= */
        .hours-section {
            background: var(--ink);
            color: #fff;
        }

        .hours-section h2,
        .hours-section h3,
        .hours-section h4 {
            color: #fff;
        }

        .hours-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
            padding: 14px 0;
            color: rgba(250, 246, 239, .85);
            font-size: 15px;
        }

        .hours-row span:last-child {
            color: var(--gold);
            font-weight: 600;
            text-align: right;
        }

        /* =========================================================
           RESERVATION BANNER
        ========================================================= */
        .reservation-banner {
            background:
                linear-gradient(rgba(74, 17, 25, .82), rgba(42, 16, 22, .88)),
                url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1800&q=85')
                center/cover;
            padding: clamp(72px, 10vw, 110px) 20px;
            text-align: center;
            color: #fff;
        }

        .reservation-banner h2 {
            color: #fff;
            font-size: clamp(30px, 5vw, 52px);
        }

        .reservation-banner h2::after {
            content: "";
            display: block;
            width: 64px;
            height: 2px;
            background: var(--gold);
            margin: 18px auto 0;
        }

        /* =========================================================
           FOOTER
        ========================================================= */
        footer {
            background: var(--maroon-dark);
            border-top: 2px solid var(--gold);
            color: rgba(250, 246, 239, .78);
            padding: 72px 0 26px;
        }

        footer h4,
        footer h5 {
            color: #fff;
        }

        footer a {
            color: rgba(250, 246, 239, .78);
            transition: color .25s ease;
        }

        footer a:hover,
        footer a:focus-visible {
            color: var(--gold);
        }

        footer .footer-divider {
            border-color: rgba(255, 255, 255, .15);
            margin: 35px 0 20px;
        }

        .social-link {
            display: inline-flex;
            width: 40px;
            height: 40px;
            justify-content: center;
            align-items: center;
            border: 1px solid rgba(201, 162, 75, .55);
            border-radius: 50%;
            margin-right: 8px;
            color: var(--gold);
            transition: background-color .3s ease, color .3s ease, transform .3s ease;
        }

        footer .social-link:hover,
        footer .social-link:focus-visible {
            background: var(--gold);
            color: var(--ink);
            transform: translateY(-3px);
        }

        /* =========================================================
           SCROLL REVEAL (only active when JS is running)
        ========================================================= */
        @keyframes revealUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .js .reveal:not(.is-visible) {
            opacity: 0;
        }

        .js .reveal.is-visible {
            animation: revealUp .7s ease backwards;
        }

        /* =========================================================
           HEADER (partials/header.blade.php)
        ========================================================= */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        /* Brand: white name, gold dot (overrides the generic ".navbar-brand span") */
        .navbar-brand .brand-name {
            color: #fff;
            line-height: 1.1;
        }

        .navbar-brand .brand-dot {
            color: var(--gold);
        }

        .brand-logo {
            height: 50px;
            width: auto;
            object-fit: contain;
            border-radius: 8px;
            transition: height .3s ease;
        }

        .navbar.is-scrolled .brand-logo {
            height: 40px;
        }

        /* "Book a Table" in the navbar */
        .nav-cta .btn {
            padding: 11px 24px;
            white-space: nowrap;
        }

        /* Mobile / tablet collapsed menu */
        @media (max-width: 991.98px) {
            .navbar-brand {
                font-size: 22px;
                min-width: 0;
            }

            .brand-logo {
                height: 42px;
            }

            .navbar-collapse {
                margin-top: 14px;
                padding: 6px 0 18px;
                border-top: 1px solid rgba(201, 162, 75, .30);
            }

            .navbar .nav-link {
                border-bottom: 1px solid rgba(255, 255, 255, .08);
            }

            .navbar .nav-link::after {
                display: none;
            }

            .nav-cta {
                margin-top: 18px;
            }

            .nav-cta .btn {
                width: 100%;
            }
        }

        /* =========================================================
           FOOTER DETAILS (partials/footer.blade.php)
        ========================================================= */
        .site-footer .footer-brand {
            font-family: var(--heading);
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff;
        }

        .site-footer .footer-brand::after {
            content: "";
            display: block;
            width: 48px;
            height: 2px;
            margin-top: 14px;
            background: var(--gold);
            border-radius: 2px;
        }

        .site-footer .footer-tagline {
            max-width: 340px;
            color: rgba(250, 246, 239, .72);
        }

        .footer-social {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .footer-social .social-link {
            margin-right: 0;
        }

        /* Column headings with a short gold underline */
        .site-footer .footer-heading {
            position: relative;
            padding-bottom: 12px;
            font-size: 1.1rem;
            color: #fff;
        }

        .site-footer .footer-heading::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 36px;
            height: 2px;
            background: var(--gold);
            border-radius: 2px;
        }

        /* Link lists */
        .footer-links a {
            display: inline-block;
            padding: 2px 0;
            transition: color .25s ease, transform .25s ease;
        }

        .footer-links a:hover,
        .footer-links a:focus-visible {
            color: var(--gold);
            transform: translateX(4px);
        }

        /* Contact rows: icon column + text */
        .footer-contact p {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
            overflow-wrap: anywhere;
        }

        .footer-contact .bi {
            flex: 0 0 auto;
            margin-top: 3px;
            color: var(--gold);
        }

        .footer-contact .footer-reg {
            display: block;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, .12);
            font-size: 13px;
            color: rgba(250, 246, 239, .62);
        }

        /* Bottom bar */
        .footer-bottom {
            font-size: 14px;
            color: rgba(250, 246, 239, .68);
        }

        .footer-top-link {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            font-weight: 600;
            color: var(--gold);
        }

        .footer-top-link:hover,
        .footer-top-link:focus-visible {
            color: var(--gold-light);
        }

        @media (prefers-reduced-motion: reduce) {
            .footer-links a:hover,
            .footer-links a:focus-visible {
                transform: none;
            }
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */
        @media (max-width: 991px) {
            .navbar .nav-link {
                padding: 12px 0 !important;
            }
        }

        @media (max-width: 767px) {
            .hero {
                --hero-overlay: linear-gradient(180deg, rgba(42, 16, 22, .78), rgba(42, 16, 22, .88));
                min-height: 540px;
                background-position: 60% center;
            }

            .hero-content {
                padding: 80px 0;
            }

            .welcome-image,
            .story-image {
                height: 320px;
            }

            .welcome-small-image {
                height: 170px;
            }

            footer {
                padding: 56px 0 24px;
            }
        }

        /* =========================================================
           REDUCED MOTION
        ========================================================= */
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation: none !important;
                transition-duration: .01ms !important;
            }

            .js .reveal:not(.is-visible) {
                opacity: 1;
            }

            .btn-gold:hover,
            .btn-maroon:hover,
            .btn-outline-gold:hover,
            .dish-card:hover,
            .dish-card:hover img,
            footer .social-link:hover {
                transform: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <a class="skip-link" href="#main-content">Skip to main content</a>

    @include('partials.header')

    @include('partials.announcement')

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Visual-only JS: navbar shadow on scroll + scroll-reveal --}}
    <script>
        (function () {
            // Navbar: compact + shadow after scrolling
            var nav = document.querySelector('.navbar');
            if (nav) {
                var onScroll = function () {
                    nav.classList.toggle('is-scrolled', window.scrollY > 20);
                };
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });
            }

            // Scroll-reveal (skipped for reduced motion / unsupported browsers)
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce || !('IntersectionObserver' in window)) return;

            var targets = document.querySelectorAll(
                '[data-reveal], .reveal, .dish-card, .story-image, .welcome-image, .welcome-small-image'
            );
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            targets.forEach(function (el) {
                // Anything already on screen stays visible (no flash)
                if (el.getBoundingClientRect().top < window.innerHeight) return;
                el.classList.add('reveal');
                io.observe(el);
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>