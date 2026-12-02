<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b2d">
    <title>@yield('title', 'MerryScreen') | Christmas Wonderland</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Mountains+of+Christmas:wght@700&display=swap" rel="stylesheet">

    <style>
        :root {
            --pine: #123b2d; --pine-dark: #09291f; --pine-light: #1e5942;
            --berry: #b52235; --berry-dark: #851b2a; --gold: #f4c96b;
            --cream: #fff8e9; --ink: #24332d; --muted: #6c7c73; --paper: #fffdf7;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh; margin: 0; color: var(--ink); font-family: "DM Sans", sans-serif;
            background: radial-gradient(circle at 8% 12%, rgba(244,201,107,.16), transparent 23rem),
                        radial-gradient(circle at 92% 30%, rgba(181,34,53,.08), transparent 24rem), #f5f1e7;
            overflow-x: hidden;
        }
        a { text-decoration: none; }
        .snow-layer { position: fixed; inset: 0; z-index: 50; overflow: hidden; pointer-events: none; }
        .snowflake {
            position: absolute; top: -12vh; color: #fff; text-shadow: 0 1px 5px rgba(18,59,45,.18);
            user-select: none; animation: snowfall linear infinite; will-change: transform;
        }
        @keyframes snowfall {
            0% { transform: translate3d(0,-10vh,0) rotate(0deg); }
            100% { transform: translate3d(var(--drift),115vh,0) rotate(360deg); }
        }
        .top-garland {
            height: 13px;
            background: radial-gradient(ellipse at 15px 0, transparent 14px, var(--gold) 15px, transparent 17px) 0 0 / 42px 18px repeat-x,
                        linear-gradient(90deg,var(--pine-dark),var(--pine),var(--pine-dark));
            border-bottom: 2px solid rgba(244,201,107,.7);
        }
        .site-header {
            position: relative; z-index: 2; color: #fff;
            background: linear-gradient(115deg,var(--pine-dark),var(--pine) 65%,#174a38);
            border-bottom: 3px solid var(--gold); box-shadow: 0 8px 24px rgba(9,41,31,.18);
        }
        .navbar { padding: 15px 0; }
        .brand { display: inline-flex; align-items: center; gap: 10px; color: #fff; font-size: 1.55rem; font-weight: 800; letter-spacing: -.7px; }
        .brand:hover { color: var(--gold); }
        .brand-icon {
            display: grid; width: 43px; height: 43px; place-items: center;
            border: 1px solid rgba(244,201,107,.75); border-radius: 14px; background: rgba(255,255,255,.1); font-size: 1.5rem;
        }
        .brand-name span { color: var(--gold); font-family: "Mountains of Christmas",cursive; font-size: 1.9rem; }
        .header-tagline { color: rgba(255,255,255,.76); font-size: .78rem; letter-spacing: 1.6px; text-transform: uppercase; }
        .header-pill {
            display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; color: var(--pine-dark);
            border: 1px solid var(--gold); border-radius: 999px; background: var(--gold); font-size: .82rem; font-weight: 800;
        }
        .header-decor { position: absolute; right: 4%; bottom: -14px; color: rgba(244,201,107,.8); font-size: 1.5rem; letter-spacing: 10px; pointer-events: none; }
        .page-shell { position: relative; z-index: 1; width: min(1160px,calc(100% - 32px)); margin: 0 auto; padding: 36px 0 54px; }
        .hero-card {
            position: relative; overflow: hidden; padding: clamp(28px,5vw,54px); color: #fff;
            border: 1px solid rgba(244,201,107,.55); border-radius: 28px;
            background: radial-gradient(circle at 82% 20%,rgba(244,201,107,.2),transparent 13rem),
                        linear-gradient(120deg,#8d1d2d 0%,#b52235 52%,#741b2a 100%);
            box-shadow: 0 18px 40px rgba(91,24,33,.17);
        }
        .hero-card::before,.hero-card::after { position: absolute; color: rgba(255,248,233,.16); font-size: clamp(5rem,13vw,10rem); line-height: 1; pointer-events: none; }
        .hero-card::before { content: "❄"; top: -20px; right: 9%; transform: rotate(15deg); }
        .hero-card::after { content: "✦"; right: 28%; bottom: -44px; color: rgba(244,201,107,.2); }
        .hero-content { position: relative; z-index: 1; max-width: 720px; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px; padding: 7px 13px;
            color: var(--pine-dark); border-radius: 999px; background: var(--gold);
            font-size: .75rem; font-weight: 800; letter-spacing: 1.4px; text-transform: uppercase;
        }
        .hero-title { margin: 0 0 12px; font-family: "Mountains of Christmas",cursive; font-size: clamp(2.8rem,7vw,5rem); line-height: .98; }
        .hero-copy { max-width: 620px; margin-bottom: 0; color: rgba(255,255,255,.9); font-size: clamp(1rem,2vw,1.12rem); line-height: 1.75; }
        .hero-ornaments { position: absolute; right: 5%; bottom: 18%; display: flex; gap: 15px; align-items: center; font-size: clamp(2.2rem,5vw,4.4rem); filter: drop-shadow(0 7px 8px rgba(0,0,0,.15)); transform: rotate(-7deg); }
        .section-heading { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 12px; margin: 34px 0 18px; }
        .section-kicker { margin-bottom: 4px; color: var(--berry); font-size: .72rem; font-weight: 800; letter-spacing: 1.6px; text-transform: uppercase; }
        .section-title { margin: 0; color: var(--pine-dark); font-size: clamp(1.45rem,3vw,2rem); font-weight: 800; }
        .section-subtitle { margin: 5px 0 0; color: var(--muted); }
        .search-panel { padding: 20px; border: 1px solid #eadfca; border-radius: 20px; background: var(--paper); box-shadow: 0 10px 28px rgba(39,53,44,.07); }
        .form-label { color: var(--pine-dark); font-weight: 700; }
        .form-control { min-height: 50px; border-color: #ded8ca; border-radius: 12px; background: #fff; }
        .form-control:focus { border-color: var(--pine-light); box-shadow: 0 0 0 .2rem rgba(30,89,66,.14); }
        .btn-christmas {
            min-height: 50px; padding: 0 24px; color: #fff; border: 0; border-radius: 12px;
            background: linear-gradient(135deg,var(--pine),var(--pine-light)); font-weight: 800;
            box-shadow: 0 6px 14px rgba(18,59,45,.18); transition: transform .2s ease,box-shadow .2s ease;
        }
        .btn-christmas:hover { color: #fff; box-shadow: 0 9px 18px rgba(18,59,45,.24); transform: translateY(-2px); }
        .btn-berry { color: #fff; border: 0; border-radius: 11px; background: var(--berry); font-weight: 700; }
        .btn-berry:hover { color: #fff; background: var(--berry-dark); }
        .notice-card { padding: 17px 20px; border: 1px solid #e8d8ae; border-radius: 16px; background: #fff8e6; color: #72551c; }
        .notice-error { border-color: #efc2c7; background: #fff0f1; color: #8b1d2b; }
        .result-meta { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0 14px; }
        .meta-chip { padding: 5px 10px; color: var(--pine); border: 1px solid #dce8dc; border-radius: 999px; background: #eef5ed; font-size: .76rem; font-weight: 700; }
        .serial-card { height: 100%; overflow: hidden; border: 1px solid #ece4d5; border-radius: 20px; background: var(--paper); box-shadow: 0 9px 24px rgba(39,53,44,.07); transition: transform .22s ease,box-shadow .22s ease; }
        .serial-card:hover { box-shadow: 0 16px 32px rgba(39,53,44,.13); transform: translateY(-5px); }
        .poster-wrap { position: relative; display: grid; height: 310px; place-items: center; overflow: hidden; background: linear-gradient(145deg,#e7eee5,#f8e9d9); }
        .poster { width: 100%; height: 100%; object-fit: contain; }
        .poster-empty { display: grid; width: 100%; height: 100%; place-items: center; color: var(--pine); font-size: 3rem; }
        .poster-ribbon { position: absolute; top: 14px; left: 14px; padding: 6px 11px; color: #fff; border-radius: 999px; background: var(--berry); font-size: .7rem; font-weight: 800; letter-spacing: .7px; text-transform: uppercase; }
        .serial-card .card-body { padding: 19px; }
        .serial-title { margin-bottom: 7px; color: var(--pine-dark); font-size: 1.12rem; font-weight: 800; line-height: 1.35; }
        .serial-summary { display: -webkit-box; overflow: hidden; color: var(--muted); font-size: .88rem; line-height: 1.6; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
        .detail-panel { padding: clamp(20px,4vw,34px); border: 1px solid #eadfca; border-radius: 24px; background: var(--paper); box-shadow: 0 12px 30px rgba(39,53,44,.08); }
        .detail-poster { width: 100%; max-height: 540px; border-radius: 17px; background: #e7eee5; object-fit: contain; }
        .detail-title { margin-bottom: 14px; color: var(--pine-dark); font-size: clamp(2rem,5vw,3rem); font-weight: 800; }
        .detail-description { color: #526158; line-height: 1.8; }
        .detail-list { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; margin: 22px 0; }
        .detail-item { padding: 13px 15px; border: 1px solid #e7e1d4; border-radius: 13px; background: #fffaf0; }
        .detail-item small { display: block; margin-bottom: 4px; color: var(--muted); }
        .detail-item strong { color: var(--pine-dark); }
        .site-footer { position: relative; z-index: 1; padding: 24px 16px 34px; color: #d9e6dc; background: var(--pine-dark); text-align: center; font-size: .85rem; }
        .site-footer a { color: var(--gold); text-decoration: underline; }
        .footer-holly { margin-bottom: 8px; font-size: 1.5rem; letter-spacing: 8px; }
        @media (max-width: 767.98px) {
            .header-tagline { display: none; } .header-pill { padding: 7px 10px; font-size: .72rem; }
            .hero-ornaments { right: 5%; bottom: 8%; opacity: .55; } .hero-content { max-width: 100%; }
            .hero-copy { max-width: 88%; } .poster-wrap { height: 270px; }
        }
        @media (max-width: 480px) { .detail-list { grid-template-columns: 1fr; } .brand-name span { font-size: 1.55rem; } .brand-icon { width: 38px; height: 38px; } }
        @media (prefers-reduced-motion: reduce) {
            *,*::before,*::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="snow-layer" id="snowLayer" aria-hidden="true"></div>
    <div class="top-garland"></div>

    <header class="site-header">
        <nav class="navbar">
            <div class="container d-flex align-items-center justify-content-between gap-3">
                <a class="brand" href="{{ route('serial.index') }}">
                    <span class="brand-icon">🎄</span>
                    <span class="brand-name">Merry<span>Screen</span></span>
                </a>
                <div class="d-flex flex-column align-items-end">
                    <span class="header-tagline">Your Christmas series wonderland</span>
                    <span class="header-pill">✨ Holiday Edition <span aria-hidden="true">🎁</span></span>
                </div>
            </div>
        </nav>
        <div class="header-decor" aria-hidden="true">✦ ● ✦ ● ✦</div>
    </header>

    <main class="page-shell">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-holly" aria-hidden="true">🎄 ✨ 🎁 ✨ 🎄</div>
        <div class="fw-bold mb-1">MerryScreen — Christmas Wonderland</div>
        <div>
            Sumber data:
            <a href="https://www.tvmaze.com/" target="_blank" rel="noopener noreferrer">TVmaze</a>.
            Lisensi data
            <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>.
        </div>
        <div class="mt-1">Dibuat untuk proyek praktikum Laravel dan integrasi API.</div>
    </footer>

    <script>
        (() => {
            const layer = document.getElementById('snowLayer');
            if (!layer || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            for (let i = 0; i < 42; i++) {
                const flake = document.createElement('span');
                flake.className = 'snowflake';
                flake.textContent = Math.random() > 0.5 ? '❄' : '·';
                flake.style.left = `${Math.random() * 100}%`;
                flake.style.fontSize = `${8 + Math.random() * 15}px`;
                flake.style.opacity = `${0.25 + Math.random() * 0.65}`;
                flake.style.animationDuration = `${9 + Math.random() * 15}s`;
                flake.style.animationDelay = `${-Math.random() * 22}s`;
                flake.style.setProperty('--drift', `${-70 + Math.random() * 140}px`);
                layer.appendChild(flake);
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
